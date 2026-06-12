<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Income extends Model
{
    // Tell Laravel which fields are allowed to be inserted.
    // What is $fillable? Without it: Stock::create(...) 
    // will be blocked by Laravel and with $fillable Stock::create(...)
    // is allowed to insert into these fields.
    protected $fillable = [
        'income_id',
        'number',
        'date',
        'last_change_date',
        'supplier_article',
        'tech_size',
        'barcode',
        'quantity',
        'total_price',
        'date_close',
        'warehouse_name',
        'nm_id',
    ];
}
