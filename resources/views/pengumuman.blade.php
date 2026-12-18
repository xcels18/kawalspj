<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Pengumuman</h1>
            <p class="text-sm text-slate-500 mt-0.5">Kelola pemberitahuan di halaman login</p>
        </div>
    </x-slot>
    <style>
        .announcement-editor { padding: 24px; max-width: 1380px; margin: auto; }
        .announcement-grid { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: 20px; }
        .announcement-editor .card-header { display:flex; align-items:center; gap:10px; padding:16px 20px; border-bottom:1px solid var(--ui-line); }
        .announcement-editor h2 { font-size:16px; font-weight:700; color:#183654; }
        .announcement-editor svg { width:18px; height:18px; flex:none; }
        .announcement-editor .card-header svg { color:var(--ui-blue); }
        .announcement-fields { display:grid; gap:16px; padding:20px; }
        .announcement-fields textarea.form-input { height:auto; resize:vertical; line-height:1.5; }
        .announcement-fields .form-input { width:100%; }
        .announcement-fields small { display:block; margin-top:5px; color:#52657b; font-size:12px; }
        .announcement-fields .pair { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
        .announcement-fields .pair > div { min-width:0; }
        .announcement-item { display:grid; gap:10px; }
        .announcement-item + .announcement-item { padding-top:16px; border-top:1px solid var(--ui-line); }
        .announcement-actions { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; padding:16px 20px; margin-top:20px; }
        .announcement-actions button { display:inline-flex; align-items:center; justify-content:center; gap:8px; }
        @media(max-width:1050px) { .announcement-grid { grid-template-columns:minmax(0,1fr); } }
        @media(max-width:640px) {
            .announcement-editor { padding:14px; }
            .announcement-fields { padding:16px; }
            .announcement-fields .pair { grid-template-columns:minmax(0,1fr); }
            .announcement-actions button { width:100%; }
            .announcement-actions > div { width:100%; flex-wrap:wrap; }
        }
    </style>
    <form id="announcement-editor" method="POST" action="{{ route('pengumuman.update') }}" class="announcement-editor">
        @csrf
        @method('PUT')
        @if (session('success'))
            <div role="status" class="alert-success mb-4">{{ session('success') }}</div>
        @endif
        @php
            $sections = [
                ['Pembuka', 'M4 5h16v14H4z M4 9h16 M8 13h8 M8 16h5', [['salam'], ['pesan_pembuka'], ['label_pengumuman'], ['judul_utama'], ['keterangan_instansi'], ['pengantar']]],
                ['Kartu informasi', 'M3 4h18v4H3z M3 11h18v4H3z M3 18h18v3H3z', [['judul_kartu_1','isi_kartu_1'], ['judul_kartu_2','isi_kartu_2'], ['judul_kartu_3','isi_kartu_3']]],
                ['Penutup', 'M4 4h16v16H4z M4 15h16 M8 9l3 3 5-5', [['catatan'], ['teks_tombol','penanda_pengirim']]],
            ];
        @endphp
        <div class="announcement-grid">
            @foreach ($sections as [$title, $icon, $groups])
                <section class="card" @if($loop->last) style="grid-column:1/-1" @endif>
                    <div class="card-header">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true"><path d="{{ $icon }}"/></svg>
                        <h2>{{ $title }}</h2>
                    </div>
                    <div class="announcement-fields">
                        @foreach ($groups as $keys)
                            <div class="{{ $title === 'Kartu informasi' ? 'announcement-item' : (count($keys) > 1 ? 'pair' : '') }}">
                                @foreach ($keys as $key)
                                    @php
                                        [$label, , $limit] = config('announcement.'.$key);
                                        $value = old($key, $content[$key]);
                                        $hint = ['pengantar' => 'Gunakan **teks** untuk mencetak tebal.', 'keterangan_instansi' => 'Gunakan {tahun} untuk menampilkan tahun berjalan.'][$key] ?? null;
                                    @endphp
                                    <div>
                                        <label class="form-label" for="{{ $key }}">{{ $label }} <span class="text-red-500" aria-hidden="true">*</span></label>
                                        @if ($limit > 150)
                                            <textarea class="form-input" rows="{{ $key === 'catatan' ? 2 : 3 }}" id="{{ $key }}" name="{{ $key }}" maxlength="{{ $limit }}" required aria-describedby="{{ $key }}-help">{{ $value }}</textarea>
                                        @else
                                            <input type="text" class="form-input" id="{{ $key }}" name="{{ $key }}" maxlength="{{ $limit }}" required value="{{ $value }}" aria-describedby="{{ $key }}-help">
                                        @endif
                                        <div id="{{ $key }}-help">
                                            @if ($hint)<small>{{ $hint }}</small>@endif
                                            @error($key)<p class="text-sm text-red-600" role="alert">{{ $message }}</p>@enderror
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>
        <div class="card announcement-actions">
            <p class="text-sm text-slate-600">Perubahan langsung tampil di halaman login setelah disimpan.</p>
            <div class="flex gap-3">
                <button type="button" id="preview-announcement" class="btn-secondary" aria-haspopup="dialog">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M2 12Q12 -3 22 12Q12 27 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                    Pratinjau
                </button>
                <button type="submit" class="btn-primary">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" aria-hidden="true"><path d="M4 3h13l4 4v14H3V3z M8 3v6h8V3 M7 21v-8h10v8"/></svg>
                    Simpan Pengumuman
                </button>
            </div>
        </div>
    </form>
    @include('auth.partials.pengumuman', ['previewContent' => $content])
</x-app-layout>
