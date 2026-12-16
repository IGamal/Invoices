<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Section;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function customers_report()
    {
        $sections = Section::all();

        return view('reports.customers_report',compact('sections'));
    }

    public function search_customers(Request $request)
    {
        $sections = Section::all();

        if($request->section && $request->product && $request->start_at == '' && $request->end_at == '' )
        {
            $invoices = Invoice::where('section_id', '=', $request->section)
                                ->where('product_id', '=', $request->product)->get();

            return view('reports.customers_report', compact(['sections','invoices']));
        }else{
            $invoices = Invoice::whereBetween('invoice_date',[$request->start_at,$request->end_at])
                                ->where('section_id', '=', $request->section)
                                ->where('product_id', '=', $request->product)->get();

            return view('reports.customers_report', compact(['sections','invoices']));
        }

    }
}
