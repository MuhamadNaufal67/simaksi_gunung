<?php

namespace Tests\Feature;

use App\Http\Middleware\IsAdmin;
use App\Models\Gunung;
use App\Models\Pendaftaran;
use App\Models\RutePendakian;
use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

class DemoSeederTest extends TestCase
{
    use RefreshDatabase;

    private const ENV = [
        'DEMO_USER_EMAIL' => 'pendaki.demo@example.test',
        'DEMO_USER_PASSWORD' => 'sandi-tes-pengguna',
        'DEMO_ADMIN_EMAIL' => 'admin.demo@example.test',
        'DEMO_ADMIN_PASSWORD' => 'sandi-tes-admin',
    ];

    private function seedWith(array $env): void
    {
        $run = fn () => $this->seed(DemoSeeder::class);

        foreach (array_reverse($env, true) as $name => $value) {
            $next = $run;
            $run = fn () => $this->withEnv($name, $value, $next);
        }

        $run();
    }

    private function tableCounts(): array
    {
        return collect(['users', 'gunung', 'rute_pendakian', 'kebutuhan_alat', 'pendaftaran', 'anggota_pendakian', 'pembayaran'])
            ->mapWithKeys(fn ($table) => [$table => DB::table($table)->count()])
            ->all();
    }

    public function test_seeds_catalog_and_accounts(): void
    {
        $this->seedWith(self::ENV);

        $this->assertGreaterThan(0, Gunung::count());
        $this->assertGreaterThan(0, RutePendakian::count());

        $user = User::where('email', self::ENV['DEMO_USER_EMAIL'])->firstOrFail();
        $this->assertSame('user', $user->role);
        $this->assertTrue(Hash::check(self::ENV['DEMO_USER_PASSWORD'], $user->password));

        $admin = User::where('email', self::ENV['DEMO_ADMIN_EMAIL'])->firstOrFail();
        $this->assertTrue(Hash::check(self::ENV['DEMO_ADMIN_PASSWORD'], $admin->password));

        Auth::login($admin);
        $response = (new IsAdmin)->handle(Request::create('/admin/dashboard'), fn () => response('lolos'));
        $this->assertSame('lolos', $response->getContent());
    }

    public function test_is_idempotent(): void
    {
        $this->seedWith(self::ENV);
        $first = $this->tableCounts();

        $this->seedWith(self::ENV);

        $this->assertSame($first, $this->tableCounts());
    }

    public function test_fails_without_passwords(): void
    {
        $env = array_merge(self::ENV, ['DEMO_USER_PASSWORD' => '', 'DEMO_ADMIN_PASSWORD' => '']);

        try {
            $this->seedWith($env);
            $this->fail('DemoSeeder should refuse to run without demo passwords');
        } catch (RuntimeException $e) {
            $this->assertStringContainsString('DEMO_', $e->getMessage());
        }

        $this->assertSame(0, User::count());
    }

    public function test_creates_no_pendaftaran_or_photos(): void
    {
        $this->seedWith(self::ENV);

        $this->assertSame(0, Pendaftaran::count());
        $this->assertSame(0, DB::table('anggota_pendakian')->count());
        $this->assertSame(0, DB::table('pembayaran')->count());
        $this->assertSame(0, DB::table('kebutuhan_alat')->count());
    }
}
