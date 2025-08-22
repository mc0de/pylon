<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;

    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;

    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'created_by',
        'name',
        'email',
        'password',
        'is_api_client',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_admin'          => 'boolean',
            'is_api_client'     => 'boolean',
        ];
    }

    public function label(): Attribute
    {
        return Attribute::make(get: function () {
            if (empty(str($this->name)->trim()->toString())) {
                return $this->email;
            }

            return str(sprintf('%s (%s)', $this->name, $this->email))->trim();
        });
    }

    public function isAdmin(): bool
    {
        return $this->is_admin === true;
    }

    /**
     * @param  Builder<User>  $query
     */
    public function scopeApiClient(Builder $query): void
    {
        $query->where('is_api_client', true);
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(self::class, 'created_by');
    }

    public function clients(): HasMany
    {
        return $this->hasMany(self::class, 'created_by');
    }
}
