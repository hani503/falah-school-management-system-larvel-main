<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Schema;

#[Fillable(['name', 'email', 'password', 'team_role', 'assigned_schools', 'phone_number', 'timezone', 'bio'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Supported superadmin team roles.
     *
     * @var list<string>
     */
    public const TEAM_ROLES = ['root', 'group'];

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
            'assigned_schools' => 'array',
            'timezone' => 'string',
        ];
    }

    /**
     * Scope query to superadmin team members.
     */
    public function scopeSuperAdminTeam(Builder $query): Builder
    {
        return $query->whereIn('team_role', self::TEAM_ROLES);
    }

    public function isRootSuperAdmin(): bool
    {
        return $this->team_role === 'root';
    }

    public function isGroupAdmin(): bool
    {
        return $this->team_role === 'group';
    }

    /**
     * Schools available for assignment to Group Admins.
     *
     * @return list<string>
     */
    public static function availableTeamSchools(): array
    {
        if (Schema::hasTable('schools')) {
            $schoolNames = School::query()->orderBy('name')->pluck('name')->all();
            if ($schoolNames !== []) {
                return $schoolNames;
            }
        }

        return [
            'Sunrise Public School',
            'Green Valley Academy',
            'Bright Future School',
            'DPS Ismailabad',
            'Montessori School & Jr. College',
            'SSVP 3.0',
            'Sri Vani High School',
            'Little Angels',
            'Kore School',
            'Hage International',
            'Koilel Forces Academy',
            'SR Public School',
        ];
    }
}
