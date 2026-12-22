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

        // Looked up by hash: URLs are case sensitive, MySQL string comparison is not.
        $link = Link::firstOrCreate(['url_hash' => hash('sha256', $data['url'])], ['url' => $data['url']]);

        if ($link->code === null) {
            // The code is the row id in base 36, so it is always unique.
            $link->update(['code' => base_convert((string) $link->id, 10, 36)]);
        }

        return to_route('home')->with('short_url', route('link', $link->code));
    }

    public function get(string $code): RedirectResponse
    {
        return redirect()->away(Link::where('code', $code)->firstOrFail()->url);
    }
}
