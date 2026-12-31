<?php

namespace App\Models;

use App\Models\Backoffice\BizAkawoEntry;
use App\Models\Backoffice\BizExpense;
use App\Models\Backoffice\BizPurchase;
use App\Models\Backoffice\BizRentPayment;
use App\Models\Backoffice\BizSale;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'username', 'email', 'password', 'phone_number',
        'first_name', 'last_name', 'price_pref',
        // Privileged flags intentionally omitted — set via forceFill():
        // is_admin, is_active, is_partner, biz_can_log_sales, biz_can_log_expenses
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at'    => 'datetime',
            'password'             => 'hashed',
            'is_admin'             => 'boolean',
            'is_active'            => 'boolean',
            'is_partner'           => 'boolean',
            'biz_can_log_sales'    => 'boolean',
            'biz_can_log_expenses' => 'boolean',
        ];
    }

    // Shop relationships
    public function cartItems(): HasMany    { return $this->hasMany(Cart::class); }
    public function wishlistItems(): HasMany { return $this->hasMany(Wishlist::class); }
    public function orders(): HasMany       { return $this->hasMany(Order::class); }

    // Back Office relationships
    public function bizSales(): HasMany         { return $this->hasMany(BizSale::class, 'logged_by'); }
    public function bizExpenses(): HasMany      { return $this->hasMany(BizExpense::class, 'logged_by'); }
    public function bizPurchases(): HasMany     { return $this->hasMany(BizPurchase::class, 'logged_by'); }
    public function bizRentPayments(): HasMany  { return $this->hasMany(BizRentPayment::class, 'logged_by'); }
    public function bizAkawoEntries(): HasMany  { return $this->hasMany(BizAkawoEntry::class, 'logged_by'); }

    // Helpers
    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}") ?: $this->username;
    }

    public function hasBackofficeAccess(): bool
    {
        return $this->is_active && ($this->is_admin || $this->is_partner);
    }

    public function canLogSales(): bool
    {
        return $this->is_admin || ($this->is_partner && $this->biz_can_log_sales);
    }

    public function canLogExpenses(): bool
    {
        return $this->is_admin || ($this->is_partner && $this->biz_can_log_expenses);
    }
}
