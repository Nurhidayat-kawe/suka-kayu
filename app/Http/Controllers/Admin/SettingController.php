<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    protected array $fields = [
        'company_name' => 'Nama Perusahaan',
        'company_tagline' => 'Tagline / Deskripsi Singkat',
        'address' => 'Alamat',
        'email' => 'Email',
        'whatsapp' => 'Nomor WhatsApp (format internasional, tanpa +, mis. 628123456789)',
    ];

    public function index()
    {
        $settings = Setting::pluck('value', 'key')->all();
        return view('admin.settings', compact('settings'));
    }

    public function update(Request $request)
    {
        $rules = [];
        foreach ($this->fields as $key => $label) {
            $rules[$key] = 'required|string';
        }

        $data = $request->validate($rules);

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return redirect()->route('admin.settings')->with('success', 'Pengaturan berhasil disimpan.');
    }
}
