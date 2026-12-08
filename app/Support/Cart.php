<?php

namespace App\Support;

use Illuminate\Support\Facades\Session;

class Cart
{
    public static function get(): array
    {
        return Session::get('cart', []);
    }

    public static function put(array $items): void
    {
        Session::put('cart', array_values($items));
    }

    public static function add(array $line): void
    {
        $items = self::get();
        $line['qty'] = max(1, (int) ($line['qty'] ?? 1));
        $items[] = $line;
        self::put($items);
    }

    public static function update(int $index, int $qty): bool
    {
        $items = self::get();
        if (! array_key_exists($index, $items)) {
            return false;
        }
        $items[$index]['qty'] = max(1, $qty);
        self::put($items);

        return true;
    }

    public static function remove(int $index): ?array
    {
        $items = self::get();
        if (! array_key_exists($index, $items)) {
            return null;
        }
        $removed = $items[$index];
        unset($items[$index]);
        self::put($items);

        return $removed;
    }

    public static function clear(): void
    {
        Session::forget('cart');
    }

    public static function count(): int
    {
        return count(self::get());
    }

    public static function units(): int
    {
        return array_sum(array_map(fn ($i) => (int) ($i['qty'] ?? 1), self::get()));
    }

    public static function lines(): array
    {
        $out = [];
        foreach (self::get() as $i => $item) {
            $qty = max(1, (int) ($item['qty'] ?? 1));
            $unit = (int) ($item['unit_price'] ?? 0);
            $out[] = array_merge($item, [
                'index' => $i,
                'qty' => $qty,
                'line_total' => $unit * $qty,
            ]);
        }

        return $out;
    }

    public static function totals(): array
    {
        $subtotal = 0;
        $units = 0;
        foreach (self::get() as $item) {
            $qty = max(1, (int) ($item['qty'] ?? 1));
            $subtotal += ((int) ($item['unit_price'] ?? 0)) * $qty;
            $units += $qty;
        }
        $shipping = $subtotal > 0 ? 80 : 0;
        $tax = (int) round($subtotal * 0.18);

        return [
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'tax' => $tax,
            'total' => $subtotal + $shipping + $tax,
            'units' => $units,
            'count' => count(self::get()),
        ];
    }
}
