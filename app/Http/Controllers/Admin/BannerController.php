<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class BannerController extends Controller
{
    protected int $maxBanners = 5;

    public function index()
    {
        $banners = Banner::orderBy('sort')->orderBy('id')->get();
        $remaining = max(0, $this->maxBanners - $banners->count());
        [$width, $height] = banner_dimensions();

        return view('admin.banner', compact('banners', 'remaining', 'width', 'height'));
    }

    public function store(Request $request)
    {
        $remaining = max(0, $this->maxBanners - Banner::count());
        if ($remaining <= 0) {
            return redirect()->route('admin.banner')->with('error', 'Maksimal ' . $this->maxBanners . ' banner.');
        }

        $request->validate([
            'images' => 'required|array|max:' . $remaining,
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:5120',
            'titles.*' => 'nullable|string|max:120',
            'subtitles.*' => 'nullable|string|max:160',
        ]);

        [$width, $height] = banner_dimensions();
        $destDir = public_path('banners');
        if (!File::exists($destDir)) {
            File::makeDirectory($destDir, 0755, true);
        }

        $sort = (int) Banner::max('sort') + 1;
        foreach ($request->file('images', []) as $i => $file) {
            $name = 'banner-' . time() . '-' . $i . '.' . $file->getClientOriginalExtension();
            $dest = $destDir . DIRECTORY_SEPARATOR . $name;
            crop_banner_image($file->getRealPath(), $dest, $width, $height);
            if (!File::exists($dest)) {
                $file->move($destDir, $name);
            }
            Banner::create([
                'image' => $name,
                'title' => $request->input("titles.$i"),
                'subtitle' => $request->input("subtitles.$i"),
                'sort' => $sort++,
            ]);
        }

        return redirect()->route('admin.banner')->with('success', 'Banner berhasil ditambahkan.');
    }

    public function destroy(Banner $banner)
    {
        $path = public_path('banners/' . $banner->image);
        if (File::exists($path)) {
            File::delete($path);
        }
        $banner->delete();

        return redirect()->route('admin.banner')->with('success', 'Banner dihapus.');
    }
}
