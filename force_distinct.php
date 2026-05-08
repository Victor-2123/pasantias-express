<?php
$jsonPath = __DIR__ . '/database/seeders/questions_parsed.json';
$questions = json_decode(file_get_contents($jsonPath), true);

$allCats = ['Ingeniería', 'Salud', 'Negocios', 'Artes/Educación'];
$fixes = 0;

foreach ($questions as &$q) {
    // 1. Determine exactly what each option has currently.
    $found = [];
    foreach ($q['options'] as $idx => $opt) {
        $found[$idx] = $opt['category'];
    }
    
    // Check if it's perfectly distinct
    $distinct = array_unique($found);
    if (count($distinct) !== 4) {
        $fixes++;
        
        // Strategy: 
        // Iterate through the options. Keep a list of "used" categories.
        // If an option's category is already used, assign it one from the "unused" list.
        $used = [];
        $unused = $allCats;
        
        // First pass: claim unique ones
        foreach ($q['options'] as $idx => &$opt) {
            $c = $opt['category'];
            if ($c !== null && !in_array($c, $used)) {
                $used[] = $c;
                $unused = array_diff($unused, [$c]);
            } else {
                // Duplicate or null. We will overwrite this in the second pass.
                $opt['category'] = 'TO_REPLACE';
            }
        }
        $unused = array_values($unused);
        
        // Second pass: fill TO_REPLACE
        foreach ($q['options'] as &$opt) {
            if ($opt['category'] === 'TO_REPLACE') {
                $opt['category'] = array_shift($unused);
            }
        }
    }
}

file_put_contents($jsonPath, json_encode($questions, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo "Forced distinct categories in $fixes questions.\n";
