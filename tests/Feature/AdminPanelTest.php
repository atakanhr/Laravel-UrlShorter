<?php

namespace Tests\Feature;

use App\Filament\Resources\Links\Pages\ManageLinks;
use App\Filament\Widgets\LinkStats;
use App\Models\Link;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private function signIn(): void
    {
        $this->actingAs(User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'secret-for-tests']));
    }

    public function test_guests_are_sent_to_the_login_page(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/links')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk();
    }

    public function test_there_is_no_public_sign_up(): void
    {
        $this->get('/admin/register')->assertNotFound();
    }

    public function test_dashboard_shows_totals(): void
    {
        $this->signIn();
        Link::create(['url' => 'https://example.com'])->recordClick();

        $this->get('/admin')->assertOk();
        Livewire::test(LinkStats::class)->assertOk()->assertSee('New links, last 7 days');
    }

    public function test_links_can_be_listed_and_searched(): void
    {
        $this->signIn();
        $a = Link::create(['url' => 'https://example.com/apples']);
        $b = Link::create(['url' => 'https://example.com/pears']);

        $this->get('/admin/links')->assertOk();
        Livewire::test(ManageLinks::class)
            ->assertCanSeeTableRecords([$a, $b])
            ->searchTable('apples')
            ->assertCanSeeTableRecords([$a])
            ->assertCanNotSeeTableRecords([$b]);
    }

    public function test_admin_can_create_a_link(): void
    {
        $this->signIn();

        Livewire::test(ManageLinks::class)->callAction('create', ['url' => 'https://example.com/new'])->assertHasNoFormErrors();

        $this->get('/'.Link::sole()->code)->assertRedirect('https://example.com/new');
    }

    public function test_admin_cannot_store_bad_or_duplicate_urls(): void
    {
        $this->signIn();
        Link::create(['url' => 'https://example.com']);

        foreach (['javascript:alert(1)', 'https://example.com'] as $url) {
            Livewire::test(ManageLinks::class)->callAction('create', ['url' => $url])->assertHasFormErrors(['url']);
        }

        $this->assertSame(1, Link::count());
    }

    public function test_admin_can_edit_and_delete_a_link(): void
    {
        $this->signIn();
        $link = Link::create(['url' => 'https://example.com/old']);

        Livewire::test(ManageLinks::class)
            ->callAction(TestAction::make(EditAction::class)->table($link), ['url' => 'https://example.com/changed'])
            ->assertHasNoFormErrors();

        $this->get('/'.$link->code)->assertRedirect('https://example.com/changed');
        $this->assertSame(Link::hash('https://example.com/changed'), $link->refresh()->url_hash);

        Livewire::test(ManageLinks::class)->callAction(TestAction::make(DeleteAction::class)->table($link));

        $this->get('/'.$link->code)->assertNotFound();
    }
}
