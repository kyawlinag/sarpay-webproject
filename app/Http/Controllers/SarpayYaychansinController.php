<?php

namespace App\Http\Controllers;

use App\Models\SarpayYaychansin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SarpayYaychansinController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sarpayYaychansin = SarpayYaychansin::latest()->paginate(10);
        return view('admin.sarpay_yaychansin.index', compact('sarpayYaychansin'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.sarpay_yaychansin.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation with error handling
        $request->validate([
            'name' => 'required|string|max:255',
            'reference' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // 2MB Max
            'pdf' => 'nullable|mimes:pdf|max:10240', // 10MB Max
            'created_date' => 'required|date',
        ]);

        $input = $request->all();

        // Image Upload Handle
        if ($request->hasFile('image')) {
            $imageName = time() . '_img.' . $request->image->extension();
            $request->image->move(public_path('sarpay-yaysin/images'), $imageName);
            $input['image'] = 'sarpay-yaysin/images/' . $imageName;
        }

        // PDF Upload Handle
        if ($request->hasFile('pdf')) {
            $pdfName = time() . '_doc.' . $request->pdf->extension();
            $request->pdf->move(public_path('sarpay-yaysin/pdf'), $pdfName);
            $input['pdf'] = 'sarpay-yaysin/pdf/' . $pdfName;
        }

        SarpayYaychansin::create($input);

        return redirect()->route('admin.sarpay_yaychansin.index')->with('success', 'အချက်အလက်အသစ် သိမ်းဆည်းပြီးပါပြီ။');
    }

    /**
     * Display the specified resource.
     */
    public function show(SarpayYaychansin $sarpayYaychansin)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SarpayYaychansin $sarpayYaychansin)
    {
        return view('admin.sarpay_yaychansin.edit', compact('sarpayYaychansin'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SarpayYaychansin $sarpayYaychansin)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'reference' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'pdf' => 'nullable|mimes:pdf|max:10240',
            'created_date' => 'required|date',
        ]);

        $input = $request->all();

        if ($request->hasFile('image')) {
            // Old image delete
            if ($sarpayYaychansin->image && file_exists(public_path($sarpayYaychansin->image))) {
                unlink(public_path($sarpayYaychansin->image));
            }
            $imageName = time() . '_img.' . $request->image->extension();
            $request->image->move(public_path('sarpay-yaysin/images'), $imageName);
            $input['image'] = 'sarpay-yaysin/images/' . $imageName;
        }

        if ($request->hasFile('pdf')) {
            // Old PDF delete
            if ($sarpayYaychansin->pdf && file_exists(public_path($sarpayYaychansin->pdf))) {
                unlink(public_path($sarpayYaychansin->pdf));
            }
            $pdfName = time() . '_doc.' . $request->pdf->extension();
            $request->pdf->move(public_path('sarpay-yaysin/pdf'), $pdfName);
            $input['pdf'] = 'sarpay-yaysin/pdf/' . $pdfName;
        }

        $sarpayYaychansin->update($input);

        return redirect()->route('admin.sarpay_yaychansin.index')->with('success', 'အချက်အလက်ကို ပြင်ဆင်ပြီးပါပြီ။');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SarpayYaychansin $sarpayYaychansin)
    {
        // File များကို server ပေါ်မှပါ ဖျက်ခြင်း
        if ($sarpayYaychansin->image && file_exists(public_path($sarpayYaychansin->image))) {
            unlink(public_path($sarpayYaychansin->image));
        }
        if ($sarpayYaychansin->pdf && file_exists(public_path($sarpayYaychansin->pdf))) {
            unlink(public_path($sarpayYaychansin->pdf));
        }

        $sarpayYaychansin->delete();
        return redirect()->route('admin.sarpay_yaychansin.index')->with('success', 'ဖျက်သိမ်းပြီးပါပြီ။');
    }
}
