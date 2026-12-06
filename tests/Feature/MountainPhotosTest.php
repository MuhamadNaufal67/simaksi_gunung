<?php

namespace Tests\Feature;

use App\Models\Gunung;
use App\Models\RutePendakian;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * Each mountain and route shows its own photo, and every curated photo is credited
 * (the Wikimedia Commons licences require author + licence + source).
 */
class MountainPhotosTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Gunung $semeru;

    private Gunung $merbabu;

    private Gunung $bromo;

    private Gunung $merapi;

    protected function setUp(): void
    {
        parent::setUp();
        Http::fake();
        config(['services.peminjaman_api.url' => '']);

        $this->user = User::create(['nama_lengkap' => 'Pendaki Foto', 'email' => 'foto@example.test', 'password' => bcrypt('rahasia123'), 'role' => 'user']);
        $this->semeru = $this->gunung('Gunung Semeru', 'Gunung_semeru.jpg');
        $this->merbabu = $this->gunung('Gunung Merbabu', 'GunungMerbabu.jpg');
        $this->bromo = $this->gunung('Gunung Bromo', 'GunungBromo.jpg');
        $this->merapi = $this->gunung('Gunung Merapi', 'GunungMerapi.jpg');

        $this->rute($this->semeru, 'Ranu Pani');
        $this->rute($this->merbabu, 'Selo');
        $this->rute($this->merapi, 'Selo');
        $this->rute($this->bromo, 'Tosari');
    }

    private function gunung(string $nama, string $gambar): Gunung
    {
        return Gunung::create([
            'nama_gunung' => $nama, 'lokasi' => 'Jawa', 'ketinggian' => 3000,
            'deskripsi' => 'Uji foto.', 'harga_simaksi' => 20000, 'gambar' => $gambar,
        ]);
    }

    private function rute(Gunung $gunung, string $nama): RutePendakian
    {
        return RutePendakian::create(['gunung_id' => $gunung->id_gunung, 'nama_rute' => $nama, 'deskripsi' => 'Uji.', 'harga' => 100000]);
    }

    private function credits(): array
    {
        return json_decode(file_get_contents(resource_path('data/photo-credits.json')), true);
    }

    public function test_a_route_with_its_own_photo_uses_it(): void
    {
        $rute = RutePendakian::where('nama_rute', 'Ranu Pani')->firstOrFail();

        $this->assertStringEndsWith('images/rute/semeru-ranu-pani.jpg', $rute->gambar_url);
    }

    public function test_routes_with_the_same_name_on_different_mountains_get_different_photos(): void
    {
        $selo = RutePendakian::where('nama_rute', 'Selo')->get()->keyBy('gunung_id');

        $this->assertStringEndsWith('images/rute/merbabu-selo.jpg', $selo[$this->merbabu->id_gunung]->gambar_url);
        $this->assertSame($this->merapi->gambar_url, $selo[$this->merapi->id_gunung]->gambar_url);
    }

    public function test_a_route_without_its_own_photo_uses_its_mountains_photo(): void
    {
        $tosari = RutePendakian::where('nama_rute', 'Tosari')->firstOrFail();

        $this->assertStringEndsWith('images/gunung/hd/bromo.jpg', $tosari->gambar_url);
    }

    public function test_route_list_shows_each_routes_photo_not_a_placeholder(): void
    {
        $html = $this->actingAs($this->user)->get('/rute_pendakian')->assertOk()->getContent();

        $this->assertStringContainsString('images/rute/semeru-ranu-pani.jpg', $html);
        $this->assertStringContainsString('images/gunung/hd/bromo.jpg', $html);
        $this->assertStringNotContainsString('images/rute/default.jpg', $html);
    }

    public function test_routes_of_one_mountain_show_their_photos(): void
    {
        $html = $this->actingAs($this->user)->get('/rute-by-gunung/'.$this->merbabu->id_gunung)->assertOk()->getContent();

        $this->assertStringContainsString('images/rute/merbabu-selo.jpg', $html);
        $this->assertStringNotContainsString('images/rute/default.jpg', $html);
    }

    public function test_mountain_list_and_detail_use_the_curated_photo(): void
    {
        $this->actingAs($this->user)->get('/gunung')->assertOk()->assertSee('images/gunung/hd/semeru.jpg', false);
        $this->actingAs($this->user)->get('/gunung/'.$this->semeru->id_gunung)->assertOk()->assertSee('images/gunung/hd/semeru.jpg', false);
    }

    public function test_every_curated_photo_has_a_credit_and_every_credit_has_a_photo(): void
    {
        $credited = array_column($this->credits(), 'file');
        $onDisk = array_map(
            fn ($f) => 'images/'.str_replace('\\', '/', substr($f, strlen(public_path('images')) + 1)),
            array_merge(glob(public_path('images/gunung/hd/*.jpg')), glob(public_path('images/rute/*-*.jpg')))
        );

        sort($credited);
        sort($onDisk);
        $this->assertSame($onDisk, $credited);
        foreach ($this->credits() as $c) {
            $this->assertNotEmpty($c['author'], $c['file']);
            $this->assertStringStartsWith('https://commons.wikimedia.org/wiki/File:', $c['source']);
            $this->assertMatchesRegularExpression('/^(CC BY|CC0|Public domain)/', $c['license']);
        }
    }

    public function test_about_page_credits_the_photographers(): void
    {
        $html = $this->get('/tentang')->assertOk()->getContent();

        foreach ($this->credits() as $c) {
            $this->assertStringContainsString(e($c['author']), $html);
            $this->assertStringContainsString(e($c['source']), $html);
        }
    }

    public function test_searching_the_mountain_list_by_name_works(): void
    {
        $this->actingAs($this->user)->get('/gunung?search=Semeru')
            ->assertOk()
            ->assertSee('Gunung Semeru')
            ->assertDontSee('Gunung Merbabu');
    }
}
