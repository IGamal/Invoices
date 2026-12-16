<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Section;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::all();
        $sections = Section::all();

        return view ('products.index', compact('products','sections'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_name' => ['required', 'string', 'min:3', 'max:255'],
            'description' => ['required', 'string', 'min:3', 'max:255'],
            'section_id' => ['required']
        ], [
            'product_name.required' => 'اسم المنتج مطلوب',
            'product_name.min'      => 'اسم المنتج يجب أن يكون 3 أحرف على الأقل',
            'description.required'  => 'حقل الوصف مطلوب',
            'section_id.required' => 'برجاء اختيار احد الاقسام'
        ]);

        Product::create($validated);

        return redirect()->back()->with('success', 'تم إضافة المنتج بنجاح');

    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,Product $product)
    {
        $validated = $request->validate([
            'product_name' => ['required', 'string', 'min:3', 'max:255'],
            'description' => ['required', 'string', 'min:3', 'max:255'],
            'section_id' => ['required']
        ], [
            'product_name.required' => 'اسم المنتج مطلوب',
            'product_name.min'      => 'اسم المنتج يجب أن يكون 3 أحرف على الأقل',
            'description.required'  => 'حقل الوصف مطلوب',
            'section_id.required' => 'برجاء اختيار احد الاقسام'
        ]);

        $product->update($validated);

        return redirect()->back()->with('success', 'تم تعديل المنتج بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->back()->with('success', 'تم حذف المنتج بنجاح');
    }
}
