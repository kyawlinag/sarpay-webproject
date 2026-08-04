<?php

namespace App\Http\Controllers;

use App\Models\PyithuBook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PyithuBookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books = PyithuBook::latest()->paginate(10);
        return view('admin.pyithu-book.index', compact('books'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pyithu-book.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'book_name' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'price' => 'required|numeric',
            'reference' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'created_date' => 'required|date',
        ]);

        $data = $request->all();

        // ပုံတင်ထားလျှင် public disk ထဲသို့ သိမ်းဆည်းမည်
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('pyithu-books', 'public');
            $data['image'] = $imagePath;
        }

        PyithuBook::create($data);

        return redirect()->route('admin.pyithu-book.index')
                         ->with('success', 'စာအုပ်အချက်အလက်အသစ်ကို အောင်မြင်စွာ ထည့်သွင်းပြီးပါပြီ။');
    
    }

    /**
     * Display the specified resource.
     */
    public function show(PyithuBook $pyithuBook)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PyithuBook $pyithuBook)
    {
        return view('admin.pyithu-book.edit', compact('pyithuBook'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PyithuBook $pyithuBook)
    {
        $request->validate([
            'book_name' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'price' => 'required|numeric',
            'reference' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'created_date' => 'required|date',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            // ပုံဟောင်းရှိရင် ဖြတ်ထုတ်မည်
            if ($pyithuBook->image) {
                Storage::disk('public')->delete($pyithuBook->image);
            }
            $imagePath = $request->file('image')->store('books', 'public');
            $data['image'] = $imagePath;
        }

        $pyithuBook->update($data);

        return redirect()->route('admin.pyithu-book.index')
                         ->with('success', 'စာအုပ်အချက်အလက်ကို ပြင်ဆင်ပြီးပါပြီ။');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PyithuBook $pyithuBook)
    {
        if ($pyithuBook->image) {
            Storage::disk('public')->delete($pyithuBook->image);
        }
        
        $pyithuBook->delete();

        return redirect()->route('admin.pyithu-book.index')
                         ->with('success', 'စာအုပ်အချက်အလက်ကို ဖျက်သိမ်းပြီးပါပြီ။');
    }
}
