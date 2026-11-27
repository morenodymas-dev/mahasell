<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CodLocation extends Model
{
    protected $guarded = ['id'];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function proposer()
    {
        return $this->belongsTo(User::class, 'proposed_by');
    }
}