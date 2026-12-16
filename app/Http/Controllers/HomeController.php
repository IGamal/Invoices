<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\In;
use IcehouseVentures\LaravelChartjs\Facades\Chartjs;

class HomeController extends Controller
{
    public function home()
    {
        $invoices = Invoice::all();
        $unpaid_invoices = Invoice::where('value_status', '=', '2');
        $paid_invoices = Invoice::where('value_status', '=', '1');
        $partial_paid_invoices = Invoice::where('value_status', '=', '3');


        $count_all = $invoices->count();

        if($unpaid_invoices->count() == 0){
            $nspainvoices2=0;
        }
        else{
            $nspainvoices2 =  $unpaid_invoices->count()/ $count_all*100;
        }

        if($paid_invoices->count() == 0){
            $nspainvoices1=0;
        }
        else{
            $nspainvoices1 = $paid_invoices->count()/ $count_all*100;
        }

        if($partial_paid_invoices->count()){
            $nspainvoices3=0;
        }
        else{
            $nspainvoices3 = $partial_paid_invoices->count()/ $count_all*100;
        }


        $bar_chart = app()->chartjs
            ->name('barChartTest')
            ->type('bar')
            ->size(['width' => 300, 'height' => 200])
            ->labels(['الفواتير الغير المدفوعة', 'الفواتير المدفوعة','الفواتير المدفوعة جزئيا'])
            ->datasets([
                [
                    "label" => "الفواتير الغير المدفوعة",
                    'backgroundColor' => ['#ec5858'],
                    'data' => [$nspainvoices2]
                ],
                [
                    "label" => "الفواتير المدفوعة",
                    'backgroundColor' => ['#81b214'],
                    'data' => [$nspainvoices1]
                ],
                [
                    "label" => "الفواتير المدفوعة جزئيا",
                    'backgroundColor' => ['#ff9642'],
                    'data' => [$nspainvoices3]
                ],


            ])
            ->options([]);

        $pie_chart = app()->chartjs
            ->name('pieChartTest')
            ->type('pie')
            ->size(['width' => 340, 'height' => 200])
            ->labels(['الفواتير الغير المدفوعة', 'الفواتير المدفوعة','الفواتير المدفوعة جزئيا'])
            ->datasets([
                [
                    'backgroundColor' => ['#ec5858', '#81b214','#ff9642'],
                    'data' => [$nspainvoices2, $nspainvoices1,$nspainvoices3]
                ]
            ])
            ->options([]);

        return view('dashboard',
            compact('invoices','unpaid_invoices','paid_invoices',
                'partial_paid_invoices', 'pie_chart', 'bar_chart'));
    }

}
