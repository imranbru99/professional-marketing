<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalMarketingSupply extends Model
{
    protected $table = 'b0638_supply';

    protected $fillable = ['item_name', 'sku_code', 'last_cost', 'contact_name', 'quality_ok', 'tax_number'];

    protected $casts = ['last_cost' => 'decimal:2', 'quality_ok' => 'boolean'];
}
