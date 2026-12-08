<?php
// api/get_stroke_order.php
header('Content-Type: application/json');

$char = $_GET['char'] ?? '';

if (empty($char)) {
    echo json_encode(['error' => 'No character provided']);
    exit;
}

// Convert character to Unicode Hex (zero-padded 5 digits)
// e.g., 'あ' -> 03042
$hex = sprintf('%05x', mb_ord($char, 'UTF-8'));
$filepath = __DIR__ . '/../assets/svg/' . $hex . '.svg';

if (file_exists($filepath)) {
    $svgContent = file_get_contents($filepath);
    
    // Strip everything before <svg> to prevent DOCTYPE ']> ' leaking into HTML
    if (preg_match('/<svg[\s\S]*<\/svg>/i', $svgContent, $matches)) {
        $svgContent = $matches[0];
    }
    
    // Optional: We can inject some default classes or styles if needed
    // $svgContent = str_replace('<svg ', '<svg class="w-full h-full" ', $svgContent);
    
    echo json_encode([
        'success' => true,
        'char' => $char,
        'hex' => $hex,
        'svg' => $svgContent
    ]);
} else {
    echo json_encode([
        'success' => false,
        'error' => 'SVG file not found for ' . $char . ' (' . $hex . '.svg)'
    ]);
}
?>
