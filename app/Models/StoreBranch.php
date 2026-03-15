<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreBranch extends Model
{
    protected $fillable = ['name'];

    public function stockEntries()
    {
        return $this->hasMany(StockEntry::class);
    }

}
