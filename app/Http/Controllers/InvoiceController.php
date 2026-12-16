<?php

namespace App\Http\Controllers;

use App\Exports\InvoicesExport;
use App\Models\Invoice;
use App\Models\invoices_attachments;
use App\Models\invoices_details;
use App\Models\Section;
use App\Models\User;
use App\Notifications\AddInvoice;
use App\Notifications\Invoice_Added;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $invoices = Invoice::all();

        return view('invoices.index',compact('invoices'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $sections = Section::all();

        return view('invoices.create', compact('sections'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->all();;

        $validated['status'] = 'غير مدفوع';
        $validated['value_status'] = '2' ;

        $invoice = Invoice::create($validated);

        $validated = $request->only(['invoice_number','product_id','section_id', 'note']);
        $validated['invoice_id'] = $invoice->id;
        $validated['status'] = 'غير مدفوعة';
        $validated['value_status'] = '2' ;
        $validated['user_id'] = Auth::id();

        invoices_details::create($validated);


        if ($request->hasFile('pic'))
        {
            $image = $request->file('pic');
            $imagePath = $image->store('invoices', 'public');
            $validated['file_name'] = $imagePath;
        }
        $validated['invoice_number'] = $request->invoice_number;
        $validated['user_id'] = Auth::id();
        $validated['invoice_id'] = $invoice->id;

        invoices_attachments::create($validated);

        $user = User::first();  //the SuperAdmin/Owner

        Notification::send($user, new AddInvoice($invoice->id));
        $user->notify(new Invoice_Added($invoice));

        return redirect()->route('invoices.index')->with('success', 'تم إضافه فاتورة بنجاح');

    }

    /**
     * Display the specified resource.
     */
    public function show(Invoice $invoice)
    {
        return view('invoices.show',compact('invoice'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Invoice $invoice)
    {
        $sections = Section::all();

        return view('invoices.edit',compact('invoice','sections'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Invoice $invoice)
    {
        if($request->id_page == 2) {
            $invoice->restore();

            return redirect()->route('invoices.index')->with('success', "تم إلغاء أرشفة الفاتورة بنجاح");
        }else{
            $invoice->update($request->all());

            return redirect()->route('invoices.index')->with('success', 'تم تعديل الفاتورة بنجاح');

        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request,Invoice $invoice)
    {
        if($request->id_page == 2)
        {
            $invoice->Delete();

            return redirect()->route('archived.invoices')->with('success', "تم أرشفة الفاتورة بنجاح");
        }else{
            foreach ($invoice->invoices_attachments as $attachment)
            {
                if ($attachment->file_name)
                {
                    Storage::disk('public')->delete($attachment->file_name);
                }
            }
            $invoice->invoices_attachments()->delete();

            $invoice->forceDelete();

            session()->flash('delete_invoice');
            return redirect()->route('invoices.index');
        }
    }

    public function get_products($id)
    {
        $section = Section::findOrFail($id);

        $products = $section->products()->pluck("product_name","id");

        return json_encode($products);
    }

    public function invoice_status(Invoice $invoice)
    {
        return view('invoices.status_update',compact('invoice'));
    }

    public function invoice_status_update(Request $request, Invoice $invoice)
    {
        if ($request->status === 'مدفوعة') {

            $invoice->update([
                'value_status' => 1,
                'status' => $request->status,
                'payment_date' => $request->payment_date,
            ]);

            invoices_details::create([
                'invoice_id' => $request->invoice_id,
                'invoice_number' => $request->invoice_number,
                'product_id' => $request->product_id,
                'section_id' => $request->section_id,
                'status' => $request->status,
                'value_status' => 1,
                'note' => $request->note,
                'payment_date' => $request->payment_date,
                'user_id' => Auth::id(),
            ]);

            session()->flash('status_update');
            return redirect()->route('paid.invoices');
        }

        else {
            $invoice->update([
                'value_status' => 3,
                'status' => $request->status,
                'payment_date' => $request->payment_date,
            ]);

            invoices_details::create([
                'invoice_id' => $request->invoice_id,
                'invoice_number' => $request->invoice_number,
                'product_id' => $request->product_id,
                'section_id' => $request->section_id,
                'status' => $request->status,
                'value_status' => 3,
                'note' => $request->note,
                'payment_date' => $request->payment_date,
                'user_id' => Auth::id(),
            ]);

            session()->flash('status_update');
            return redirect()->route('partial.paid.invoices');
        }

        session()->flash('status_update');
        return redirect()->route('invoices.index');
    }

    public function get_paid_invoices()
    {
        $invoices = Invoice::where("value_status",1)->get();
        return view('invoices.paid_invoices',compact('invoices'));
    }

    public function get_unpaid_invoices()
    {
        $invoices = Invoice::where("value_status",2)->get();
        return view('invoices.unpaid_invoices',compact('invoices'));
    }

    public function get_partial_paid_invoices()
    {
        $invoices = Invoice::where("value_status",3)->get();
        return view('invoices.partial_paid_invoices',compact('invoices'));
    }

    public function get_archived_invoices()
    {
        $invoices = Invoice::onlyTrashed()->get();
        return view('invoices.archived_invoices',compact('invoices'));
    }

    public function print_invoice(Invoice $invoice)
    {
        return view('invoices.print_invoice', compact('invoice'));
    }

    public function export()
    {
        return Excel::download(new InvoicesExport, 'invoices.xlsx');
    }

    public function invoices_report()
    {
        return view('reports.invoices_report');
    }

    public function search_invoices(Request $request)
    {
        $radio = $request->radio;

        if($radio == 1)
        {
            if($request->type && $request->start_at == '' && $request->end_at == '' )
            {
                if($request->type == 'الكل')
                {
                    $type = $request->type;

                    $invoices = Invoice::all();

                    return view('reports.invoices_report', compact(['type','invoices']));
                }else{
                    $type = $request->type;

                    $invoices = Invoice::where('status', '=', $type)->get();

                    return view('reports.invoices_report', compact(['type','invoices']));
                }
            }else{
                if($request->type == 'الكل')
                {
                    $start_at = $request->start_at;
                    $end_at = $request->end_at;
                    $type = $request->type;

                    $invoices = Invoice::whereBetween('invoice_date',[$start_at,$end_at])->get();

                    return view('reports.invoices_report', compact(['type', 'start_at', 'end_at','invoices']));

                }else{
                    $start_at = $request->start_at;
                    $end_at = $request->end_at;
                    $type = $request->type;

                    $invoices = Invoice::whereBetween('invoice_date',[$start_at,$end_at])->where('status', '=', $type)->get();

                    return view('reports.invoices_report', compact(['type', 'start_at', 'end_at','invoices']));
                }
            }
        }

        if($radio == 2)
        {
            $invoices = Invoice::where('invoice_number', '=', $request->invoice_number)->get();

            return view('reports.invoices_report', compact('invoices'));
        }
    }

    public function MarkAsRead_all()
    {
        $userUnreadNotifications = auth()->user()->unreadNotifications;

        if($userUnreadNotifications)
        {
            $userUnreadNotifications->markAsRead();
            return back();
        }
    }
}
