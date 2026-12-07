<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    protected $fillable = ['campaign_id', 'user_id', 'donor_name', 'amount', 'message', 'payment_status'];

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }
}