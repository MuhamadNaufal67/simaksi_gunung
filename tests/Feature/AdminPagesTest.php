<?php

namespace Tests\Feature;

use App\Models\Gunung;
use App\Models\Pendaftaran;
use App\Models\RutePendakian;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Admin list pages: one header pattern, stacked tables on phones,
 * and the page scripts left byte-identical.
 */
class AdminPagesTest extends TestCase
{
    use RefreshDatabase;

    /** sha1 of each inline <script> block, recorded from HEAD (c8f9510). */
    private const PAGE_SCRIPT_HASHES = [
        'admin/pendaftaran/index' => ['1740011fc59ff958f4a27424c3fb02fcbe9113e8'],
        'admin/pembayaran/index' => ['64fe95a8563766c91af9a98799c68043dbcdd21a'],
        'admin/peminjaman/index' => ['fabb51374137089f5968113c6ce87d4abd4c6a6b'],
    ];

    private User $admin;

    private User $pendaki;

    protected function setUp(): void
    {
        parent::setUp();
        Http::fake();

        $gunung = Gunung::create([
            'nama_gunung' => 'Gunung Uji',
            'lokasi' => 'Jawa Tengah',
            'ketinggian' => 3000,
            'deskripsi' => 'Gunung untuk pengujian tampilan.',
            'harga_simaksi' => 20000,
            'gambar' => 'GunungLawu.jpg',
        ]);
        $rute = RutePendakian::create([
            'gunung_id' => $gunung->id_gunung,
            'nama_rute' => 'Jalur Uji',
            'deskripsi' => 'Rute untuk pengujian.',
            'harga' => 25000,
        ]);
        $this->admin = User::create([
            'nama_lengkap' => 'Admin Uji',
            'email' => 'admin@example.test',
            'password' => bcrypt('rahasia123'),
            'role' => 'admin',
        ]);
        $this->pendaki = User::create([
            'nama_lengkap' => 'Pendaki Uji',
            'email' => 'pendaki@example.test',
            'password' => bcrypt('rahasia123'),
            'role' => 'user',
        ]);
        Pendaftaran::create([
            'user_id' => $this->pendaki->id,
            'rute_pendakian_id' => $rute->id_rute,
            'tanggal_pendakian' => now()->addWeek()->toDateString(),
            'tanggal_turun' => now()->addWeek()->addDays(2)->toDateString(),
            'jumlah_pendaki' => 2,
            'status' => 'menunggu',
            'status_pembayaran' => 'belum',
        ]);
    }

    private function page(string $url): string
    {
        return $this->actingAs($this->admin)->get($url)->assertOk()->getContent();
    }

    /** First <tbody> row of the first table-stack table. */
    private function firstBodyRow(string $html): string
    {
        $this->assertSame(1, preg_match('#<table class="[^"]*\btable-stack\b.*?<tbody>(.*?)</tbody>#s', $html, $m), 'no table-stack table');
        $this->assertSame(1, preg_match('#<tr[\s>].*?</tr>#s', $m[1], $row), 'no body row');

        return $row[0];
    }

    private function headerCount(string $html): int
    {
        preg_match('#<table class="[^"]*\btable-stack\b.*?</thead>#s', $html, $m);

        return preg_match_all('/<th[\s>]/', $m[0] ?? '');
    }

    public static function listPages(): array
    {
        return [
            'dashboard' => ['/admin/dashboard'],
            'gunung' => ['/admin/gunung'],
            'rute' => ['/admin/rute-pendakian'],
            'pendaftaran' => ['/admin/pendaftaran'],
            'users' => ['/admin/users'],
        ];
    }

    #[DataProvider('listPages')]
    public function test_admin_list_pages_share_header_and_stacked_tables(string $url): void
    {
        $html = $this->page($url);

        $this->assertSame(1, preg_match_all('/<h1[\s>]/', $html), 'exactly one h1');
        $this->assertMatchesRegularExpression('/class="[^"]*\bpage-heading-bar\b/', $html);
        $this->assertMatchesRegularExpression('/<table class="[^"]*\btable-stack\b/', $html);
        $this->assertSame(
            $this->headerCount($html),
            substr_count($this->firstBodyRow($html), 'data-label='),
            'every body cell is labelled'
        );
        $this->assertStringNotContainsString('container-fluid', $html);
        // the topbar's title is the only crumb: no duplicate breadcrumb block inside the page
        $this->assertSame(1, substr_count($html, 'class="crumb-title"'));
    }

    public static function hiddenPages(): array
    {
        return [
            'pembayaran' => ['/admin/pembayaran'],
            'peminjaman' => ['/admin/peminjaman'],
        ];
    }

    #[DataProvider('hiddenPages')]
    public function test_hidden_admin_pages_render_empty_state(string $url): void
    {
        $html = $this->page($url);

        $this->assertSame(1, preg_match_all('/<h1[\s>]/', $html));
        $this->assertMatchesRegularExpression('/class="[^"]*\bpage-heading-bar\b/', $html);
        $this->assertMatchesRegularExpression('/<table class="[^"]*\btable-stack\b/', $html);
        $this->assertMatchesRegularExpression('/colspan="'.$this->headerCount($html).'"/', $html);
        $this->assertStringNotContainsString('container-fluid', $html);
    }

    /**
     * The controller lists paid Pendaftaran rows (status_pembayaran = lunas); the pembayaran table is never written.
     * A user opening their own /pendaftaran marks their rows lunas, so this is the page's normal state.
     */
    private function payOnlyRegistration(): Pendaftaran
    {
        Pendaftaran::query()->update(['status_pembayaran' => 'lunas', 'total_biaya' => 70000, 'metode_pembayaran' => 'bank_transfer']);

        return Pendaftaran::firstOrFail();
    }

    public function test_pembayaran_page_lists_paid_registrations(): void
    {
        $pendaftaran = $this->payOnlyRegistration();

        $html = $this->page('/admin/pembayaran');

        foreach (['Pendaki Uji', 'Gunung Uji', 'Jalur Uji', 'Rp 70.000', 'bank_transfer', 'Lunas'] as $text) {
            $this->assertStringContainsString($text, $html);
        }
        $this->assertStringContainsString('href="'.route('admin.pendaftaran.show', $pendaftaran->id_pendaftaran).'"', $html);
        $this->assertSame(
            $this->headerCount($html),
            substr_count($this->firstBodyRow($html), 'data-label='),
            'every body cell is labelled'
        );
    }

    public static function thumbnailPages(): array
    {
        return [
            'rute' => ['/admin/rute-pendakian'],
            'pendaftaran' => ['/admin/pendaftaran'],
            'pembayaran' => ['/admin/pembayaran'],
        ];
    }

    #[DataProvider('thumbnailPages')]
    public function test_gunung_thumbnail_column_can_be_hidden(string $url): void
    {
        $this->payOnlyRegistration(); // so the pembayaran table has a row too

        $html = $this->page($url);

        // header and cell carry the same class, so hiding the column keeps the table aligned
        $this->assertMatchesRegularExpression('/<th class="[^"]*\btable-col-thumb\b[^"]*">Gambar Gunung<\/th>/', $html);
        $this->assertSame(1, preg_match_all('/<td [^>]*class="[^"]*\btable-col-thumb\b/', $this->firstBodyRow($html)));
    }

    public function test_users_edit_modals_live_outside_the_table(): void
    {
        $html = $this->page('/admin/users');

        preg_match('#<tbody>(.*?)</tbody>#s', $html, $m);
        $this->assertStringNotContainsString('class="modal', $m[1]);
        $this->assertSame(1, substr_count($html, 'id="editModal'.$this->pendaki->id.'"'));
    }

    public function test_users_edit_form_submits_as_put(): void
    {
        $html = $this->page('/admin/users');

        // the only update route is Route::put('/users/{user}'); a bare POST answers 405
        preg_match('#id="editModal'.$this->pendaki->id.'".*?</form>#s', $html, $m);
        $this->assertStringContainsString('name="_method" value="PUT"', $m[0] ?? '');
    }

    public function test_users_edit_really_saves(): void
    {
        $this->actingAs($this->admin)
            ->put('/admin/users/'.$this->pendaki->id, ['nama_lengkap' => 'Nama Baru', 'email' => 'baru@example.test', 'role' => 'user'])
            ->assertRedirect('/admin/users');

        $this->assertSame('Nama Baru', $this->pendaki->fresh()->nama_lengkap);
    }

    public function test_users_page_shows_validation_errors(): void
    {
        $errors = (new \Illuminate\Support\ViewErrorBag)->put('default', new \Illuminate\Support\MessageBag(['email' => 'Email sudah dipakai.']));
        $html = $this->actingAs($this->admin)->withSession(['errors' => $errors])->get('/admin/users')->getContent();

        $this->assertStringContainsString('Email sudah dipakai.', $html);
    }

    public function test_users_page_shows_error_once(): void
    {
        $html = $this->actingAs($this->admin)->withSession(['error' => 'Gagal uji'])->get('/admin/users')->getContent();

        $this->assertSame(1, substr_count($html, 'Gagal uji'));
    }

    public function test_status_select_is_labelled(): void
    {
        $this->assertStringContainsString('aria-label="Ubah status pendaftaran #', $this->page('/admin/pendaftaran'));
    }

    public function test_list_page_scripts_unchanged(): void
    {
        foreach (self::PAGE_SCRIPT_HASHES as $view => $expected) {
            preg_match_all('#<script>(.*?)</script>#s', file_get_contents(resource_path("views/{$view}.blade.php")), $m);
            $this->assertSame($expected, array_map('sha1', $m[1]), $view);
        }
    }
}
