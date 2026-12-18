<x-app-layout>
    <x-slot name="header"><h1 class="page-title">Backup Aplikasi</h1></x-slot>
    @php
        ['disk'=>$disk,'disks'=>$disks,'status'=>$state,'connected'=>$connected,'running'=>$running,'error'=>$error] = $external;
        $blocked = $external['blocked'];
        $unwritable = isset($blocked[$disk['uid'] ?? '']);
        $recent = $state['recent'] ?? [];
        $last = $recent[0] ?? null;
        $formatSize = static fn($bytes) => $bytes >= 1073741824
            ? number_format($bytes/1073741824, 1, ',', '.').' GB'
            : number_format($bytes/1048576, 2, ',', '.').' MB';
        $formatDate = static fn($timestamp) => \Illuminate\Support\Carbon::createFromTimestamp($timestamp,'Asia/Jayapura')->locale('id')->translatedFormat('d M Y · H.i').' WIT';
    @endphp
    <div class="bk" @if($running) x-data x-init="setTimeout(() => window.location.replace(@js(route('backup.index'))), 8000)" @endif>
        <section class="bk-panel">
            <div class="bk-banner">
                <svg class="bk-art" viewBox="0 0 112 100" aria-hidden="true">
                    <g stroke="#87bfff" fill="#234d84" stroke-width="1.5">
                        @foreach([36,18,0] as $y)
                            <g transform="translate(0 {{ $y }})"><path d="M10 27v12l41 20 42-20V27"/><path fill="#3365a2" d="M10 27 51 7l42 20-42 20Z"/><path d="m18 36 12 6" stroke="#acd4ff"/><circle cx="84" cy="36" r="1.6" fill="#77ead0"/></g>
                        @endforeach
                        <circle cx="82" cy="70" r="23" fill="#126e69" stroke="#71e1c9"/>
                        <path d="M82 57v21m-8-8 8 8 8-8M72 83h20" fill="none" stroke="white" stroke-width="3"/>
                    </g>
                </svg>
                <h2>Backup ke harddisk eksternal</h2>
                <p>Backup pertama menyalin seluruh data. Berikutnya, hanya dokumen baru atau berubah yang perlu disalin.</p>
            </div>
            <div class="bk-body">
                @if(session('disk_notice'))<p class="bk-success" role="status">{{ session('disk_notice') }}</p>@endif
                @if($errors->any())<p role="alert" class="bk-error">{{ $errors->first() }}</p>@endif
                @foreach($blocked as $volume)
                    <div class="bk-note" role="status">
                        <strong>{{ $volume['name'] }} @if($volume['format'])({{ $volume['format'] }})@endif · {{ $volume['readonly'] ? 'Hanya baca' : 'Akses tulis dibatasi' }}</strong>
                        @if($volume['readonly'])
                            <p>Finder dapat membuka file, tetapi macOS tidak mengizinkan KawalSPJ menyimpan backup di sini. Gunakan harddisk lain yang bisa ditulisi, misalnya exFAT atau APFS.</p>
                            <p>Jangan format disk ini sebelum semua file disalin dan diperiksa di tempat lain.</p>
                        @else
                            <p>Periksa izin tulis folder utama harddisk dan izin akses volume eksternal untuk proses server KawalSPJ di macOS.</p>
                        @endif
                    </div>
                @endforeach
                @if($error || $driver !== 'sqlite')
                    <p role="alert" class="bk-error">{{ $error ?: 'Backup harddisk tersedia untuk SQLite.' }}</p>
                @elseif(!$disk && !$disks && !$blocked)
                    <div class="bk-note"><strong>Harddisk belum terdeteksi</strong>
                        <p>Sambungkan harddisk eksternal ke komputer yang menjalankan KawalSPJ, lalu periksa kembali.</p>
                    </div>
                @elseif($disk)
                    <div class="bk-device">
                        <strong>{{ $disk['label'] }}</strong>
                        <span class="{{ $connected ? 'bk-ok' : 'bk-error' }}">{{ $connected ? 'Terhubung' : ($unwritable ? 'Tidak dapat ditulisi' : 'Terputus') }}</span>
                    </div>
                    @if(!$connected && !$unwritable)
                        <p class="bk-note">Sambungkan kembali harddisk terdaftar. Data baru tetap berada di server hingga Anda membuat backup.</p>
                    @elseif($running)
                        <p role="status" class="bk-note">Backup sedang berjalan. Jangan cabut harddisk.
                            @isset($state['progress']) {{ number_format($state['progress'],0,',','.') }} berkas diperiksa. @endisset
                        </p>
                    @elseif(!$unwritable && isset($state['message']))
                        <p role="alert" class="bk-error">{{ $state['message'] }}</p>
                    @elseif(in_array($state['state'] ?? '', ['running','starting']))
                        <p class="bk-note">Belum ada pembaruan dari proses terakhir. Periksa harddisk sebelum mencoba lagi.</p>
                    @endif
                    <dl>
                        <div><dt>Dokumen SPJ di server</dt><dd>{{ number_format($count,0,',','.') }}</dd></div>
                        <div><dt>Titik pemulihan terakhir</dt><dd>{{ $last ? $formatDate($last['at']) : 'Belum ada' }}</dd></div>
                        @if($last)
                            <div><dt>Data disalin saat itu</dt><dd>{{ $formatSize($last['bytes']) }}</dd></div>
                        @endif
                    </dl>
                    @if($connected && !$running)
                        <form method="post" action="{{ route('backup.disk') }}" x-data="{ busy:false }" @submit="busy=true">
                            @csrf
                            <button type="submit" class="bk-submit" :disabled="busy" x-text="busy?'Memulai…':'Backup sekarang'">Backup sekarang</button>
                        </form>
                        <p class="bk-help">Backup hanya berjalan saat admin menekan tombol ini.</p>
                    @endif
                @endif
                @if(!$running && $driver === 'sqlite')
                    @if($disks && (!$disk || count($disks) > (int)$connected))
                        <details @if(!$disk) open @endif>
                            <summary>{{ $disk ? 'Ganti harddisk tujuan' : 'Daftarkan harddisk' }}</summary>
                            <form method="post" action="{{ route('backup.disk') }}">
                                @csrf
                                <label for="volume">Harddisk pada server</label>
                                <select required name="volume" id="volume">
                                    <option value="">Pilih harddisk</option>
                                    @foreach($disks as $uid=>$path)
                                        @if($uid !== ($disk['uid'] ?? null))<option value="{{ $uid }}">{{ $path }}</option>@endif
                                    @endforeach
                                </select>
                                <p>Folder KawalSPJ-Backup akan dibuat di disk ini. Salinan pada disk sebelumnya tetap utuh.</p>
                                <button class="bk-submit" type="submit">Daftarkan harddisk</button>
                            </form>
                        </details>
                    @endif
                    <a class="bk-check" href="{{ route('backup.index') }}">Periksa kembali harddisk</a>
                @endif
                @if($recent)
                    <details><summary>Riwayat backup terakhir</summary>
                        @foreach($recent as $point)
                            <p class="bk-point">{{ $formatDate($point['at']) }} · {{ $point['documents'] }} dokumen SPJ · {{ $formatSize($point['bytes']) }} disalin</p>
                        @endforeach
                    </details>
                @endif
                <p class="bk-meta">Gunakan harddisk terenkripsi dan simpan di tempat aman. Siapa pun yang dapat membuka disk bisa membaca data.</p>
            </div>
        </section>
        <aside class="bk-panel bk-guide">
            <h2>Melindungi pekerjaan harian</h2>
            <ol>
                <li><strong>Setelah selesai bekerja</strong><p>Tekan Backup sekarang, termasuk saat hanya ada perubahan status atau catatan reviu.</p></li>
                <li><strong>Sebelum melepas harddisk</strong><p>Pastikan waktu pemulihan terbaru sudah muncul. Keluarkan harddisk dengan aman dari sistem operasi.</p></li>
                <li><strong>Jika server rusak</strong><p>Buka folder KawalSPJ-Backup di PC lain. Ikuti <code>PANDUAN-HDD.txt</code> untuk memulihkan satu titik beserta seluruh dokumennya.</p></li>
            </ol>
            <details><summary>Unduh ZIP lengkap sebagai alternatif</summary>
                <p>ZIP menyalin ulang semua data ke perangkat ini. Penyimpanan melalui web dijeda selama pembuatan ZIP. Gunakan hanya jika diperlukan.</p>
                <form method="post" action="{{ route('backup.store') }}">
                    @csrf
                    <button class="bk-check" type="submit">Unduh ZIP lengkap</button>
                </form>
            </details>
        </aside>
    </div>
    @include('backup-styles')
</x-app-layout>
