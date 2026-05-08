<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$q = App\Models\Question::where('text', 'like', '%revista especializada%')->first();
echo json_encode($q->options, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) . "\n";
