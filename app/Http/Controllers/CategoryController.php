<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $categories = Category::latest()->paginate(5);
        return view('admin.category.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('admin.category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string'
        ],[
            'name.required' => 'Category အမည်ကို မဖြစ်မနေ ထည့်သွင်းပေးရန် လိုအပ်ပါသည်။',
            'description.required' => 'အကြောင်းအရာ အကွက်ကို ဖြည့်စွက်ပေးပါ။'
        ]);

        // save
        Category::create($request->all());

        // 
        return redirect()->back()->with('success', 'Category အသစ် အောင်မြင်စွာ ထည့်သွင်းပြီးပါပြီ။');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        //
        return view('admin.category.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        // Data checking
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        // Update the category
        $category->update($request->all());

        return redirect()->route('admin.category.index')
                         ->with('success', 'Category အောင်မြင်စွာ ပြင်ဆင်ပြီးပါပြီ။');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('admin.category.index')
                         ->with('success', 'Category အောင်မြင်စွာ ဖျက်ပစ်လိုက်ပါပြီ။');
    }
}
