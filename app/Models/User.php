<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'superadmin';
    }

    public function isTrader(): bool
    {
        return $this->role === 'trader';
    }

    public function isCapitalProvider(): bool
    {
        return $this->role === 'capital_provider';
    }

    public function challenges()
    {
        return $this->hasMany(\App\Models\Challenge::class);
    }

    public function tradingAccounts()
    {
        return $this->hasMany(\App\Models\TradingAccount::class);
    }

    public function metric()
    {
        return $this->hasOne(\App\Models\TraderMetric::class);
    }

    public function capitalShortlist()
    {
        return $this->hasMany(\App\Models\CapitalShortlist::class, 'capital_provider_id');
    }

    public function providedAccounts()
    {
        return $this->hasMany(\App\Models\TradingAccount::class, 'capital_provider_id');
    }

    public function capitalAllocations()
    {
        return $this->hasMany(\App\Models\CapitalAllocation::class, 'capital_provider_id');
    }

    public function capitalTermsAcceptances()
    {
        return $this->hasMany(\App\Models\CapitalProviderTermsAcceptance::class, 'capital_provider_id');
    }

    public function capitalProviderTerms()
    {
        return $this->hasMany(\App\Models\CapitalProviderTerm::class, 'updated_by');
    }

    public function allocationTemplates()
    {
        return $this->hasMany(\App\Models\CapitalAllocationTemplate::class, 'capital_provider_id');
    }

    public function capitalDailyReports()
    {
        return $this->hasMany(\App\Models\CapitalProviderDailyReport::class, 'capital_provider_id');
    }

    public function certificates()
    {
        return $this->hasMany(\App\Models\Certificate::class);
    }


}
