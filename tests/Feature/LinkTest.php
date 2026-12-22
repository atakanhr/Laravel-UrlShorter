<?php

namespace Tests\Feature;

use App\Models\Link;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LinkTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_loads(): void
    {
        $this->get('/')->assertOk()->assertSee('URL Shortener');
    }

    public function test_url_is_shortened_and_redirects(): void
    {
        $this->post('/make', ['url' => 'https://example.com/a?b=c'])
            ->assertRedirect('/')
            ->assertSessionHas('short_url', url('/1'));

        $this->get('/1')->assertRedirect('https://example.com/a?b=c');
    }

    public function test_same_url_reuses_its_code(): void
    {
        $this->post('/make', ['url' => 'https://example.com']);
        $this->post('/make', ['url' => 'https://example.com'])->assertSessionHas('short_url', url('/1'));

        $this->assertSame(1, Link::count());
    }

    public function test_invalid_urls_are_rejected(): void
    {
        foreach (['', 'not a url', 'javascript:alert(1)', 'https://example.com/'.str_repeat('a', 255)] as $url) {
            $this->post('/make', ['url' => $url])->assertSessionHasErrors('url');
        }

        $this->assertSame(0, Link::count());
    }

    public function test_unknown_code_is_404(): void
    {
        // Used to redirect to /shorter, which matched /{code} again and looped forever.
        $this->get('/shorter')->assertNotFound();
    }

    public function test_old_input_cannot_inject_attributes(): void
    {
        $this->followingRedirects()
            ->from('/')
            ->post('/make', ['url' => 'x" onfocus="alert(1)'])
            ->assertDontSee('onfocus="alert(1)"', false);
    }
}
