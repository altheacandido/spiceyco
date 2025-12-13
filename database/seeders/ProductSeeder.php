<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
   public function run(): void
{
    DB::statement('SET FOREIGN_KEY_CHECKS=0;');

    DB::table('orders')->delete();

    DB::table('products')->delete();
    DB::statement('ALTER TABLE products AUTO_INCREMENT = 1;');

    DB::statement('SET FOREIGN_KEY_CHECKS=1;');

    DB::table('products')->insert([
        ['name' => 'Clay Cat Figurine',       'sku' => 'CLAY-CAT',       'current_price' => 250, 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Clay Dog Figurine',       'sku' => 'CLAY-DOG',       'current_price' => 280, 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Clay Bird Figurine',      'sku' => 'CLAY-BIRD',      'current_price' => 300, 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Clay Turtle Figurine',    'sku' => 'CLAY-TURTLE',    'current_price' => 320, 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Clay Elephant Figurine',  'sku' => 'CLAY-ELEPHANT',  'current_price' => 350, 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Clay Fish Figurine',      'sku' => 'CLAY-FISH',      'current_price' => 220, 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Clay Lion Figurine',      'sku' => 'CLAY-LION',      'current_price' => 400, 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Clay Tiger Figurine',     'sku' => 'CLAY-TIGER',     'current_price' => 380, 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Clay Panda Figurine',     'sku' => 'CLAY-PANDA',     'current_price' => 420, 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Clay Rabbit Figurine',    'sku' => 'CLAY-RABBIT',    'current_price' => 210, 'created_at' => now(), 'updated_at' => now()],

        ['name' => 'Clay Apple Figurine',     'sku' => 'CLAY-APPLE',     'current_price' => 120, 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Clay Banana Figurine',    'sku' => 'CLAY-BANANA',    'current_price' => 100, 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Clay Grape Figurine',     'sku' => 'CLAY-GRAPE',     'current_price' => 150, 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Clay Strawberry Figurine','sku' => 'CLAY-STRAWBERRY','current_price' => 130, 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Clay Orange Figurine',    'sku' => 'CLAY-ORANGE',    'current_price' => 140, 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Clay Mango Figurine',     'sku' => 'CLAY-MANGO',     'current_price' => 160, 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Clay Watermelon Figurine','sku' => 'CLAY-WATERMELON','current_price' => 300, 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Clay Pineapple Figurine', 'sku' => 'CLAY-PINEAPPLE', 'current_price' => 280, 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Clay Lemon Figurine',     'sku' => 'CLAY-LEMON',     'current_price' => 135, 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Clay Cherry Figurine',    'sku' => 'CLAY-CHERRY',    'current_price' => 190, 'created_at' => now(), 'updated_at' => now()],

        ['name' => 'Clay Horse Figurine',     'sku' => 'CLAY-HORSE',     'current_price' => 360, 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Clay Cow Figurine',       'sku' => 'CLAY-COW',       'current_price' => 330, 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Clay Pig Figurine',       'sku' => 'CLAY-PIG',       'current_price' => 295, 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Clay Chicken Figurine',   'sku' => 'CLAY-CHICKEN',   'current_price' => 185, 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Clay Duck Figurine',      'sku' => 'CLAY-DUCK',      'current_price' => 175, 'created_at' => now(), 'updated_at' => now()],

        ['name' => 'Clay Peach Figurine',     'sku' => 'CLAY-PEACH',     'current_price' => 175, 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Clay Pear Figurine',      'sku' => 'CLAY-PEAR',      'current_price' => 155, 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Clay Coconut Figurine',   'sku' => 'CLAY-COCONUT',   'current_price' => 245, 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Clay Avocado Figurine',   'sku' => 'CLAY-AVOCADO',   'current_price' => 200, 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Clay Blueberry Figurine', 'sku' => 'CLAY-BLUEBERRY', 'current_price' => 170, 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Clay Melon Figurine',     'sku' => 'CLAY-MELON',     'current_price' => 210, 'created_at' => now(), 'updated_at' => now()],
    ]);
}
}
