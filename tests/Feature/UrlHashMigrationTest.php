<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class UrlHashMigrationTest extends TestCase
{
    use DatabaseMigrations;

    public function test_existing_links_keep_working(): void
    {
        $this->artisan('migrate:rollback', ['--step' => 2]);

        DB::table('links')->insert([
            ['id' => 1, 'url' => 'https://example.com', 'code' => '1'],
            ['id' => 2, 'url' => 'https://example.com', 'code' => '2'],
            ['id' => 40, 'url' => 'https://example.org', 'code' => ''],
        ]);

        $this->artisan('migrate');

        $this->get('/1')->assertRedirect('https://example.com');
        $this->get('/2')->assertRedirect('https://example.com');
        $this->get('/14')->assertRedirect('https://example.org');

        $this->post('/links', ['url' => 'https://example.com'])->assertSessionHas('short_url', url('/1'));
        $this->assertSame(3, DB::table('links')->count());
    }
}
