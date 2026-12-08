<?php

namespace App\Support;

use Illuminate\Support\Facades\Session;

class Wishlist
{
    public static function slugs(): array
    {
        return Session::get('wishlist', []);
    }

    public static function has(string $slug): bool
    {
        return in_array($slug, self::slugs(), true);
    }

    public static function add(string $slug): void
    {
        $slugs = self::slugs();
        if (! in_array($slug, $slugs, true)) {
            $slugs[] = $slug;
            Session::put('wishlist', array_values($slugs));
        }
    }

    public static function remove(string $slug): void
    {
        Session::put('wishlist', array_values(array_filter(
            self::slugs(),
            fn ($s) => $s !== $slug
        )));
    }

    public static function count(): int
    {
        return count(self::slugs());
    }

    public static function products(): array
    {
        return array_values(array_filter(
            Catalog::products(),
            fn ($p) => in_array($p['slug'], self::slugs(), true)
        ));
    }
}
