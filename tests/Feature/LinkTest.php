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
        $this->post('/links', ['url' => 'https://example.com/a?b=c'])
            ->assertRedirect('/')
            ->assertSessionHas('short_url', fn (string $short) => $short === url('/'.Link::sole()->code));

        $link = Link::sole();
        $this->assertSame(base_convert((string) $link->id, 10, 36), $link->code);
        $this->get('/'.$link->code)->assertRedirect('https://example.com/a?b=c');
    }

    public function test_same_url_reuses_its_code(): void
    {
        $this->post('/links', ['url' => 'https://example.com']);
        $this->post('/links', ['url' => 'https://example.com'])->assertSessionHas('short_url', url('/'.Link::sole()->code));
    }

    public function test_invalid_urls_are_rejected(): void
    {
        foreach (['', 'not a url', 'javascript:alert(1)', 'https://example.com/'.str_repeat('a', 2048)] as $url) {
            $this->post('/links', ['url' => $url])->assertSessionHasErrors('url');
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
            ->post('/links', ['url' => 'x" onfocus="alert(1)'])
            ->assertDontSee('onfocus="alert(1)"', false);
    }

    public function test_urls_differing_only_in_case_are_separate_links(): void
    {
        $this->post('/links', ['url' => 'https://example.com/Abc']);
        $this->post('/links', ['url' => 'https://example.com/abc']);

        $this->assertSame(
            ['https://example.com/Abc', 'https://example.com/abc'],
            Link::orderBy('id')->pluck('url')->all(),
        );
    }

    public function test_long_urls_are_accepted(): void
    {
        $url = 'https://example.com/?q='.str_repeat('a', 2000);

        $this->post('/links', ['url' => $url])->assertSessionHasNoErrors();

        $this->get('/'.Link::sole()->code)->assertRedirect($url);
    }

    public function test_shortening_is_rate_limited(): void
    {
        for ($i = 0; $i < 30; $i++) {
            $this->post('/links', ['url' => 'https://example.com'])->assertRedirect();
        }

        $this->post('/links', ['url' => 'https://example.com'])->assertTooManyRequests();
    }

    public function test_clicks_are_counted(): void
    {
        $link = Link::create(['url' => 'https://example.com']);

        $this->get('/'.$link->code);
        $this->get('/'.$link->code);
        $this->head('/'.$link->code);

        $this->assertSame(2, $link->refresh()->clicks);
        $this->assertNotNull($link->last_clicked_at);
    }
}
