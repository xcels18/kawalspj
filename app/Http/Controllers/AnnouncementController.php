<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function edit()
    {
        return view('pengumuman', ['content' => AppSetting::loginAnnouncement()]);
    }

    public function update(Request $request)
    {
        foreach (config('announcement') as $key => [$label, , $limit]) {
            $rules[$key] = ['required', 'string', 'max:'.$limit];
            $labels[$key] = $label;
        }
        $content = $request->validate($rules, [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'max' => ':attribute maksimal :max karakter.',
        ], $labels);
        AppSetting::setValue(AppSetting::LOGIN_ANNOUNCEMENT, json_encode($content, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE), $request->user()->id);

        return back()->with('success', 'Pengumuman telah diperbarui di halaman login.');
    }
}
