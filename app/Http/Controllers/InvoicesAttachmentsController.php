<?php

namespace App\Http\Controllers;

use App\Models\invoices_attachments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;


class InvoicesAttachmentsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'file_name' => ['required','mimes:pdf,jpeg,png,jpg,'],
            'invoice_id' => ['required'],
            'invoice_number' => ['required'],
        ],[
            'file_name.mimes' => 'صيفة المرفق يجب انت تكون pdf,jpeg,png,jpg'
        ]);

        if($request->has('file_name'))
        {
            $file = $data['file_name'];
            $filePath = $file->store('invoices', 'public');
            $data['file_name'] = $filePath;
        }
        $data['user_id'] = Auth::id();

        invoices_attachments::create($data);

        return redirect()->back()->with('success', 'تم إضافه المرفق بنجاح');

    }

    /**
     * Display the specified resource.
     */
    public function show(invoices_attachments $invoices_attachments)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(invoices_attachments $invoices_attachments)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, invoices_attachments $invoices_attachments)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(invoices_attachments $invoices_attachments)
    {
        //
    }
    public function open_file($file_name)
    {
        if (!Storage::disk('public')->exists($file_name)) {
            abort(404);
        }

        return Storage::disk('public')->response($file_name);
    }

    public function get_file($file_name)
    {
        if (!Storage::disk('public')->exists($file_name)) {
            abort(404);
        }

        return Storage::disk('public')->download($file_name);
    }

    public function delete_file(Request $request)
    {
        $invoices_attachments = invoices_attachments::findOrFail($request->id_file);

        if ($request->file_name)
        {
            Storage::disk('public')->delete($request->file_name);

            $invoices_attachments->update(["file_name" => '']);
           // $invoices_attachments->delete();
        }

        return redirect()->back()
            ->with('success', 'تم حذف المرفق بنجاح');
    }



}
