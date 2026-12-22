<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Link extends Model
{
    protected $fillable = ['url', 'url_hash', 'code'];

    protected $attributes = ['clicks' => 0];

    protected function casts(): array
    {
        return ['last_clicked_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        static::saving(function (Link $link) {
            if ($link->isDirty('url')) {
                $link->url_hash = self::hash($link->url);
            }
        });

        static::created(fn (Link $link) => $link->assignCode());
    }

    /** Return the link for this URL, creating it if there is none yet. */
    public static function shorten(string $url): self
    {
        $link = self::firstOrCreate(['url_hash' => self::hash($url)], ['url' => $url]);

        // Normally set on creation; missing if another request is creating this link right now.
        $link->assignCode();

        return $link;
    }

    /** Links are looked up by hash: URLs are case sensitive, MySQL string comparison is not. */
    public static function hash(string $url): string
    {
        return hash('sha256', $url);
    }

    public function shortUrl(): string
    {
        return route('links.show', $this);
    }

    public function recordClick(): void
    {
        static::withoutTimestamps(fn () => $this->increment('clicks', 1, ['last_clicked_at' => now()]));
    }

    /** The code is the row id in base 36, so it is always unique. */
    private function assignCode(): void
    {
        if ($this->code === null) {
            $this->update(['code' => base_convert((string) $this->id, 10, 36)]);
        }
    }
}
