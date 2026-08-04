<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        // Category များကို ကြိုတင်ဆွဲယူထားခြင်း (N+1 query problem မဖြစ်စေရန် with ကိုသုံးပါသည်)
        $query = News::with('category')->latest();

        // ၁။ Title ဖြင့် ရှာဖွေထားခြင်း ရှိ/မရှိ စစ်ဆေးခြင်း 
        if ($request->filled('title')) {
            $query->where('title', 'like', '%' . $request->title . '%');
        }

        // ၂။ Category ဖြင့် ရွေးချယ်ရှာဖွေထားခြင်း ရှိ/မရှိ စစ်ဆေးခြင်း 
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Pagination ဖြင့်ထုတ်ယူခြင်း (withQueryString သည် page ကူးသော်လည်း filter များကို ဆက်ထိန်းထားပေးပါသည်)
        $posts = $query->paginate(10)->withQueryString(); 
        
        // Form ထဲရှိ Dropdown အတွက် Category အားလုံးကို ယူခြင်း
        $categories = Category::all();
        $posts = News::with('category')->latest()->paginate(10);
        return view('admin.news.index', compact('posts', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.news.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'body' => 'required',
            'feature_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'image_gallery.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048' // Gallery ပုံများစစ်ရန်
        ]);

        $data = $request->except(['feature_image', 'image_gallery']);

        // 1. Feature Image Upload
        if ($request->hasFile('feature_image')) {
            $data['feature_image'] = $request->file('feature_image')->store('news/features', 'public');
        }

        // 2. Image Gallery Upload (Multiple Files)
        if ($request->hasFile('image_gallery')) {
            $gallery = [];
            foreach ($request->file('image_gallery') as $file) {
                $gallery[] = $file->store('news/gallery', 'public');
            }
            $data['image_gallery'] = $gallery;
        }

        News::create($data);

        return redirect()->route('admin.news.index')->with('success', 'News အသစ် တင်ပြီးပါပြီ။');
    }

    public function edit(News $news)
    {
        $categories = Category::all();
        return view('admin.news.edit', compact('news', 'categories'));
    }

    public function update(Request $request, News $news)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'body' => 'required',
            'feature_image' => 'nullable|image|max:2048',
            'image_gallery.*' => 'nullable|image|max:2048'
        ]);

        $data = $request->except(['feature_image', 'image_gallery']);

        // Feature Image အသစ်တင်ရင် အဟောင်းကိုဖျက်ပြီး အသစ်ထည့်မည်
        if ($request->hasFile('feature_image')) {
            if ($news->feature_image) Storage::disk('public')->delete($news->feature_image);
            $data['feature_image'] = $request->file('feature_image')->store('news/features', 'public');
        }

        // Gallery အသစ်တင်ရင် အဟောင်းတွေကို ဖျက်ပြီး အသစ်ပြန်သိမ်းမည် (လိုသလို ပြင်ရေးနိုင်ပါသည်)
        if ($request->hasFile('image_gallery')) {
            if ($news->image_gallery) {
                foreach ($news->image_gallery as $oldImage) {
                    Storage::disk('public')->delete($oldImage);
                }
            }
            $gallery = [];
            foreach ($request->file('image_gallery') as $file) {
                $gallery[] = $file->store('news/gallery', 'public');
            }
            $data['image_gallery'] = $gallery;
        }

        $news->update($data);

        return redirect()->route('admin.news.index')->with('success', 'News ပြင်ဆင်ပြီးပါပြီ။');
    }

    public function destroy(News $news)
    {
        // ဓာတ်ပုံအဟောင်းများ ဖျက်ပစ်ခြင်း
        if ($news->feature_image) Storage::disk('public')->delete($news->feature_image);
        if ($news->image_gallery) {
            foreach ($news->image_gallery as $img) Storage::disk('public')->delete($img);
        }
        
        $news->delete();
        return redirect()->route('admin.news.index')->with('success', 'Post ဖျက်လိုက်ပါပြီ။');
    }
}
