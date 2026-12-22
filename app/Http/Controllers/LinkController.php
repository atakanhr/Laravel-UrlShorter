<?php

namespace App\Http\Controllers;

use App\Models\Link;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LinkController extends Controller
{
    public function make(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'url' => 'required|string|url:http,https|max:255',
        ]);

        $link = DB::transaction(function () use ($data) {
            $link = Link::firstOrCreate(['url' => $data['url']], ['code' => '']);

            if ($link->code === '') {
                // The code is the row id in base 36, so it is always unique.
                $link->update(['code' => base_convert((string) $link->id, 10, 36)]);
            }

            return $link;
        });

        return to_route('home')->with('short_url', route('link', $link->code));
    }

    public function get(string $code): RedirectResponse
    {
        return redirect()->away(Link::where('code', $code)->firstOrFail()->url);
    }
}
