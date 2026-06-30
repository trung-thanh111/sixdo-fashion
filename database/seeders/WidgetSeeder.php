<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Widget;
use App\Models\Product;

class WidgetSeeder extends Seeder
{
    public function run(): void
    {
        // Truncate widgets table for clean state
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('widgets')->where('keyword', 'product-home')->delete();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Get 8 latest products
        $productIds = Product::orderBy('id', 'desc')->take(8)->pluck('id')->toArray();

        // Create the product-home widget
        Widget::create([
            'name' => 'Sản phẩm mới',
            'keyword' => 'product-home',
            'description' => [
                1 => 'Danh sách sản phẩm mới hiển thị ở trang chủ'
            ],
            'model' => 'Product',
            'model_id' => $productIds,
            'publish' => 2,
            'short_code' => 'product-home-widget',
            'note' => 'Widget sản phẩm mới ở trang chủ'
        ]);

        echo "Seeded product-home widget with " . count($productIds) . " products.\n";
    }
}
