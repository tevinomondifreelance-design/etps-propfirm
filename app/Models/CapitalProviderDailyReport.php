<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CapitalProviderDailyReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'capital_provider_id',
        'report_date',
        'summary',
    ];

    protected $casts = [
        'report_date' => 'date',
        'summary' => 'array',
    ];

    public function capitalProvider()
    {
        return $this->belongsTo(User::class, 'capital_provider_id');
    }
}
