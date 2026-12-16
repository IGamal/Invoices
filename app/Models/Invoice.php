<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    /** @use HasFactory<\Database\Factories\InvoiceFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = ['invoice_number' , 'invoice_date' , 'due_date' , 'product_id' , 'section_id' , 'amount_collection' ,
        'amount_commission' , 'discount' , 'value_vat' , 'rate_vat' , 'total' , 'status' , 'value_status' , 'note' , 'payment_date'];

    protected $dates = ['deleted_at'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    public function section()
    {
        return $this->belongsTo(Section::class);
    }
    public function invoices_details()
    {
        return $this->hasMany(invoices_details::class);
    }
    public function invoices_attachments()
    {
        return $this->hasMany(invoices_attachments::class);
    }
}
