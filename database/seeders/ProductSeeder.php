<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Product;
use App\Models\ProductCatalogue;
use App\Models\Router;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Clean existing products and catalogs
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        DB::table('products')->truncate();
        DB::table('product_language')->truncate();
        DB::table('product_catalogue_product')->truncate();
        DB::table('product_variants')->truncate();
        DB::table('product_variant_language')->truncate();
        DB::table('product_variant_attribute')->truncate();
        
        // Remove routers for product/catalogue modules
        DB::table('routers')
            ->where('controllers', 'like', '%Product%')
            ->delete();

        DB::table('product_catalogues')->truncate();
        DB::table('product_catalogue_language')->truncate();

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 2. Create the "Thời trang nữ" ProductCatalogue
        $catalogue = ProductCatalogue::create([
            'parent_id' => 0,
            'lft' => 1,
            'rgt' => 2,
            'level' => 1,
            'publish' => 2,
            'user_id' => 1,
        ]);

        $catalogue->languages()->attach(1, [
            'name' => 'Thời trang nữ',
            'canonical' => 'thoi-trang-nu-p20',
            'meta_title' => 'Thời trang nữ',
            'meta_description' => 'Thời trang nữ Sixdo',
        ]);

        // Create Router for ProductCatalogue
        Router::create([
            'canonical' => 'thoi-trang-nu-p20',
            'module_id' => $catalogue->id,
            'language_id' => 1,
            'controllers' => 'App\Http\Controllers\Frontend\ProductCatalogueController',
        ]);

        // Create "Sản phẩm sale" ProductCatalogue
        $saleCatalogue = ProductCatalogue::create([
            'parent_id' => 0,
            'lft' => 3,
            'rgt' => 4,
            'level' => 1,
            'publish' => 2,
            'user_id' => 1,
        ]);

        $saleCatalogue->languages()->attach(1, [
            'name' => 'Sản phẩm sale',
            'canonical' => 'sixdo-sale-p36',
            'meta_title' => 'Sản phẩm sale',
            'meta_description' => 'Sản phẩm sale Sixdo',
        ]);

        Router::create([
            'canonical' => 'sixdo-sale-p36',
            'module_id' => $saleCatalogue->id,
            'language_id' => 1,
            'controllers' => 'App\Http\Controllers\Frontend\ProductCatalogueController',
        ]);

        // Create "Phụ kiện" ProductCatalogue
        $accCatalogue = ProductCatalogue::create([
            'parent_id' => 0,
            'lft' => 5,
            'rgt' => 6,
            'level' => 1,
            'publish' => 2,
            'user_id' => 1,
        ]);

        $accCatalogue->languages()->attach(1, [
            'name' => 'Phụ kiện',
            'canonical' => 'phu-kien-p27',
            'meta_title' => 'Phụ kiện',
            'meta_description' => 'Phụ kiện Sixdo',
        ]);

        Router::create([
            'canonical' => 'phu-kien-p27',
            'module_id' => $accCatalogue->id,
            'language_id' => 1,
            'controllers' => 'App\Http\Controllers\Frontend\ProductCatalogueController',
        ]);

        // 3. Load parsed products from json
        $jsonPath = 'd:\Workspace\sixdo_fashion\products_parsed.json';
        if (!file_exists($jsonPath)) {
            throw new \Exception("Parsed products JSON not found!");
        }

        $parsedProducts = json_decode(file_get_contents($jsonPath), true);

        // Predefined codes or random codes
        $codeMap = [
            'White Woven Flared Skirt' => '66260311711SF0264',
        ];

        foreach ($parsedProducts as $index => $item) {
            // Clean price
            // E.g. "1.257.000đ" -> 1257000
            $priceStr = preg_replace('/[^0-9]/', '', $item['real_price']);
            $price = empty($priceStr) ? 0 : (float)$priceStr;

            $oldPriceStr = preg_replace('/[^0-9]/', '', $item['old_price']);
            $oldPrice = empty($oldPriceStr) ? 0 : (float)$oldPriceStr;

            // Extract slug from href
            // E.g. "https://sixdo.vn/white-woven-flared-skirt-4-pd9549" -> "white-woven-flared-skirt-4-pd9549"
            $urlParts = explode('/', rtrim($item['href'], '/'));
            $slug = end($urlParts);

            // Images logic: standardise image path (e.g. remove leading dots)
            // Example: "./Thời trang nữ - Sixdo_files/hcw07702-1781144631.jpg" -> "frontend/resources/img/products/hcw07702-1781144631.jpg"
            // Wait, let's keep the actual image filename in storage or keep it as is.
            // Let's rewrite './Thời trang nữ - Sixdo_files/' to 'frontend/resources/img/products/'
            $img1 = str_replace('./Thời trang nữ - Sixdo_files/', 'frontend/resources/img/products/', $item['img1']);
            $img2 = str_replace('./Thời trang nữ - Sixdo_files/', 'frontend/resources/img/products/', $item['img2']);

            $album = [$img1];
            if (!empty($img2)) {
                $album[] = $img2;
            }

            // Code
            $code = $codeMap[$item['title']] ?? ('SD' . (100000 + $index));

            // Create Product
            $product = Product::create([
                'image' => $img1,
                'album' => json_encode($album),
                'publish' => 2,
                'order' => 100 - $index,
                'user_id' => 1,
                'product_catalogue_id' => $catalogue->id,
                'price' => $price,
                'code' => $code,
                'stock' => 100, // Default in stock
                'made_in' => 'Việt Nam',
            ]);

            // Attach product language pivot
            $product->languages()->attach(1, [
                'name' => $item['title'],
                'canonical' => $slug,
                'meta_title' => $item['title'],
                'description' => $item['title'],
                'content' => 'Sản phẩm ' . $item['title'] . ' chất lượng cao từ Sixdo.',
            ]);

            // Map product to catalogue
            DB::table('product_catalogue_product')->insert([
                'product_id' => $product->id,
                'product_catalogue_id' => $catalogue->id,
            ]);

            if ($index % 3 == 0) {
                DB::table('product_catalogue_product')->insert([
                    'product_id' => $product->id,
                    'product_catalogue_id' => $saleCatalogue->id,
                ]);
            }

            if ($index % 4 == 0) {
                DB::table('product_catalogue_product')->insert([
                    'product_id' => $product->id,
                    'product_catalogue_id' => $accCatalogue->id,
                ]);
            }

            // Create Router for Product
            Router::create([
                'canonical' => $slug,
                'module_id' => $product->id,
                'language_id' => 1,
                'controllers' => 'App\Http\Controllers\Frontend\ProductController',
            ]);
        }

        echo "Seeded " . count($parsedProducts) . " products.\n";
    }
}
