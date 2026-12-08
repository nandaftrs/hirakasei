<?php
/** Tahap 5.2: validasi konten belajar admin. Tidak memodifikasi skema / sesi. */
function h52Length(string $text): int {
    return function_exists('mb_strlen') ? mb_strlen($text, 'UTF-8') : (preg_match_all('/./us', $text) ?: strlen($text));
}
function h52Escape($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function h52PositiveId($value): int {
    return filter_var($value, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) ?: 0;
}
function h52MaterialId(PDO $db, $value): ?int {
    if ($value === null || $value === '') return null;
    $id=h52PositiveId($value);
    if (!$id) throw new InvalidArgumentException('Materi yang dipilih tidak valid.');
    $q=$db->prepare('SELECT id FROM materials WHERE id=?');$q->execute([$id]);
    if (!$q->fetchColumn()) throw new InvalidArgumentException('Materi tidak ditemukan.');
    return $id;
}
function h52QuizData(PDO $db, array $post): array {
    $title=trim((string)($post['title']??''));
    $description=trim((string)($post['description']??''));
    $category=(string)($post['category']??'general');
    if ($title==='' || h52Length($title)>255) throw new InvalidArgumentException('Judul kuis wajib diisi (maksimal 255 karakter).');
    if (!in_array($category,['general','hiragana','katakana','kanji'],true)) throw new InvalidArgumentException('Kategori kuis tidak valid.');
    $xp=filter_var($post['xp_reward']??null,FILTER_VALIDATE_INT);
    $passing=filter_var($post['passing_score']??null,FILTER_VALIDATE_INT);
    if ($xp===false || $xp<0 || $xp>10000) throw new InvalidArgumentException('XP kuis harus antara 0 dan 10.000.');
    if ($passing===false || $passing<1 || $passing>100) throw new InvalidArgumentException('Passing score harus antara 1 dan 100.');
    if (h52Length($description)>5000) throw new InvalidArgumentException('Deskripsi kuis maksimal 5.000 karakter.');
    $deadline=null;
    if (!empty($post['deadline'])) {
        $dt=DateTimeImmutable::createFromFormat('!Y-m-d\TH:i',(string)$post['deadline']);
        $errors=DateTimeImmutable::getLastErrors();
        if (!$dt || ($errors && ($errors['warning_count']>0 || $errors['error_count']>0))) throw new InvalidArgumentException('Format deadline tidak valid.');
        $deadline=$dt->format('Y-m-d H:i:s');
    }
    return [$category,h52MaterialId($db,$post['material_id']??''),$title,$description,$xp,$passing,$deadline];
}
/** Validasi dua variasi drag-drop, tetap mengembalikan urutan delapan field lama + subtype + JSON. */
function h52QuestionData(array $post): array {
    $type=(string)($post['type']??'');
    if (!in_array($type,['multiple_choice','drag_drop'],true)) throw new InvalidArgumentException('Tipe soal tidak valid.');
    $text=trim((string)($post['question_text']??''));
    if (trim(strip_tags($text))==='') throw new InvalidArgumentException('Pertanyaan atau instruksi wajib diisi.');
    if (h52Length($text)>20000) throw new InvalidArgumentException('Pertanyaan terlalu panjang.');

    $mode=$type==='drag_drop' ? (string)($post['drag_drop_mode']??'matching') : 'matching';
    if (!in_array($mode,['matching','ordering'],true)) throw new InvalidArgumentException('Variasi drag-and-drop tidak valid.');
    $opts=[];
    foreach(['option_a','option_b','option_c','option_d'] as $name) {
        $opts[$name]=trim((string)($post[$name]??''));
        if (h52Length($opts[$name])>255) throw new InvalidArgumentException('Opsi jawaban maksimal 255 karakter.');
    }
    $correct=null;
    $orderingJson=null;
    if ($type==='multiple_choice') {
        foreach($opts as $opt) if ($opt==='') throw new InvalidArgumentException('Keempat opsi pilihan ganda wajib diisi.');
        $correct=(string)($post['correct_answer']??'');
        if (!in_array($correct,['a','b','c','d'],true)) throw new InvalidArgumentException('Pilih satu jawaban benar (A–D).');
    } elseif ($mode==='matching') {
        $leftSeen=[];$rightSeen=[];$count=0;
        foreach($opts as $opt) {
            if ($opt==='') continue;
            $parts=explode('|',$opt);
            if (count($parts)!==2 || trim($parts[0])==='' || trim($parts[1])==='')
                throw new InvalidArgumentException('Pasangan harus berformat Kiri|Kanan, contoh: わたし|Saya.');
            $left=trim($parts[0]);$right=trim($parts[1]);
            if (isset($leftSeen[$left]) || isset($rightSeen[$right]))
                throw new InvalidArgumentException('Sisi kiri dan kanan pasangan tidak boleh duplikat.');
            $leftSeen[$left]=true;$rightSeen[$right]=true;$count++;
        }
        if ($count<2) throw new InvalidArgumentException('Drag-and-drop Matching memerlukan 2–4 pasangan.');
    } else {
        // Satu token per baris, sesuai urutan kalimat yang BENAR. Bukan input bebas dari pembelajar.
        $raw=(string)($post['ordering_text']??'');
        if (h52Length($raw)>3000) throw new InvalidArgumentException('Daftar kata terlalu panjang.');
        $tokens=array_values(array_filter(array_map('trim',preg_split('/\R/u',$raw) ?: []),static fn($x)=>$x!==''));
        if (count($tokens)<2 || count($tokens)>12)
            throw new InvalidArgumentException('Susun Kalimat harus memuat 2–12 potongan kata (satu per baris).');
        foreach ($tokens as $token) {
            if (h52Length($token)>80) throw new InvalidArgumentException('Setiap potongan kata maksimal 80 karakter.');
        }
        $orderingJson=json_encode($tokens,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);
        $opts=['option_a'=>'','option_b'=>'','option_c'=>'','option_d'=>''];
    }
    $explanation=trim((string)($post['explanation']??''));
    if (h52Length($explanation)>20000) throw new InvalidArgumentException('Pembahasan terlalu panjang.');
    return [$type,$text,$opts['option_a'],$opts['option_b'],$opts['option_c'],$opts['option_d'],$correct,$explanation,$mode,$orderingJson];
}
function h52FlashcardData(PDO $db, array $post): array {
    $category=(string)($post['category']??'');
    if (!in_array($category,['hiragana','katakana','kanji','vocabulary'],true)) throw new InvalidArgumentException('Kategori flashcard tidak valid.');
    $fields=['character_text'=>50,'romaji'=>50,'meaning'=>255,'example_word'=>255,'example_romaji'=>255,'example_meaning'=>255];
    $out=[];
    foreach($fields as $field=>$max) {
        $s=trim((string)($post[$field]??''));
        if (h52Length($s)>$max) throw new InvalidArgumentException('Panjang kolom '.$field.' melebihi batas.');
        $out[$field]=$s;
    }
    if ($out['character_text']==='' || $out['romaji']==='')
        throw new InvalidArgumentException('Karakter/kata dan romaji wajib diisi.');
    return [$category,h52MaterialId($db,$post['material_id']??''),...array_values($out)];
}
/** Unggah gambar tepercaya: cek ukuran, MIME nyata, dan nama unik di folder lokal. */
function h52UploadImage(string $field,string $directory,string $prefix): ?string {
    $f=$_FILES[$field]??null;
    if (!$f || ($f['error']??UPLOAD_ERR_NO_FILE)===UPLOAD_ERR_NO_FILE) return null;
    if (($f['error']??1)!==UPLOAD_ERR_OK) throw new InvalidArgumentException('Unggahan gambar gagal. Periksa batas ukuran file.');
    if (!is_uploaded_file($f['tmp_name']) || ($f['size']??0)<1 || $f['size']>2*1024*1024)
        throw new InvalidArgumentException('Gambar harus berukuran 1 byte–2 MB.');
    $mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    $valid=['image/jpeg'=>'jpg','image/png'=>'png','image/gif'=>'gif','image/webp'=>'webp'];
    if (!isset($valid[$mime]) || @getimagesize($f['tmp_name'])===false)
        throw new InvalidArgumentException('File harus berupa JPG, PNG, GIF, atau WEBP yang valid.');
    if (!is_dir($directory) && !mkdir($directory,0755,true) && !is_dir($directory))
        throw new RuntimeException('Direktori gambar tidak dapat dibuat.');
    $name=$prefix.bin2hex(random_bytes(12)).'.'.$valid[$mime];
    if (!move_uploaded_file($f['tmp_name'],rtrim($directory,'/\\').DIRECTORY_SEPARATOR.$name))
        throw new RuntimeException('File gambar tidak dapat disimpan.');
    return $name;
}
function h52RemoveImage(?string $name,string $directory): void {
    if (!$name || !preg_match('/^[a-zA-Z0-9_-]+\.(?:jpg|png|gif|webp|jpeg)$/D',$name)) return;
    $file=rtrim($directory,'/\\').DIRECTORY_SEPARATOR.$name;
    if (is_file($file)) @unlink($file);
}
