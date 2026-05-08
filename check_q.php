<?php
$q = json_decode(file_get_contents(__DIR__ . '/database/seeders/questions_parsed.json'), true);
foreach ($q as $index => $item) {
    if (strpos($item['text'], 'revista') !== false) {
        echo json_encode($item, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) . "\n";
    }
}
