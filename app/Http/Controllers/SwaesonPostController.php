<?php

namespace App\Http\Controllers;

use App\Models\SwaesonPost;
use App\Http\Requests\StroeSwaesonPostRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class SwaesonPostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $swaesons = SwaesonPost::latest()->paginate(10);
        // $posts = SwaesonPost::latest('created_date')->paginate(10);
        return view('admin.swaeson.index', compact('swaesons'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.swaeson.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StroeSwaesonPostRequest $request)
    {
        //
        $data = $request->validated();

        // PDF တက်လာရင် public storage ထဲ သိမ်းမယ်
        if ($request->hasFile('pdf')) {
            $data['pdf'] = $request->file('pdf')->store('swaeson/pdfs', 'public');
        }

        // Image တက်လာရင် သိမ်းမယ်
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('swaeson/images', 'public');
        }

        SwaesonPost::create($data);

        return redirect()->route('admin.swaeson.index')->with('success', 'Post created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(SwaesonPost $swaesonPost)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $swaesonPost = SwaesonPost::findOrFail($id); 
    
        return view('admin.swaeson.edit', compact('swaesonPost'));
        // return view('admin.swaeson.edit', compact('swaesonPost'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StroeSwaesonPostRequest $request, $id)
    {
        $swaesonPost = SwaesonPost::findOrFail($id);
        $data = $request->validated();

        // PDF အသစ်ပါလာရင် အဟောင်းဖျက်ပြီး အသစ်လဲမယ်
        if ($request->hasFile('pdf')) {
            if ($swaesonPost->pdf) {
                Storage::disk('public')->delete($swaesonPost->pdf);
            }
            $data['pdf'] = $request->file('pdf')->store('swaeson/pdfs', 'public');
        }

        // Image အသစ်ပါလာရင် အဟောင်းဖျက်ပြီး အသစ်လဲမယ်
        if ($request->hasFile('image')) {
            if ($swaesonPost->image) {
                Storage::disk('public')->delete($swaesonPost->image);
            }
            $data['image'] = $request->file('image')->store('swaeson/images', 'public');
        }

        $swaesonPost->update($data);

        return redirect()->route('admin.swaeson.index')->with('success', 'Post updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // ID ဖြင့် data ကို ရှာဖွေမည်
        $swaesonPost = SwaesonPost::findOrFail($id);

        // ပတ်သက်နေတဲ့ file တွေကို storage ထဲကပါ တစ်ခါတည်းဖျက်မယ်
        if ($swaesonPost->pdf) {
            Storage::disk('public')->delete($swaesonPost->pdf);
        }
        
        if ($swaesonPost->image) {
            Storage::disk('public')->delete($swaesonPost->image);
        }

        // Database ထဲက အချက်အလက်ကို ဖျက်မည်
        $swaesonPost->delete();

        return redirect()->route('admin.swaeson.index')->with('success', 'Post deleted successfully!');
    }
}
