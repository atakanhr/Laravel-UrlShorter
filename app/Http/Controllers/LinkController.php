<?php

namespace App\Http\Controllers;

use App\Models\Link;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LinkController extends Controller
{
    public function make(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'url' => 'required|string|url:http,https|max:2048',
        ]);

        $link = Link::firstOrCreate(['url_hash' => Link::hash($data['url'])], ['url' => $data['url']]);

        // Normally set on creation; missing if another request is creating this link right now.
        $link->assignCode();

        return to_route('home')->with('short_url', $link->shortUrl());
    }

    public function get(Request $request, string $code): RedirectResponse
    {
        $link = Link::where('code', $code)->firstOrFail();

        if ($request->isMethod('GET')) {
            $link->recordClick();
        }

        return redirect()->away($link->url);
    }
}
