<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$order = App\Models\Order::latest()->first();
if (! $order) {
    echo "No orders found\n";
    exit(0);
}

$images = json_decode($order->images, true);
$first = $images[0] ?? null;

echo "first: " . ($first ?? '(no image)') . PHP_EOL;
echo "asset: " . ($first ? asset($first) : '(no image)') . PHP_EOL;

if ($first) {
    $publicPath = realpath(__DIR__ . '/../public/' . $first);
    $projectPath = realpath(__DIR__ . '/../' . $first);

    echo "\nChecked filesystem paths:\n";
    echo sprintf("- %s => %s\n", __DIR__ . '/../public/' . $first, $publicPath ? 'FOUND' : 'MISSING');
    echo sprintf("- %s => %s\n", __DIR__ . '/../' . $first, $projectPath ? 'FOUND' : 'MISSING');

    echo "\nSuggested URLs:\n";
    echo "- asset($first): " . asset($first) . PHP_EOL;
    echo "- asset('public/'.$first): " . asset('public/' . $first) . PHP_EOL;
}
