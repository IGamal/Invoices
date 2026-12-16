<?php

namespace App\Http\Controllers;

use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SectionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sections = Section::all();
        return view('sections.index', compact('sections'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'section_name' => ['required', 'string', 'min:3', 'max:255', 'unique:sections'],
            'description' => ['required', 'string', 'min:3', 'max:255'],
            ], [
                 'section_name.unique' => 'اسم القسم موجود بالفعل',
                'section_name.required' => 'اسم القسم مطلوب',
                'section_name.min'      => 'اسم القسم يجب أن يكون 3 أحرف على الأقل',
                'description.required'  => 'حقل الوصف مطلوب',
            ]);

        $validated['user_id'] = Auth::id();

        Section::create($validated);

        return redirect()->back()->with('success', 'تم إضافة القسم بنجاح');
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $id = $request->id;

        $validated = $request->validate([
            'section_name' => ['required', 'string', 'min:3', 'max:255', 'unique:sections,section_name,' . $id],
            'description' => ['required', 'string', 'min:3', 'max:255'],
        ], [
            'section_name.unique' => 'اسم القسم موجود بالفعل',
            'section_name.required' => 'اسم القسم مطلوب',
            'section_name.min'      => 'اسم القسم يجب أن يكون 3 أحرف على الأقل',
            'description.required'  => 'حقل الوصف مطلوب',
        ]);

        $section = Section::findOrFail($id);

        $section->update($validated);

        return redirect()->back()->with('success', 'تم تعديل القسم بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        $section = Section::findOrFail($request->id);

        $section->delete();

        return redirect()->back()->with('success', 'تم حذف القسم بنجاح');
    }
}
