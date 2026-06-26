<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Http\Requests\StoreBannerRequest;
use App\Http\Requests\UpdateBannerRequest;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class BannerController extends Controller
{
    /**
     * Display a listing of banners.
     */
    public function index()
    {
        $banners = Banner::orderBy('display_order', 'asc')->paginate(10);
        return view('banners.index', compact('banners'));
    }

    /**
     * Show the form for creating a new banner.
     */
    public function create()
    {
        return view('banners.create');
    }

    /**
     * Store a newly created banner in storage.
     */
    public function store(StoreBannerRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('img_file')) {
            $image = $request->file('img_file');
            $imageName = time() . '_' . Str::slug($request->title) . '.' . $image->getClientOriginalExtension();
            
            // Ensure target directory exists
            $targetDir = public_path('assets/images/banners');
            if (!File::exists($targetDir)) {
                File::makeDirectory($targetDir, 0755, true);
            }

            $image->move($targetDir, $imageName);
            $data['img_url'] = 'assets/images/banners/' . $imageName;
        }

        // Remove the temporary upload file parameter
        unset($data['img_file']);

        Banner::create($data);

        return redirect()->route('banners.index')->with('success', 'Banner created successfully.');
    }

    /**
     * Show the form for editing the specified banner.
     */
    public function edit(Banner $banner)
    {
        return view('banners.edit', compact('banner'));
    }

    /**
     * Update the specified banner in storage.
     */
    public function update(UpdateBannerRequest $request, Banner $banner)
    {
        $data = $request->validated();

        if ($request->hasFile('img_file')) {
            // Delete old file if it was uploaded locally
            if ($banner->img_url && Str::startsWith($banner->img_url, 'assets/images/banners/') && File::exists(public_path($banner->img_url))) {
                File::delete(public_path($banner->img_url));
            }

            $image = $request->file('img_file');
            $imageName = time() . '_' . Str::slug($request->title) . '.' . $image->getClientOriginalExtension();
            
            $targetDir = public_path('assets/images/banners');
            if (!File::exists($targetDir)) {
                File::makeDirectory($targetDir, 0755, true);
            }

            $image->move($targetDir, $imageName);
            $data['img_url'] = 'assets/images/banners/' . $imageName;
        } elseif (empty($data['img_url'])) {
            // Retain old image url if no new file or URL string is passed
            $data['img_url'] = $banner->img_url;
        }

        unset($data['img_file']);

        $banner->update($data);

        return redirect()->route('banners.index')->with('success', 'Banner updated successfully.');
    }

    /**
     * Remove the specified banner from storage.
     */
    public function destroy(Banner $banner)
    {
        // Delete local image file if it exists
        if ($banner->img_url && Str::startsWith($banner->img_url, 'assets/images/banners/') && File::exists(public_path($banner->img_url))) {
            File::delete(public_path($banner->img_url));
        }

        $banner->delete();

        return redirect()->route('banners.index')->with('success', 'Banner deleted successfully.');
    }
}
