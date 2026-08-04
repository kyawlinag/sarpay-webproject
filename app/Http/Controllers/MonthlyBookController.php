<?php

namespace App\Http\Controllers;

use App\Models\MonthlyBook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MonthlyBookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $monthBook = MonthlyBook::latest()->paginate(10);
        return view('admin.monthly_book.index', compact('monthBook'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.monthly_book.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'reference' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // 2MB Max
            'created_date' => 'required|date',
        ]);

        $input = $request->all();

        // Image upload code
        if ($request->hasFile('image')) {
            $input['image'] = $request->file('image')->store('monthly_book/images', 'public');
        }


        MonthlyBook::create($input);

        return redirect()->route('admin.monthly_book.index')->with('success', 'အချက်အလက်အသစ် သိမ်းဆည်းပြီးပါပြီ။');
    }

    /**
     * Display the specified resource.
     */
    public function show(MonthlyBook $monthlyBook)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MonthlyBook $monthlyBook)
    {
        return view('admin.monthly_book.edit', compact('monthlyBook'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MonthlyBook $monthlyBook)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'reference' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // 2MB Max
            'created_date' => 'required|date',
        ]);

        $input = $request->all();

        if ($request->hasFile('image')) {
            if ($monthlyBook->image) {
                Storage::disk('public')->delete($monthlyBook->image);
            }
            $input['image'] = $request->file('image')->store('monthly_book/images', 'public');
        }


        $monthlyBook->update($input);

        return redirect()->route('admin.monthly_book.index')->with('success', 'အချက်အလက်ကို ပြင်ဆင်ပြီးပါပြီ။');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MonthlyBook $monthlyBook)
    {
        if ($monthlyBook->image) {
            Storage::disk('public')->delete($monthlyBook->image);
        }

        $monthlyBook->delete();
        return redirect()->route('admin.monthly_book.index')->with('success', 'ဖျက်သိမ်းပြီးပါပြီ။');
    }
}
