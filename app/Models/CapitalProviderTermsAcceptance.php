<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CapitalProviderTermsAcceptance extends Model
{
    use HasFactory;

    protected $fillable = [
        'capital_provider_id',
        'version',
        'accepted_at',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'accepted_at' => 'datetime',
    ];

    public function capitalProvider()
    {
        return $this->belongsTo(User::class, 'capital_provider_id');
    }
}
