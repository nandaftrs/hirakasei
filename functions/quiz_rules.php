<?php
/**
 * Tahap 3 — Aturan evaluasi kuis Hirakasei.
 * Fungsi murni tanpa akses database; dipakai di proses dan tes.
 */
if (!defined('HIRAKASEI_MAX_QUIZ_ATTEMPTS')) {
    define('HIRAKASEI_MAX_QUIZ_ATTEMPTS', 3);
}

/** @return array<string,string> */
function hirakaseiQuizPairs(array $question): array
{
    $pairs = [];
    foreach (['option_a', 'option_b', 'option_c', 'option_d'] as $key) {
        $raw = trim((string) ($question[$key] ?? ''));
        if ($raw === '') {
            continue;
        }
        $bits = explode('|', $raw, 2);
        if (count($bits) !== 2) {
            return []; // Format soal tidak valid; tidak bisa dinilai benar.
        }
        $left = trim($bits[0]);
        $right = trim($bits[1]);
        if ($left === '' || $right === '' || array_key_exists($left, $pairs)) {
            return [];
        }
        $pairs[$left] = $right;
    }
    return $pairs;
}

/** Data lama tanpa kolom mode tetap dianggap Matching. */
function hirakaseiQuizDragMode(array $question): string
{
    return ($question['type'] ?? '') === 'drag_drop' && ($question['drag_drop_mode'] ?? 'matching') === 'ordering'
        ? 'ordering' : 'matching';
}

/** Token kunci disimpan sebagai JSON di questions.ordering_tokens, bukan sebagai option_a-d. */
function hirakaseiQuizOrderingTokens(array $question): array
{
    if (hirakaseiQuizDragMode($question) !== 'ordering') return [];
    $json=$question['ordering_tokens'] ?? null;
    if (!is_string($json) || $json==='') return [];
    $tokens=json_decode($json,true);
    if (!is_array($tokens) || !array_is_list($tokens) || count($tokens)<2 || count($tokens)>12) return [];
    foreach ($tokens as $token) {
        if (!is_string($token) || trim($token)==='') return [];
    }
    return $tokens;
}

/** Jawaban berupa daftar indeks token dalam urutan yang dipilih pengguna. */
function hirakaseiQuizOrderingAnswerTokens(array $question, $answer): array
{
    $tokens=hirakaseiQuizOrderingTokens($question);
    if (!$tokens || !is_array($answer) || !array_is_list($answer)) return [];
    if (count($answer)>count($tokens)) return [];
    $used=[];$result=[];
    foreach ($answer as $raw) {
        if (!is_int($raw) && !(is_string($raw) && ctype_digit($raw))) return [];
        $idx=(int)$raw;
        if ($idx<0 || $idx>=count($tokens) || isset($used[$idx])) return [];
        $used[$idx]=true;
        $result[]=$tokens[$idx];
    }
    return $result;
}

/** @param mixed $answer */
function hirakaseiQuizIsCorrect(array $question, $answer): bool
{
    $type = $question['type'] ?? 'multiple_choice';
    if ($type === 'drag_drop') {
        if (hirakaseiQuizDragMode($question) === 'ordering') {
            $tokens=hirakaseiQuizOrderingTokens($question);
            $given=hirakaseiQuizOrderingAnswerTokens($question,$answer);
            return $tokens && count($given)===count($tokens) && $given===$tokens;
        }
        $pairs = hirakaseiQuizPairs($question);
        if (!$pairs || !is_array($answer) || count($answer) !== count($pairs)) {
            return false;
        }
        foreach ($pairs as $left => $right) {
            if (!array_key_exists($left, $answer) || !is_string($answer[$left]) || $answer[$left] !== $right) {
                return false;
            }
        }
        return true;
    }
    if ($type !== 'multiple_choice') {
        return false;
    }
    return is_string($answer)
        && in_array($answer, ['a', 'b', 'c', 'd'], true)
        && $answer === (string) ($question['correct_answer'] ?? '');
}

function hirakaseiQuizSnapshot(array $question, $answer): array
{
    $snapshot = [];
    foreach (['id', 'type', 'question_text', 'option_a', 'option_b', 'option_c', 'option_d',
             'correct_answer', 'explanation', 'image_path', 'drag_drop_mode', 'ordering_tokens'] as $key) {
        $snapshot[$key] = $question[$key] ?? null;
    }
    $snapshot['user_answer'] = (is_string($answer) || is_array($answer)) ? $answer : null;
    $snapshot['is_correct'] = hirakaseiQuizIsCorrect($question, $answer);
    return $snapshot;
}

/** @return array<int,array<string,mixed>> */
function hirakaseiQuizDecodeReview(?string $json): array
{
    if (!is_string($json) || $json === '') {
        return [];
    }
    $decoded = json_decode($json, true);
    if (!is_array($decoded)) {
        return [];
    }
    $items = $decoded['questions'] ?? null;
    return is_array($items) && array_is_list($items) ? $items : [];
}

/** Sidik jari seluruh soal, agar kuis tidak dinilai dengan kunci yang berubah saat dikerjakan. */
function hirakaseiQuizFingerprint(array $questions): string
{
    $rows = [];
    foreach ($questions as $q) {
        $row = [];
        foreach (['id', 'type', 'question_text', 'option_a', 'option_b', 'option_c', 'option_d', 'correct_answer', 'explanation', 'image_path', 'drag_drop_mode', 'ordering_tokens'] as $key) {
            $row[$key] = $q[$key] ?? null;
        }
        $rows[(int) ($q['id'] ?? 0)] = $row;
    }
    ksort($rows, SORT_NUMERIC);
    return hash('sha256', serialize($rows));
}

/**
 * Render HTML ringan dari editor soal tanpa event handler, script, iframe, atau style.
 * Jika DOM tidak aktif di PHP, tampilkan teks escaped sebagai fallback.
 */
function hirakaseiQuizSafeHtml(string $html): string
{
    if (!class_exists('DOMDocument')) {
        return nl2br(htmlspecialchars(strip_tags($html), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));
    }
    $source = new DOMDocument('1.0', 'UTF-8');
    $previous = libxml_use_internal_errors(true);
    $loaded = $source->loadHTML('<?xml encoding="UTF-8"><div id="hirakasei-question-root">' . $html . '</div>');
    libxml_clear_errors();
    libxml_use_internal_errors($previous);
    if (!$loaded) {
        return htmlspecialchars($html, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
    $origin = $source->getElementById('hirakasei-question-root');
    if (!$origin) {
        return htmlspecialchars($html, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
    $clean = new DOMDocument('1.0', 'UTF-8');
    $holder = $clean->createElement('div');
    $clean->appendChild($holder);
    $allowed = array_fill_keys([
        'b', 'strong', 'em', 'i', 'u', 'p', 'br', 'span', 'div', 'ul', 'ol', 'li',
        'ruby', 'rt', 'rp', 'sub', 'sup', 'code', 'h3', 'h4', 'blockquote',
        'table', 'thead', 'tbody', 'tr', 'th', 'td'
    ], true);
    $blocked = array_fill_keys(['script', 'style', 'iframe', 'object', 'embed', 'svg', 'form', 'input', 'button'], true);
    $walk = static function ($node, $parent) use (&$walk, $clean, $allowed, $blocked): void {
        if ($node instanceof DOMText) {
            $parent->appendChild($clean->createTextNode($node->nodeValue));
            return;
        }
        if (!($node instanceof DOMElement)) {
            return;
        }
        $tag = strtolower($node->tagName);
        if (isset($blocked[$tag])) {
            return;
        }
        $target = isset($allowed[$tag]) ? $clean->createElement($tag) : $parent;
        foreach ($node->childNodes as $child) {
            $walk($child, $target);
        }
        if ($target !== $parent) {
            $parent->appendChild($target);
        }
    };
    foreach ($origin->childNodes as $child) {
        $walk($child, $holder);
    }
    $output = '';
    foreach ($holder->childNodes as $child) {
        $output .= $clean->saveHTML($child);
    }
    return $output;
}
