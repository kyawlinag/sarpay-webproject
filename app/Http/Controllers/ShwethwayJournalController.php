<?php

namespace App\Http\Controllers;

use App\Models\ShwethwayJournal;
use Illuminate\Http\Request;

class ShwethwayJournalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $journals = ShwethwayJournal::latest()->paginate(10);
        return view('admin.shwethway-journals.index', compact('journals'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.shwethway-journals.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Image နှင့် PDF format စစ်ဆေးခြင်း
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'reference' => 'required', 
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Max 2MB
            'pdf' => 'nullable|mimes:pdf|max:10240', // Max 10MB PDF
            'created_date' => 'required|date',
        ]);

        $data = $request->all();

        // Image upload code
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('shwethway/images', 'public');
        }

        // PDF upload code
        if ($request->hasFile('pdf')) {
            $data['pdf'] = $request->file('pdf')->store('shwethway/pdfs', 'public');
        }

        ShwethwayJournal::create($data);

        return redirect()->route('admin.shwethway-journals.index')
                         ->with('success', 'ရွှေသွေးဂျာနယ်အချက်အလက်အသစ်ကို သိမ်းဆည်းပြီးပါပြီ။');
    }

    /**
     * Display the specified resource.
     */
    public function show(ShwethwayJournal $shwethwayJournal)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ShwethwayJournal $shwethwayJournal)
    {
        return view('admin.shwethway-journals.edit', compact('shwethwayJournal'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ShwethwayJournal $shwethwayJournal)
    {
        //
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'reference' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'pdf' => 'nullable|mimes:pdf|max:10240',
            'created_date' => 'required|date',
        ]);

        $data = $request->all();

        // Update Image
        if ($request->hasFile('image')) {
            if ($shwethwayJournal->image) {
                Storage::disk('public')->delete($shwethwayJournal->image);
            }
            $data['image'] = $request->file('image')->store('shwethway/images', 'public');
        }

        // Update PDF
        if ($request->hasFile('pdf')) {
            if ($shwethwayJournal->pdf) {
                Storage::disk('public')->delete($shwethwayJournal->pdf);
            }
            $data['pdf'] = $request->file('pdf')->store('shwethway/pdfs', 'public');
        }

        $shwethwayJournal->update($data);

        return redirect()->route('admin.shwethway-journals.index')
                         ->with('success', 'ဂျာနယ်အချက်အလက်များကို ပြင်ဆင်ပြီးပါပြီ။');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ShwethwayJournal $shwethwayJournal)
    {
        // File များပါ တစ်ပါတည်း ဖျက်ပစ်မည်
        if ($shwethwayJournal->image) {
            Storage::disk('public')->delete($shwethwayJournal->image);
        }
        if ($shwethwayJournal->pdf) {
            Storage::disk('public')->delete($shwethwayJournal->pdf);
        }

        $shwethwayJournal->delete();

        return redirect()->route('shwethway-journals.index')
                         ->with('success', 'ဂျာနယ်ကို ဖျက်သိမ်းပြီးပါပြီ။');
    }
}
