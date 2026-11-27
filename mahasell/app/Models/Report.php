<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $guarded = ['id'];

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function reportedUser()
    {
        return $this->belongsTo(User::class, 'reported_user_id');
    }
}