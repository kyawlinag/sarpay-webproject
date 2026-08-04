<?php

namespace App\Http\Controllers;

use App\Models\PhotoNews;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PhotoNewsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $photoNews = PhotoNews::latest()->paginate(10);
        return view('admin.photo-news.index', compact('photoNews'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('admin.photo-news.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'title' => 'required|string|max:255',
            'image_gallery' => 'required|array', // အနည်းဆုံး ပုံတစ်ပုံ ပါရမည်
            'image_gallery.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048' 
        ]);

        $data = $request->only('title');

        // ပုံများကို ပတ်ချာလည်၍ သိမ်းဆည်းခြင်း
        if ($request->hasFile('image_gallery')) {
            $images = [];
            foreach ($request->file('image_gallery') as $file) {
                $images[] = $file->store('photo_news', 'public');
            }
            $data['image_gallery'] = $images;
        }

        PhotoNews::create($data);

        return redirect()->route('admin.photo-news.index')->with('success', 'Photo News အောင်မြင်စွာ တင်ပြီးပါပြီ။');
    }

    /**
     * Display the specified resource.
     */
    public function show(PhotoNews $photoNews)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PhotoNews $photoNews)
    {
        //
        return view('admin.photo-news.edit', compact('photoNews'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PhotoNews $photoNews)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image_gallery.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        $data = $request->only('title');

        // ပုံအသစ်များ ထပ်တင်ပါက အဟောင်းများကို ဖျက်ပြီး အသစ်ပြန်သိမ်းမည်
        if ($request->hasFile('image_gallery')) {
            // အဟောင်းများကို ဖျက်ခြင်း
            if ($photoNews->image_gallery) {
                foreach ($photoNews->image_gallery as $oldImage) {
                    Storage::disk('public')->delete($oldImage);
                }
            }
            
            // အသစ်များကို သိမ်းခြင်း
            $images = [];
            foreach ($request->file('image_gallery') as $file) {
                $images[] = $file->store('photo_news', 'public');
            }
            $data['image_gallery'] = $images;
        }

        $photoNews->update($data);

        return redirect()->route('admin.photo-news.index')->with('success', 'Photo News အောင်မြင်စွာ ပြင်ဆင်ပြီးပါပြီ။');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PhotoNews $photoNews)
    {
        //
        // Storage ထဲရှိ ဓာတ်ပုံများကို အရင်ဖျက်ပါမည်
        if ($photoNews->image_gallery) {
            foreach ($photoNews->image_gallery as $image) {
                Storage::disk('public')->delete($image);
            }
        }
        
        $photoNews->delete();
        return redirect()->route('photo-news.index')->with('success', 'ဖျက်သိမ်းပြီးပါပြီ။');
    }
}
