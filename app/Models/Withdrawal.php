<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Withdrawal extends Model
{
    protected $fillable = ['campaign_id', 'amount', 'description', 'proof_url', 'status'];

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }
}