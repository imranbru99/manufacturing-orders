<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MakeOrder extends Model
{
    protected $table = 'make_orders';

    protected $fillable = ['item', 'qty', 'due_on', 'released'];

    protected $casts = ['due_on' => 'date', 'released' => 'boolean'];
}
