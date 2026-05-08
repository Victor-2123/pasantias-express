<?php
$jsonPath = __DIR__ . '/database/seeders/questions_parsed.json';
$questions = json_decode(file_get_contents($jsonPath), true);

$cats = ['Ingeniería', 'Salud', 'Negocios', 'Artes/Educación'];

$fixes = 0;
foreach ($questions as &$q) {
    $foundCats = [];
    foreach ($q['options'] as $opt) {
        if ($opt['category']) {
            $foundCats[] = $opt['category'];
        }
    }
    
    // Find missing categories
    $missing = array_diff($cats, $foundCats);
    
    // Fix nulls
    foreach ($q['options'] as &$opt) {
        if ($opt['category'] === null) {
            $opt['category'] = array_shift($missing) ?? 'Ingeniería';
            $fixes++;
        }
    }
}

file_put_contents($jsonPath, json_encode($questions, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo "Fixed $fixes null categories.\n";
