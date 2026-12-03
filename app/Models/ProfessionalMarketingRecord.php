<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalMarketingRecord extends Model
{
    protected $table = 'b0638_record';

    protected $fillable = ['matter_code', 'opened_on', 'hours_logged', 'fee_amount', 'external_ref', 'sequence_no'];

    protected $casts = ['opened_on' => 'date', 'hours_logged' => 'decimal:2', 'fee_amount' => 'decimal:2'];
}
