<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class invoices_attachments extends Model
{
    /** @use HasFactory<\Database\Factories\InvoicesAttachmentsFactory> */
    use HasFactory;

    protected $fillable = ['invoice_id', 'invoice_number', 'file_name', 'user_id'];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
