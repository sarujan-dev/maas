<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$orderId = 4;
$messages = \App\Models\Message::with('sender')
    ->where('order_id', $orderId)
    ->orderBy('created_at')
    ->get();

echo "Messages count: " . $messages->count() . "\n";
foreach ($messages as $m) {
    $senderName = $m->sender->name ?? 'None';
    echo "Msg: {$m->message} | Sender: {$senderName}\n";
}
