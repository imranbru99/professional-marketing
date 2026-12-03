<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalMarketingCash extends Model
{
    protected $table = 'b0638_cash';

    protected $fillable = ['payer_name', 'issued_on', 'due_on', 'tax_amount', 'reference_code', 'receipt_sent'];

    protected $casts = ['issued_on' => 'date', 'due_on' => 'date', 'tax_amount' => 'decimal:2', 'receipt_sent' => 'boolean'];
}
