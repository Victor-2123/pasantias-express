<?php

$lines = file(__DIR__ . '/questions_raw.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

$questions = [];
$currentQ = null;

$cats = [
    'Ingeniería' => ['sistema', 'herramienta', 'servidor', 'lógica', 'software', 'tecnología', 'código', 'motor', 'robót', 'máquina', 'matemática', 'física', 'datos', 'ciberseguridad', 'infraestructura', 'mecánica', 'electrónica', 'gadget', 'automatiza', 'ingeniería', 'estructural', 'circuito'],
    'Salud' => ['bienestar', 'físico', 'mental', 'enfermedad', 'cura', 'médico', 'clínic', 'biología', 'nutrición', 'psicología', 'paciente', 'hospital', 'salud', 'terapia', 'cuerpo', 'sanación', 'fisiología', 'genética', 'medicinal'],
    'Negocios' => ['financiam', 'rentable', 'mercado', 'empresa', 'capital', 'liderazgo', 'económic', 'venta', 'negocio', 'finanzas', 'comercio', 'inversión', 'costo', 'ganancia', 'corporativ', 'startup'],
    'Artes/Educación' => ['visual', 'taller', 'comunicación', 'arte', 'creatividad', 'aprender', 'libro', 'película', 'escuela', 'enseña', 'diseño', 'música', 'pedagogía', 'historia', 'cultural', 'estética', 'literatura']
];

foreach ($lines as $line) {
    if (preg_match('/^(\d+)\.\s+(.*)$/', $line, $m)) {
        if ($currentQ) $questions[] = $currentQ;
        $currentQ = ['text' => $m[2], 'options' => []];
    } elseif (preg_match('/^[A-D]\)\s+(.*)$/', $line, $m)) {
        $text = $m[1];
        
        $scores = ['Ingeniería' => 0, 'Salud' => 0, 'Negocios' => 0, 'Artes/Educación' => 0];
        
        foreach ($cats as $cat => $keywords) {
            foreach ($keywords as $kw) {
                if (mb_strpos(mb_strtolower($text), $kw) !== false) {
                    $scores[$cat]++;
                }
            }
        }
        
        arsort($scores);
        $bestCat = array_key_first($scores);
        if ($scores[$bestCat] == 0) {
            $bestCat = 'Ingeniería'; // default fallback
        }
        
        $currentQ['options'][] = ['text' => $text, 'category' => $bestCat];
    }
}
if ($currentQ) $questions[] = $currentQ;

// Let's check for any questions that didn't get exactly 1 of each category
$fixes = 0;
foreach ($questions as &$q) {
    $foundCats = [];
    foreach ($q['options'] as $opt) {
        $foundCats[] = $opt['category'];
    }
    $missing = array_diff(array_keys($cats), $foundCats);
    $duplicates = array_unique(array_diff_assoc($foundCats, array_unique($foundCats)));
    
    if (!empty($missing)) {
        foreach ($q['options'] as &$opt) {
            if (in_array($opt['category'], $duplicates)) {
                $opt['category'] = array_shift($missing);
                $duplicates = array_diff($duplicates, [$opt['category']]); // Hacky but works
            }
        }
        $fixes++;
    }
}

file_put_contents(__DIR__ . '/questions_parsed.json', json_encode($questions, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo "Parsed " . count($questions) . " questions. Fixed $fixes questions to have 4 distinct categories.\n";
