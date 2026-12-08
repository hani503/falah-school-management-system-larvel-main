<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TeamMemberSeeder extends Seeder
{
    /**
     * Seed default superadmin team members idempotently.
     */
    public function run(): void
    {
        $password = Hash::make('Admin1234');

        $members = [
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@example.com',
                'team_role' => 'root',
                'assigned_schools' => [],
            ],
            [
                'name' => 'Neha Kapoor',
                'email' => 'neha.kapoor@example.com',
                'team_role' => 'root',
                'assigned_schools' => [],
            ],
            [
                'name' => 'Vikash Kumar',
                'email' => 'vikash@example.com',
                'team_role' => 'root',
                'assigned_schools' => [],
            ],
            [
                'name' => 'Priya Nair',
                'email' => 'priya.nair@sunriseschools.in',
                'team_role' => 'group',
                'assigned_schools' => [
                    'Sunrise Public School',
                    'Green Valley Academy',
                    'Bright Future School',
                ],
            ],
            [
                'name' => 'Mohammed Faisal',
                'email' => 'faisal@greenvalley.edu',
                'team_role' => 'group',
                'assigned_schools' => [
                    'Green Valley Academy',
                    'DPS Ismailabad',
                    'Montessori School & Jr. College',
                    'Sri Vani High School',
                    'Little Angels',
                ],
            ],
            [
                'name' => 'Anita Desai',
                'email' => 'anita.desai@brightfuture.org',
                'team_role' => 'group',
                'assigned_schools' => [
                    'Bright Future School',
                    'Kore School',
                ],
            ],
            [
                'name' => 'Rohan Mehta',
                'email' => 'rohan@kidzonefranchise.com',
                'team_role' => 'group',
                'assigned_schools' => [
                    'Hage International',
                    'Koilel Forces Academy',
                    'SR Public School',
                    'SSVP 3.0',
                ],
            ],
        ];

        foreach ($members as $member) {
            User::query()->updateOrCreate(
                ['email' => $member['email']],
                [
                    'name' => $member['name'],
                    'password' => $password,
                    'email_verified_at' => now(),
                    'team_role' => $member['team_role'],
                    'assigned_schools' => $member['assigned_schools'],
                ]
            );
        }
    }
}
