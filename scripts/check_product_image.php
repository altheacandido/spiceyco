<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$product = App\Models\Product::latest()->first();
if (! $product) {
    echo "No products found\n";
    exit(0);
}

$id = $product->id;
$filename = 'p' . $id . '.jpg';
$relative = 'img/' . $filename;
$publicPath = realpath(__DIR__ . '/../public/' . $relative);
$exists = $publicPath && file_exists($publicPath);
$size = $exists ? filesize($publicPath) : 0;

echo json_encode([
    'id' => $id,
    'name' => $product->name,
    'expected_relative' => $relative,
    'public_path' => $publicPath ?: (__DIR__ . '/../public/' . $relative),
    'exists' => $exists,
    'size_bytes' => $size,
    'asset_url' => asset($relative),
], JSON_PRETTY_PRINT), PHP_EOL;
