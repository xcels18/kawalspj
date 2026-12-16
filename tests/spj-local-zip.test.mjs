import { test } from 'node:test';
import assert from 'node:assert/strict';
import '../public/js/spj-local-zip.js';

test('ZIP stores original bytes, UTF-8 names and standard CRC32', async () => {
    globalThis.fetch = async () => new Response('123456789');
    const blob = await SpjLocalZip.build([{ name: 'Dinas/SP2D/bukti-é.pdf', size: 9, url: '/file' }]);
    const bytes = new Uint8Array(await blob.arrayBuffer());
    const view = new DataView(bytes.buffer);
    assert.equal(view.getUint32(0, true), 0x04034b50);
    assert.equal(view.getUint16(8, true), 0); // STORE
    assert.equal(view.getUint32(14, true), 0xcbf43926);
    const length = view.getUint16(26, true);
    assert.equal(new TextDecoder().decode(bytes.slice(30, 30 + length)), 'Dinas/SP2D/bukti-é.pdf');
    assert.equal(new TextDecoder().decode(bytes.slice(30 + length, 39 + length)), '123456789');
    const end = bytes.length - 22;
    assert.equal(view.getUint16(end + 10, true), 1);
    assert.equal(view.getUint32(view.getUint32(end + 16, true), true), 0x02014b50);
});

test('incomplete downloads and server errors fail without generating a ZIP', async () => {
    globalThis.fetch = async () => new Response('short');
    await assert.rejects(SpjLocalZip.build([{ name: 'a.pdf', size: 10, url: '/file' }]), /tidak lengkap/);
    globalThis.fetch = async () => new Response('Error', { status: 403 });
    await assert.rejects(SpjLocalZip.build([{ name: 'a.pdf', size: 10, url: '/file' }]), /Gagal mengambil/);
});

test('oversize and cancellation do not produce archives', async () => {
    await assert.rejects(SpjLocalZip.build([{ name: 'big', size: 1073741825 }]), /maksimal 1 GB/);
    const controller = new AbortController();
    controller.abort();
    globalThis.fetch = async (_, options) => { options.signal.throwIfAborted(); };
    await assert.rejects(SpjLocalZip.build([{ name: 'a', size: 1 }], { signal: controller.signal }), { name: 'AbortError' });
});

test('download failures include HTTP status and the server message', async () => {
    globalThis.fetch = async () => new Response(JSON.stringify({ message: 'Server Error' }), {
        status: 500, headers: { 'Content-Type': 'application/json' },
    });
    await assert.rejects(SpjLocalZip.build([{ name: 'bukti.pdf', size: 9, url: '/file' }]), /HTTP 500: Server Error/);
    globalThis.fetch = async () => new Response(JSON.stringify({ message: 'Unauthenticated.' }), {
        status: 401, headers: { 'Content-Type': 'application/json' },
    });
    await assert.rejects(SpjLocalZip.build([{ name: 'bukti.pdf', size: 9, url: '/file' }]), /HTTP 401: Unauthenticated/);
});
