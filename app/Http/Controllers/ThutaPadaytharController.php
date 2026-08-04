<?php

namespace App\Http\Controllers;

use App\Models\ThutaPadaythar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ThutaPadaytharController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $thuta = ThutaPadaythar::latest()->paginate(10);
        return view('admin.thuta_padaythar.index', compact('thuta'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.thuta_padaythar.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation with error handling
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'nullable|numeric|min:0',
            'reference' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // 2MB Max
            'pdf' => 'nullable|mimes:pdf|max:10240', // 10MB Max
            'created_date' => 'required|date',
        ]);

        $input = $request->all();

        // Image Upload Handle
        if ($request->hasFile('image')) {
            $imageName = time() . '_img.' . $request->image->extension();
            $request->image->move(public_path('thuta/images'), $imageName);
            $input['image'] = 'thuta/images/' . $imageName;
        }

        // PDF Upload Handle
        if ($request->hasFile('pdf')) {
            $pdfName = time() . '_doc.' . $request->pdf->extension();
            $request->pdf->move(public_path('thuta/pdf'), $pdfName);
            $input['pdf'] = 'thuta/pdf/' . $pdfName;
        }

        ThutaPadaythar::create($input);

        return redirect()->route('admin.thuta_padaythar.index')->with('success', 'အချက်အလက်အသစ် သိမ်းဆည်းပြီးပါပြီ။');
    }

    /**
     * Display the specified resource.
     */
    public function show(ThutaPadaythar $thutaPadaythar)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ThutaPadaythar $thutaPadaythar)
    {
        return view('admin.thuta_padaythar.edit', compact('thutaPadaythar'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ThutaPadaythar $thutaPadaythar)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'nullable|numeric|min:0',
            'reference' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'pdf' => 'nullable|mimes:pdf|max:10240',
            'created_date' => 'required|date',
        ]);

        $input = $request->all();

        if ($request->hasFile('image')) {
            // Old image delete
            if ($thutaPadaythar->image && file_exists(public_path($thutaPadaythar->image))) {
                unlink(public_path($thutaPadaythar->image));
            }
            $imageName = time() . '_img.' . $request->image->extension();
            $request->image->move(public_path('thuta/images'), $imageName);
            $input['image'] = 'thuta/images' . $imageName;
        }

        if ($request->hasFile('pdf')) {
            // Old PDF delete
            if ($thutaPadaythar->pdf && file_exists(public_path($thutaPadaythar->pdf))) {
                unlink(public_path($thutaPadaythar->pdf));
            }
            $pdfName = time() . '_doc.' . $request->pdf->extension();
            $request->pdf->move(public_path('thuta/pdf'), $pdfName);
            $input['pdf'] = 'thuta/pdf' . $pdfName;
        }

        $thutaPadaythar->update($input);

        return redirect()->route('admin.thuta_padaythar.index')->with('success', 'အချက်အလက်ကို ပြင်ဆင်ပြီးပါပြီ။');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ThutaPadaythar $thutaPadaythar)
    {
        // File များကို server ပေါ်မှပါ ဖျက်ခြင်း
        if ($thutaPadaythar->image && file_exists(public_path($thutaPadaythar->image))) {
            unlink(public_path($thutaPadaythar->image));
        }
        if ($thutaPadaythar->pdf && file_exists(public_path($thutaPadaythar->pdf))) {
            unlink(public_path($thutaPadaythar->pdf));
        }

        $thutaPadaythar->delete();
        return redirect()->route('admin.thuta_padaythar.index')->with('success', 'ဖျက်သိမ်းပြီးပါပြီ။');
    }
}
