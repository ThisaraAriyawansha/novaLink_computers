<?php

namespace Database\Seeders;

/**
 * Looks up a product's image in public/ProductImages by product name,
 * using the map in database/seeders/data/product_images.php.
 */
class ProductImageMap
{
    public const FALLBACK = 'ProductImages/placeholder.jpg';

    private static ?array $map = null;

    public static function for(string $productName, ?string $fallback = self::FALLBACK): ?string
    {
        self::$map ??= require __DIR__ . '/data/product_images.php';

        return self::$map[mb_strtolower(trim($productName))] ?? $fallback;
    }
}
