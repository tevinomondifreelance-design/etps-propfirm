<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CapitalProviderTerm extends Model
{
    use HasFactory;

    protected $fillable = [
        'version',
        'body',
        'updated_by',
    ];

    protected $casts = [
        'body' => 'string',
    ];

    public function updatedByUser()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
