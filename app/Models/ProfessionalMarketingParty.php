<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalMarketingParty extends Model
{
    protected $table = 'b0638_party';

    protected $fillable = ['account_name', 'contact_name', 'reference_code', 'window_start', 'window_end', 'source_name'];

    protected $casts = ['window_start' => 'datetime', 'window_end' => 'datetime'];
}
