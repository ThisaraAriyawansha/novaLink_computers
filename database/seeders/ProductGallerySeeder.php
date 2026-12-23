<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Adds gallery images (product_images table) to already-seeded products,
 * matched by product name via database/seeders/data/product_gallery.php.
 * Run after the product seeders. Safe to re-run: existing rows are skipped.
 */
class ProductGallerySeeder extends Seeder
{
    public function run(): void
    {
        $gallery = require __DIR__ . '/data/product_gallery.php';
        $now = Carbon::now();
        $added = 0;

        foreach (DB::table('products')->get(['id', 'name']) as $product) {
            $paths = $gallery[mb_strtolower(trim($product->name))] ?? [];

            foreach ($paths as $path) {
                $exists = DB::table('product_images')
                    ->where('product_id', $product->id)
                    ->where('image_path', $path)
                    ->exists();

                if (! $exists) {
                    DB::table('product_images')->insert([
                        'product_id' => $product->id,
                        'image_path' => $path,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                    $added++;
                }
            }
        }

        $this->command?->info("✓ {$added} gallery images seeded.");
    }
}
