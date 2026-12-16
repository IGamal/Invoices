<?php

use App\Http\Controllers\InvoiceController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'active'])->group( function ()
{
    Route::get('invoices/export', [InvoiceController::class, 'export'])->name('export.invoice');

    Route::resource('invoices',InvoiceController::class)->withTrashed(['update','destroy']);

    Route::get('/section/{section}',[InvoiceController::class,'get_products']);

    Route::get('status/{invoice}',[InvoiceController::class,'invoice_status'])->name('status.show');
    Route::post('status/{invoice}',[InvoiceController::class,'invoice_status_update'])->name('status.update');

    Route::get('paid_invoices',[InvoiceController::class,'get_paid_invoices'])->name('paid.invoices');
    Route::get('unpaid_invoices',[InvoiceController::class,'get_unpaid_invoices'])->name('unpaid.invoices');
    Route::get('partial_paid_invoices',[InvoiceController::class,'get_partial_paid_invoices'])->name('partial.paid.invoices');
    Route::get('archived_invoices',[InvoiceController::class,'get_archived_invoices'])->name('archived.invoices');

    Route::get('print/{invoice}',[InvoiceController::class,'print_invoice'])->name('print.invoice');

    Route::get('invoices_report',[InvoiceController::class,'invoices_report'])->name('invoices.report');
    Route::post('search_invoices',[InvoiceController::class,'search_invoices'])->name('search.invoices');

    Route::get('/notification',[InvoiceController::class,'MarkAsRead_all'])->name('markAsRead');
});
