<?php

namespace App\Http\Controllers;

use App\Models\Link;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LinkController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'url' => ['required', 'string', 'url:http,https', 'max:2048'],
        ]);

        return to_route('home')->with('short_url', Link::shorten($data['url'])->shortUrl());
    }

    public function show(Request $request, Link $link): RedirectResponse
    {
        // Link previews and uptime checks send HEAD; those are not clicks.
        if ($request->isMethod('GET')) {
            $link->recordClick();
        }

        return redirect()->away($link->url);
    }
}
