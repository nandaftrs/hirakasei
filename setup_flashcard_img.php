<?php
$db = new PDO('mysql:host=localhost;dbname=hirakasei_lms', 'root', '');
$db->exec("ALTER TABLE flashcards ADD COLUMN image_path VARCHAR(255) NULL AFTER meaning");
echo "Column added successfully.";
