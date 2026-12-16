/* ZIP STORE writer: original bytes, UTF-8 names, CRC32, no compression. */
(function (root) {
    const encoder = new TextEncoder();
    const table = Uint32Array.from({ length: 256 }, (_, n) => {
        for (let i = 0; i < 8; i++) n = n & 1 ? 0xedb88320 ^ (n >>> 1) : n >>> 1;
        return n >>> 0;
    });
    const maxBytes = 1024 * 1024 * 1024;
    function header(length) {
        const bytes = new Uint8Array(length);
        return { bytes, view: new DataView(bytes.buffer) };
    }
    async function build(files, { signal, onProgress = () => {} } = {}) {
        const total = files.reduce((sum, f) => sum + f.size, 0);
        if (!files.length || files.length >= 65535 || total > maxBytes) {
            throw new Error('Pilih berkas maksimal 1 GB dan kurang dari 65.535 berkas per ZIP.');
        }
        const parts = [], central = [];
        let offset = 0, received = 0;
        for (let index = 0; index < files.length; index++) {
            const file = files[index];
            const name = encoder.encode(file.name);
            if (name.length > 65535) throw new Error('Nama berkas terlalu panjang.');
            const response = await fetch(file.url, { signal, headers: { Accept: 'application/json' } });
            if (!response.ok || response.redirected || response.headers.get('content-type')?.includes('text/html')) {
                let reason = 'HTTP ' + response.status;
                if (response.headers.get('content-type')?.includes('application/json')) {
                    const detail = await response.json().catch(() => ({}));
                    if (detail.message) reason += ': ' + detail.message;
                }
                if (response.redirected) reason += ' (dialihkan ke ' + new URL(response.url).pathname + ')';
                else if (response.headers.get('content-type')?.includes('text/html')) reason += ' (server mengirim halaman HTML, bukan berkas)';
                throw new Error('Gagal mengambil berkas: ' + file.name + '. ' + reason);
            }
            const reader = response.body.getReader();
            const chunks = [];
            let crc = 0xffffffff, size = 0;
            try {
                while (true) {
                    const { done, value } = await reader.read();
                    if (done) break;
                    size += value.length;
                    received += value.length;
                    if (received > maxBytes || size > file.size) throw new Error('Ukuran berkas berubah atau melebihi 1 GB. Ulangi pilihan.');
                    for (const byte of value) crc = table[(crc ^ byte) & 255] ^ (crc >>> 8);
                    chunks.push(value);
                    onProgress({ received, total, current: index + 1, count: files.length });
                }
            } catch (error) {
                await reader.cancel().catch(() => {});
                throw error;
            } finally {
                reader.releaseLock();
            }
            if (size !== file.size) throw new Error('Berkas tidak lengkap: ' + file.name);
            crc = (crc ^ 0xffffffff) >>> 0;
            const local = header(30);
            local.view.setUint32(0, 0x04034b50, true);
            local.view.setUint16(4, 20, true);
            local.view.setUint16(6, 0x800, true);
            local.view.setUint16(12, 33, true); // 1980-01-01
            local.view.setUint32(14, crc, true);
            local.view.setUint32(18, size, true);
            local.view.setUint32(22, size, true);
            local.view.setUint16(26, name.length, true);
            parts.push(local.bytes, name, new Blob(chunks));
            const entry = header(46);
            entry.view.setUint32(0, 0x02014b50, true);
            entry.view.setUint16(4, 20, true);
            entry.view.setUint16(6, 20, true);
            entry.view.setUint16(8, 0x800, true);
            entry.view.setUint16(14, 33, true);
            entry.view.setUint32(16, crc, true);
            entry.view.setUint32(20, size, true);
            entry.view.setUint32(24, size, true);
            entry.view.setUint16(28, name.length, true);
            entry.view.setUint32(42, offset, true);
            central.push(entry.bytes, name);
            offset += 30 + name.length + size;
        }
        if (signal?.aborted) throw new DOMException('Dibatalkan', 'AbortError');
        const centralSize = central.reduce((sum, bytes) => sum + bytes.length, 0);
        const end = header(22);
        end.view.setUint32(0, 0x06054b50, true);
        end.view.setUint16(8, files.length, true);
        end.view.setUint16(10, files.length, true);
        end.view.setUint32(12, centralSize, true);
        end.view.setUint32(16, offset, true);
        return new Blob([...parts, ...central, end.bytes], { type: 'application/zip' });
    }
    root.SpjLocalZip = { build };
})(globalThis);
