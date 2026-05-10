<?php

namespace App\Models;

use App\Observers\UserObserver;
use Illuminate\Contracts\Translation\HasLocalePreference;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Lunar\Base\LunarUser as LunarUserContract;
use Lunar\Base\Traits\LunarUser;

#[ObservedBy(UserObserver::class)]
class User extends Authenticatable implements HasLocalePreference, LunarUserContract
{
    use HasApiTokens, HasFactory, LunarUser, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'locale',
        'password',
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
    ];

    /**
     * Return the user's preferred locale for notifications and mailables.
     *
     * Laravel's Notification dispatcher will automatically honour this when
     * the user is the notifiable, so queued mail is rendered in the correct
     * language regardless of the request-time session.
     */
    public function preferredLocale(): ?string
    {
        return $this->locale;
    }

    /**
     * Get the customers associated with the user.
     * Overrides the LunarUser trait to use the custom Customer model.
     */
    public function customers(): BelongsToMany
    {
        $prefix = config('lunar.database.table_prefix');

        return $this->belongsToMany(Customer::class, "{$prefix}customer_user");
    }

    /**
     * Get the currently active customer model from the session.
     * Fallback to the first available customer if session is empty.
     *
     * @return \Lunar\Models\Customer|null
     */
    public function currentCustomer()
    {
        $activeId = session('active_customer_id');

        if ($activeId) {
            return $this->customers()->where('lunar_customers.id', $activeId)->first();
        }

        return $this->customers()->first();
    }

    /**
     * Get the latest customer associated with the user.
     * Overrides the LunarUser trait to return the custom Customer model instance.
     */
    public function latestCustomer(): ?Customer
    {
        return $this->customers()->orderBy('created_at', 'desc')->orderBy('id', 'desc')->first();
    }

    /**
     * Bootstrap any application services.
     * Cleans up related records before deleting the user.
     *
     * @return void
     */
    protected static function booted(): void
    {
        static::deleting(function ($user) {
            if (method_exists($user, 'customers')) {
                $user->customers()->detach();
            }        
        });
    }
}
