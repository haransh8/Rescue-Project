<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use MongoDB\Laravel\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use MongoDB\Laravel\Relations\BelongsTo;

#[Fillable(['name', 'email', 'password', 'agency_id', 'phone', 'roles'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;


    /**
     * Check if user has a role.
     */
    public function hasRole($role): bool
    {
        $roles = $this->roles ?? [];
        if (is_array($role)) {
            foreach ($role as $r) {
                if (in_array($r, $roles)) {
                    return true;
                }
            }
            return false;
        }
        return in_array($role, $roles);
    }

    /**
     * Assign a role to the user.
     */
    public function assignRole(string $role)
    {
        $roles = $this->roles ?? [];
        if (!in_array($role, $roles)) {
            $roles[] = $role;
            $this->roles = $roles;
            $this->save();
        }
        return $this;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'roles' => 'array',
        ];
    }

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }

    public function sentMessages(): \MongoDB\Laravel\Relations\HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }
}
