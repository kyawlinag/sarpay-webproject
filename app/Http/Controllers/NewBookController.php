<?php

namespace App\Http\Controllers;

use App\Models\NewBook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NewBookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $newBook = NewBook::latest()->paginate(10);
        return view('admin.new_book.index', compact('newBook'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.new_book.create');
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
            $input['image'] = $request->file('image')->store('new_book/images', 'public');
        }


        NewBook::create($input);

        return redirect()->route('admin.new_book.index')->with('success', 'အချက်အလက်အသစ် သိမ်းဆည်းပြီးပါပြီ။');
    }

    /**
     * Display the specified resource.
     */
    public function show(NewBook $newBook)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(NewBook $newBook)
    {
        return view('admin.new_book.edit', compact('newBook'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, NewBook $newBook)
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
            if ($newBook->image) {
                Storage::disk('public')->delete($newBook->image);
            }
            $input['image'] = $request->file('image')->store('new_book/images', 'public');
        }


        $newBook->update($input);

        return redirect()->route('admin.new_book.index')->with('success', 'အချက်အလက်ကို ပြင်ဆင်ပြီးပါပြီ။');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(NewBook $newBook)
    {
        
        if ($newBook->image) {
            Storage::disk('public')->delete($newBook->image);
        }

        $newBook->delete();
        return redirect()->route('admin.new_book.index')->with('success', 'ဖျက်သိမ်းပြီးပါပြီ။');
    }
}
