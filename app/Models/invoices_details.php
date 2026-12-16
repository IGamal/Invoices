<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class invoices_details extends Model
{
    /** @use HasFactory<\Database\Factories\InvoicesDetailsFactory> */
    use HasFactory;

    protected $fillable = ['invoice_id', 'invoice_number', 'product_id', 'section_id', 'status', 'value_status', 'note', 'user_id', 'payment_date'];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
