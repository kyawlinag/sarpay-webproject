<?php

namespace App\Http\Controllers;

use App\Models\Pyantan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PyantanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pyantan = Pyantan::latest()->paginate(10);
        return view('admin.pyantan.index', compact('pyantan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pyantan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'reference' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // 2MB Max
            'pdf' => 'nullable|mimes:pdf|max:10240', // 10MB Max
            'created_date' => 'required|date',
        ]);

        $input = $request->all();

        // Image upload code
        if ($request->hasFile('image')) {
            $input['image'] = $request->file('image')->store('pyantan/images', 'public');
        }

        // PDF upload code
        if ($request->hasFile('pdf')) {
            $input['pdf'] = $request->file('pdf')->store('pyantan/pdfs', 'public');
        }


        Pyantan::create($input);

        return redirect()->route('admin.pyantan.index')->with('success', 'အချက်အလက်အသစ် သိမ်းဆည်းပြီးပါပြီ။');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pyantan $pyantan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pyantan $pyantan)
    {
        return view('admin.pyantan.edit', compact('pyantan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pyantan $pyantan)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'reference' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'pdf' => 'nullable|mimes:pdf|max:10240',
            'created_date' => 'required|date',
        ]);

        $input = $request->all();

        // PDF အသစ်ပါလာရင် အဟောင်းဖျက်ပြီး အသစ်လဲမယ်
        if ($request->hasFile('pdf')) {
            if ($pyantan->pdf) {
                Storage::disk('public')->delete($pyantan->pdf);
            }
            $input['pdf'] = $request->file('pdf')->store('pyantan/pdfs', 'public');
        }

        // Image အသစ်ပါလာရင် အဟောင်းဖျက်ပြီး အသစ်လဲမယ်
        if ($request->hasFile('image')) {
            if ($pyantan->image) {
                Storage::disk('public')->delete($pyantan->image);
            }
            $input['image'] = $request->file('image')->store('pyantan/images', 'public');
        }

        $pyantan->update($input);

        return redirect()->route('admin.pyantan.index')->with('success', 'အချက်အလက်ကို ပြင်ဆင်ပြီးပါပြီ။');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pyantan $pyantan)
    {
        if ($pyantan->pdf) {
            Storage::disk('public')->delete($pyantan->pdf);
        }
        if ($pyantan->image) {
            Storage::disk('public')->delete($pyantan->image);
        }

        $pyantan->delete();
        return redirect()->route('admin.pyantan.index')->with('success', 'ဖျက်သိမ်းပြီးပါပြီ။');
    }
}
