<?php

namespace Database\Seeders;

use App\Models\Gunung;
use App\Models\RutePendakian;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

/**
 * Seeds the public demo: the mountain/route catalog plus one demo user and
 * one demo admin whose credentials come from the environment only.
 *
 * Safe to run on every deploy: catalog seeders run only on empty tables and
 * accounts are upserted by email. It never calls AdminSeeder, UserSeeder or
 * PembayaranSeeder (hardcoded passwords / payment data) and creates no
 * pendaftaran or uploaded photos.
 *
 *   php artisan db:seed --class=DemoSeeder --database=pgsql_direct --force
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            ['env' => 'DEMO_USER', 'nama_lengkap' => 'Pendaki Demo', 'role' => 'user'],
            ['env' => 'DEMO_ADMIN', 'nama_lengkap' => 'Admin Demo', 'role' => 'admin'],
        ];

        // Validate everything before writing anything.
        foreach ($accounts as &$account) {
            $account['email'] = (string) env($account['env'].'_EMAIL', '');
            $account['password'] = (string) env($account['env'].'_PASSWORD', '');

            if ($account['email'] === '' || $account['password'] === '') {
                throw new RuntimeException("{$account['env']}_EMAIL and {$account['env']}_PASSWORD must be set to seed the demo.");
            }
        }
        unset($account);

        // The existing catalog seeders insert unconditionally, so only run
        // them on empty tables. RutePendakianSeeder expects gunung ids 1..13,
        // which holds when both run on a fresh database.
        if (Gunung::count() === 0) {
            $this->call(GunungSeeder::class);
        }

        if (RutePendakian::count() === 0) {
            $this->call(RutePendakianSeeder::class);
        }

        // Intentionally empty upstream: kebutuhan_alat rows need a pendaftaran.
        $this->call(KebutuhanAlatSeeder::class);

        foreach ($accounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'nama_lengkap' => $account['nama_lengkap'],
                    'password' => Hash::make($account['password']),
                    'role' => $account['role'],
                ]
            );
        }
    }
}
