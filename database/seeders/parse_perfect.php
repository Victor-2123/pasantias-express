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
    $line = trim(preg_replace('/^[\pZ\pC]+|[\pZ\pC]+$/u', '', $line));
    
    if (preg_match('/^(\d+)\.\s+(.*)$/u', $line, $m)) {
        if ($currentQ) {
            $questions[] = $currentQ;
        }
        $currentQ = ['text' => $m[2], 'options' => []];
    } elseif (preg_match('/^[A-D]\)\s+(.*)$/u', $line, $m)) {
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
            $bestCat = 'Ingeniería';
        }
        $currentQ['options'][] = ['text' => $text, 'category' => $bestCat];
    }
}
if ($currentQ) {
    $questions[] = $currentQ;
}

// Second pass: FORCE 1 of each category exactly without reference bugs!
for ($i = 0; $i < count($questions); $i++) {
    $unusedCats = array_keys($cats);
    
    // First try to assign unique ones
    for ($j = 0; $j < count($questions[$i]['options']); $j++) {
        $c = $questions[$i]['options'][$j]['category'];
        if (in_array($c, $unusedCats)) {
            $unusedCats = array_diff($unusedCats, [$c]);
            $questions[$i]['options'][$j]['assigned'] = true;
        } else {
            $questions[$i]['options'][$j]['assigned'] = false;
        }
    }
    
    $unusedCats = array_values($unusedCats);
    
    // Assign missing to the duplicates
    for ($j = 0; $j < count($questions[$i]['options']); $j++) {
        if (!$questions[$i]['options'][$j]['assigned']) {
            $questions[$i]['options'][$j]['category'] = array_shift($unusedCats);
        }
        unset($questions[$i]['options'][$j]['assigned']);
    }
}

file_put_contents(__DIR__ . '/questions_parsed.json', json_encode($questions, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo "Parsed " . count($questions) . " questions perfectly!\n";
