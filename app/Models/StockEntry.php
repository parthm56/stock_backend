<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockEntry extends Model
{
    protected $fillable = [
        'item_code', 'item_name', 'quantity',
        'location', 'store_branch_id', 'in_stock_date', 'status'
    ];

    public function storeBranch()
    {
        return $this->belongsTo(StoreBranch::class);
    }

}
