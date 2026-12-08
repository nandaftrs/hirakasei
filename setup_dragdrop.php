<?php
$db = new PDO('mysql:host=localhost;dbname=hirakasei_lms', 'root', '');

try {
    $db->exec("ALTER TABLE questions ADD COLUMN type enum('multiple_choice','drag_drop') DEFAULT 'multiple_choice' AFTER quiz_id");
    $db->exec("ALTER TABLE questions MODIFY option_a varchar(255) NULL");
    $db->exec("ALTER TABLE questions MODIFY option_b varchar(255) NULL");
    $db->exec("ALTER TABLE questions MODIFY option_c varchar(255) NULL");
    $db->exec("ALTER TABLE questions MODIFY option_d varchar(255) NULL");
    $db->exec("ALTER TABLE questions MODIFY correct_answer varchar(255) NULL");
    echo "Database schema updated for Drag and Drop.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
