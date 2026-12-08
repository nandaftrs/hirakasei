-- Seeder Kuis untuk LMS Hirakasei
-- Menambahkan 6 Kuis beserta Soal-soalnya (Kombinasi Pilihan Ganda & Drag & Drop)
-- CATATAN: material_id di-set menggunakan Subquery berdasarkan kata kunci judul materi.
-- Jika query gagal karena materi belum ada, silakan sesuaikan ID secara manual.

SET NAMES utf8mb4;

-- ==============================================================
-- KUIS 1: HIRAGANA
-- ==============================================================
INSERT INTO quizzes (material_id, title, description, xp_reward, passing_score, created_at)
VALUES (IFNULL((SELECT id FROM materials WHERE title LIKE '%Hiragana%' LIMIT 1), 1), 'Evaluasi Hiragana Dasar', 'Uji kemampuan membaca dan mencocokkan huruf Hiragana Anda!', 150, 70, NOW());
SET @quiz_id = LAST_INSERT_ID();

INSERT INTO questions (quiz_id, type, question_text, option_a, option_b, option_c, option_d, correct_answer, explanation) VALUES
(@quiz_id, 'multiple_choice', 'Bagaimana cara membaca huruf "あ"?', 'A', 'I', 'U', 'E', 'a', 'Huruf あ dibaca A.'),
(@quiz_id, 'multiple_choice', 'Bagaimana cara membaca huruf "き"?', 'Ka', 'Ki', 'Ku', 'Ke', 'b', 'Huruf き dibaca Ki.'),
(@quiz_id, 'multiple_choice', 'Huruf "su" dalam Hiragana ditulis dengan?', 'さ', 'し', 'す', 'せ', 'c', 'Huruf す dibaca Su.'),
(@quiz_id, 'multiple_choice', 'Kosakata "Inu" (Anjing) ditulis dengan?', 'いぬ', 'ねこ', 'さくら', 'きょう', 'a', 'い (i) dan ぬ (nu).'),
(@quiz_id, 'multiple_choice', 'Huruf "pya" ditulis dengan menggunakan gabungan huruf kecil?', 'ぴゃ', 'びゃ', 'ひゃ', 'みゃ', 'a', 'Gabungan dari PI (ぴ) dan ya kecil (ゃ).'),
(@quiz_id, 'drag_drop', 'Pasangkan Romaji berikut dengan huruf Hiragana Dasar yang tepat!', 'a|あ', 'i|い', 'u|う', 'e|え', NULL, NULL),
(@quiz_id, 'drag_drop', 'Pasangkan Romaji berikut dengan kelompok huruf K yang tepat!', 'ka|か', 'ki|き', 'ku|く', 'ke|け', NULL, NULL),
(@quiz_id, 'drag_drop', 'Pasangkan huruf dasar yang diberi tanda Tenten (゛) menjadi bunyi yang tepat!', 'K + Tenten|が (Ga)', 'S + Tenten|ざ (Za)', 'T + Tenten|だ (Da)', 'H + Tenten|ば (Ba)', NULL, NULL),
(@quiz_id, 'drag_drop', 'Pasangkan kosakata Hiragana berikut dengan artinya!', 'いぬ|Anjing', 'ねこ|Kucing', 'さくら|Bunga Sakura', 'じしょ|Kamus', NULL, NULL),
(@quiz_id, 'drag_drop', 'Pasangkan gabungan huruf kecil (Yoon) berikut ini!', 'kya|きゃ', 'sha|しゃ', 'cha|ちゃ', 'nya|にゃ', NULL, NULL);


-- ==============================================================
-- KUIS 2: SALAM (AISATSU)
-- ==============================================================
INSERT INTO quizzes (material_id, title, description, xp_reward, passing_score, created_at)
VALUES (IFNULL((SELECT id FROM materials WHERE title LIKE '%Salam%' OR title LIKE '%Aisatsu%' LIMIT 1), 1), 'Evaluasi Ucapan Salam (Aisatsu)', 'Uji penguasaan Anda terhadap salam sehari-hari di Jepang.', 100, 70, NOW());
SET @quiz_id = LAST_INSERT_ID();

INSERT INTO questions (quiz_id, type, question_text, option_a, option_b, option_c, option_d, correct_answer, explanation) VALUES
(@quiz_id, 'multiple_choice', 'Apa bahasa Jepangnya "Selamat Pagi"?', 'Ohayou gozaimasu', 'Konnichiwa', 'Konbanwa', 'Sayounara', 'a', 'Ohayou gozaimasu digunakan dari pagi hingga sekitar jam 11 siang.'),
(@quiz_id, 'multiple_choice', 'Kapan kita mengucapkan "Konnichiwa"?', 'Pagi hari', 'Siang hingga sore hari', 'Malam hari', 'Saat akan tidur', 'b', 'Konnichiwa diucapkan pada siang hari atau sebagai sapaan umum (Halo).'),
(@quiz_id, 'multiple_choice', 'Salam apa yang diucapkan saat berpisah untuk waktu yang lama?', 'Sumimasen', 'Arigatou', 'Sayounara', 'Oyasuminasai', 'c', 'Sayounara berarti selamat tinggal.'),
(@quiz_id, 'multiple_choice', 'Huruf terakhir pada kata "Konnichiwa" ditulis menggunakan huruf Hiragana?', 'わ (Wa)', 'は (Ha)', 'を (O)', 'ん (N)', 'b', 'Ditulis menggunakan は (HA) yang berfungsi sebagai partikel, namun dibaca Wa.'),
(@quiz_id, 'multiple_choice', 'Untuk mengucapkan "Terima kasih" secara formal, kita menggunakan kalimat?', 'Sumimasen', 'Ohayou', 'Sayounara', 'Arigatou gozaimasu', 'd', 'Arigatou gozaimasu adalah bentuk formal/sopan.'),
(@quiz_id, 'drag_drop', 'Cocokkan ucapan salam berikut dengan waktunya!', 'Selamat Pagi|おはようございます', 'Selamat Siang|こんにちは', 'Selamat Malam|こんばんは', 'Akan Tidur|おやすみなさい', NULL, NULL),
(@quiz_id, 'drag_drop', 'Pasangkan Romaji salam berikut dengan artinya!', 'Sayounara|Selamat tinggal', 'Arigatou|Terima kasih', 'Sumimasen|Permisi / Maaf', 'Ohayou|Selamat pagi', NULL, NULL),
(@quiz_id, 'drag_drop', 'Pasangkan huruf Hiragana berikut dengan Romaji yang tepat!', 'ありがとう|Arigatou', 'すみません|Sumimasen', 'さようなら|Sayounara', 'おはよう|Ohayou', NULL, NULL),
(@quiz_id, 'drag_drop', 'Tentukan kondisi yang tepat untuk salam berikut!', 'Bertemu di pagi hari|Ohayou gozaimasu', 'Meminta maaf ringan|Sumimasen', 'Berpisah untuk pulang|Sayounara', 'Diberi hadiah|Arigatou gozaimasu', NULL, NULL),
(@quiz_id, 'drag_drop', 'Pasangkan frasa berikut!', 'Konnichi|wa', 'Konban|wa', 'Oyasumi|nasai', 'Arigatou|gozaimasu', NULL, NULL);


-- ==============================================================
-- KUIS 3: ANGKA (SUUJI)
-- ==============================================================
INSERT INTO quizzes (material_id, title, description, xp_reward, passing_score, created_at)
VALUES (IFNULL((SELECT id FROM materials WHERE title LIKE '%Angka%' OR title LIKE '%Suuji%' LIMIT 1), 1), 'Evaluasi Angka (Suuji)', 'Uji kemampuan menghitung dalam bahasa Jepang.', 100, 70, NOW());
SET @quiz_id = LAST_INSERT_ID();

INSERT INTO questions (quiz_id, type, question_text, option_a, option_b, option_c, option_d, correct_answer, explanation) VALUES
(@quiz_id, 'multiple_choice', 'Angka 3 dalam bahasa Jepang adalah?', 'Ichi', 'Ni', 'San', 'Yon', 'c', 'San adalah 3.'),
(@quiz_id, 'multiple_choice', 'Bagaimana cara mengucapkan angka 10?', 'Juu', 'Hyaku', 'Go', 'Roku', 'a', 'Juu adalah 10.'),
(@quiz_id, 'multiple_choice', 'Angka yang memiliki dua cara pelafalan umum (seperti Yon / Shi) adalah?', '1', '2', '3', '4', 'd', 'Angka 4 bisa dibaca Yon atau Shi.'),
(@quiz_id, 'multiple_choice', 'Angka 15 dalam bahasa Jepang adalah?', 'Juu-ichi', 'Juu-go', 'Go-juu', 'Ichi-go', 'b', '15 = 10 (Juu) + 5 (Go) = Juu-go.'),
(@quiz_id, 'multiple_choice', 'Angka 100 dalam bahasa Jepang adalah?', 'Juu', 'Hyaku', 'Sen', 'Man', 'b', '100 dibaca Hyaku.'),
(@quiz_id, 'drag_drop', 'Pasangkan angka dasar berikut ke bahasa Jepang!', '1|いち (Ichi)', '2|に (Ni)', '3|さん (San)', '4|よん (Yon)', NULL, NULL),
(@quiz_id, 'drag_drop', 'Pasangkan angka 5-8 berikut ke bahasa Jepang!', '5|ご (Go)', '6|ろく (Roku)', '7|なな (Nana)', '8|はち (Hachi)', NULL, NULL),
(@quiz_id, 'drag_drop', 'Pasangkan angka puluhan berikut dengan benar!', '10|じゅう (Juu)', '20|にじゅう (Ni-juu)', '30|さんじゅう (San-juu)', '50|ごじゅう (Go-juu)', NULL, NULL),
(@quiz_id, 'drag_drop', 'Pasangkan angka belasan berikut dengan benar!', '11|じゅういち (Juu-ichi)', '12|じゅうに (Juu-ni)', '15|じゅうご (Juu-go)', '19|じゅうきゅう (Juu-kyuu)', NULL, NULL),
(@quiz_id, 'drag_drop', 'Pasangkan angka acak berikut dengan Romaji-nya!', '45|Yon-juu-go', '72|Nana-juu-ni', '99|Kyuu-juu-kyuu', '100|Hyaku', NULL, NULL);


-- ==============================================================
-- KUIS 4: PERKENALAN (JIKOSHOUKAI)
-- ==============================================================
INSERT INTO quizzes (material_id, title, description, xp_reward, passing_score, created_at)
VALUES (IFNULL((SELECT id FROM materials WHERE title LIKE '%Perkenalan%' OR title LIKE '%Jikoshoukai%' LIMIT 1), 1), 'Evaluasi Perkenalan Diri', 'Uji pemahaman urutan dan kosakata perkenalan diri.', 120, 70, NOW());
SET @quiz_id = LAST_INSERT_ID();

INSERT INTO questions (quiz_id, type, question_text, option_a, option_b, option_c, option_d, correct_answer, explanation) VALUES
(@quiz_id, 'multiple_choice', 'Kalimat pembuka yang hanya diucapkan pertama kali saat berkenalan adalah?', 'Hajimemashite', 'Sayounara', 'Arigatou', 'Sumimasen', 'a', 'Hajimemashite berarti Perkenalkan / Senang bertemu dengan Anda untuk pertama kali.'),
(@quiz_id, 'multiple_choice', 'Kata ganti "Saya" dalam bahasa Jepang adalah?', 'Anata', 'Watashi', 'Kare', 'Kanojo', 'b', 'Watashi berarti Saya.'),
(@quiz_id, 'multiple_choice', 'Untuk menyatakan asal negara "Saya berasal dari Indonesia", kita menggunakan?', 'Indoneshia desu', 'Indoneshia ni ikimasu', 'Indoneshia kara kimashita', 'Indoneshia wa doko desu ka', 'c', 'Kara kimashita berarti "berasal dari".'),
(@quiz_id, 'multiple_choice', 'Akhiran kalimat "desu" (です) berfungsi untuk?', 'Menunjukkan waktu', 'Menunjukkan kesopanan/penegas', 'Menunjukkan arah', 'Menanyakan sesuatu', 'b', 'Desu berfungsi untuk memperhalus/memberi kesan sopan pada akhir kalimat positif.'),
(@quiz_id, 'multiple_choice', 'Kalimat penutup "Yoroshiku onegaishimasu" memiliki arti?', 'Terima kasih banyak', 'Maafkan saya', 'Mohon bimbingannya / Senang berkenalan dengan Anda', 'Sampai jumpa besok', 'c', 'Yoroshiku onegaishimasu digunakan sebagai penutup perkenalan.'),
(@quiz_id, 'drag_drop', 'Cocokkan tahapan perkenalan diri berikut!', 'Pembuka|Hajimemashite', 'Nama|Watashi wa ... desu', 'Asal|... kara kimashita', 'Penutup|Yoroshiku onegaishimasu', NULL, NULL),
(@quiz_id, 'drag_drop', 'Pasangkan kosa kata perkenalan berikut dengan Hiragananya!', 'Hajimemashite|はじめまして', 'Watashi|わたし', 'Desu|です', 'Kara kimashita|から きました', NULL, NULL),
(@quiz_id, 'drag_drop', 'Pasangkan kosa kata bahasa Indonesia dengan bahasa Jepangnya!', 'Perkenalkan|Hajimemashite', 'Saya|Watashi', 'Berasal dari|Kara kimashita', 'Mohon bimbingan|Yoroshiku onegaishimasu', NULL, NULL),
(@quiz_id, 'drag_drop', 'Susun urutan kalimat perkenalan yang benar! (Pasangkan Urutan 1-4 ke Kalimat)', 'Urutan 1|Hajimemashite', 'Urutan 2|Watashi wa Budi desu', 'Urutan 3|Indoneshia kara kimashita', 'Urutan 4|Yoroshiku onegaishimasu', NULL, NULL),
(@quiz_id, 'drag_drop', 'Pasangkan elemen kalimat berikut agar menjadi kalimat sempurna!', 'Watashi wa|Tari desu', 'Jakaruta kara|kimashita', 'Yoroshiku|onegaishimasu', 'Hajime|mashite', NULL, NULL);


-- ==============================================================
-- KUIS 5: PARTIKEL (JOSHI)
-- ==============================================================
INSERT INTO quizzes (material_id, title, description, xp_reward, passing_score, created_at)
VALUES (IFNULL((SELECT id FROM materials WHERE title LIKE '%Partikel%' OR title LIKE '%Joshi%' LIMIT 1), 1), 'Evaluasi Pemakaian Partikel Dasar', 'Uji kemampuan Anda menempatkan partikel Wa, O, Ni, De, No, Ka.', 150, 70, NOW());
SET @quiz_id = LAST_INSERT_ID();

INSERT INTO questions (quiz_id, type, question_text, option_a, option_b, option_c, option_d, correct_answer, explanation) VALUES
(@quiz_id, 'multiple_choice', 'Partikel yang berfungsi menandai Topik atau Subjek dalam kalimat adalah?', 'Partikel WA', 'Partikel O', 'Partikel NI', 'Partikel NO', 'a', 'Partikel WA menandai subjek.'),
(@quiz_id, 'multiple_choice', 'Untuk kalimat "Makan roti" (Pan ... tabemasu), partikel yang tepat adalah?', 'WA', 'O (を)', 'NI', 'DE', 'b', 'Partikel O (を) menandai objek langsung dari kata kerja.'),
(@quiz_id, 'multiple_choice', 'Partikel NO (の) memiliki fungsi utama untuk?', 'Menunjukkan tujuan', 'Menunjukkan subjek', 'Menyatakan kepemilikan', 'Membuat kalimat tanya', 'c', 'Partikel NO berfungsi seperti "milik". Contoh: Watashi no hon (Buku milik saya).'),
(@quiz_id, 'multiple_choice', 'Partikel yang ditambahkan di akhir kalimat untuk mengubahnya menjadi kalimat tanya adalah?', 'WA', 'O', 'NI', 'KA', 'd', 'Partikel KA berfungsi seperti tanda tanya (?).'),
(@quiz_id, 'multiple_choice', 'Kalimat "Pergi dengan kereta" (Densha ... ikimasu). Partikel yang tepat untuk "dengan/menggunakan" alat adalah?', 'DE', 'NI', 'WA', 'NO', 'a', 'Partikel DE menunjukkan alat atau cara.'),
(@quiz_id, 'drag_drop', 'Pasangkan fungsi partikel dasar berikut!', 'Partikel WA (は)|Subjek / Topik', 'Partikel O (を)|Objek Langsung', 'Partikel NO (の)|Kepemilikan', 'Partikel KA (か)|Tanya / ?', NULL, NULL),
(@quiz_id, 'drag_drop', 'Pasangkan partikel keterangan tempat/waktu berikut!', 'Partikel NI (に)|Tujuan (Ke) / Waktu', 'Partikel DE (で)|Tempat Terjadinya Aksi (Di)', 'Partikel WA (は)|Topik Utama', 'Partikel NO (の)|Penyambung Noun', NULL, NULL),
(@quiz_id, 'drag_drop', 'Lengkapi bagian rumpang pada kalimat berikut dengan partikel yang tepat!', 'Watashi (...) gakusei desu.|wa', 'Pan (...) tabemasu.|o (を)', 'Watashi (...) hon.|no', 'Gakkou (...) ikimasu.|ni', NULL, NULL),
(@quiz_id, 'drag_drop', 'Pasangkan huruf partikel dengan Romajinya!', 'は|WA', 'を|O', 'の|NO', 'で|DE', NULL, NULL),
(@quiz_id, 'drag_drop', 'Tentukan partikel untuk kondisi kalimat berikut!', 'Kalimat Bertanya|Partikel KA', 'Menggunakan Alat Kendaraan|Partikel DE', 'Arah Tujuan Pergi|Partikel NI', 'Buku (Milik) Saya|Partikel NO', NULL, NULL);


-- ==============================================================
-- KUIS 6: KATA TUNJUK (KO-SO-A-DO)
-- ==============================================================
INSERT INTO quizzes (material_id, title, description, xp_reward, passing_score, created_at)
VALUES (IFNULL((SELECT id FROM materials WHERE title LIKE '%Kata Tunjuk%' OR title LIKE '%Ko-So-A-Do%' LIMIT 1), 1), 'Evaluasi Kata Tunjuk (Ko-So-A-Do)', 'Uji kemampuan menunjuk benda, tempat, dan arah.', 120, 70, NOW());
SET @quiz_id = LAST_INSERT_ID();

INSERT INTO questions (quiz_id, type, question_text, option_a, option_b, option_c, option_d, correct_answer, explanation) VALUES
(@quiz_id, 'multiple_choice', 'Kata tunjuk untuk benda yang berada di dekat pembicara ("Ini") adalah?', 'Sore', 'Kore', 'Are', 'Dore', 'b', 'Kore berarti "Ini" (dekat pembicara).'),
(@quiz_id, 'multiple_choice', 'Kata tunjuk tempat untuk menyatakan "Di sana (jauh)" adalah?', 'Koko', 'Soko', 'Asoko', 'Doko', 'c', 'Asoko berarti di sana jauh.'),
(@quiz_id, 'multiple_choice', 'Apa perbedaan Kore/Sore/Are dengan Kono/Sono/Ano?', 'Kore untuk tempat, Kono untuk benda', 'Kore berdiri sendiri, Kono harus diikuti kata benda', 'Kore harus diikuti kata benda, Kono berdiri sendiri', 'Kore lebih sopan dari Kono', 'b', 'Kore berdiri sendiri (Kore wa...), sedangkan Kono menempel benda (Kono hon...).'),
(@quiz_id, 'multiple_choice', '"Buku ini", bahasa Jepangnya yang tepat adalah?', 'Kore hon', 'Kore no hon', 'Kono hon', 'Koko hon', 'c', 'Kono harus diikuti kata benda langsung, Kono hon = Buku ini.'),
(@quiz_id, 'multiple_choice', 'Kata tunjuk yang juga berfungsi ganda sebagai penunjuk arah dan kata ganti orang yang sopan (Orang ini / Beliau) adalah?', 'Kore', 'Koko', 'Kochira', 'Kono', 'c', 'Kochira menunjuk arah sebelah sini, atau orang ini secara sopan.'),
(@quiz_id, 'drag_drop', 'Pasangkan Kata Tunjuk Benda berikut!', 'Kore (これ)|Ini', 'Sore (それ)|Itu', 'Are (あれ)|Itu Jauh', 'Dore (どれ)|Yang Mana?', NULL, NULL),
(@quiz_id, 'drag_drop', 'Pasangkan Kata Tunjuk Tempat berikut!', 'Koko (ここ)|Di sini', 'Soko (そこ)|Di situ', 'Asoko (あそこ)|Di sana', 'Doko (どこ)|Di mana?', NULL, NULL),
(@quiz_id, 'drag_drop', 'Pasangkan Kata Tunjuk Arah/Sopan berikut!', 'Kochira|Sebelah Sini / Orang Ini', 'Sochira|Sebelah Situ / Orang Itu', 'Achira|Sebelah Sana / Orang Jauh', 'Dochira|Sebelah Mana / Siapa?', NULL, NULL),
(@quiz_id, 'drag_drop', 'Cocokkan awal pola Ko-So-A-Do dengan posisinya!', 'Awalan Ko-|Dekat Pembicara', 'Awalan So-|Dekat Lawan Bicara', 'Awalan A-|Jauh dari Keduanya', 'Awalan Do-|Kata Tanya', NULL, NULL),
(@quiz_id, 'drag_drop', 'Terjemahkan frasa benda berikut!', 'Kono hon|Buku ini', 'Sono hon|Buku itu', 'Ano hon|Buku itu (jauh)', 'Dono hon|Buku yang mana?', NULL, NULL);

-- SELESAI --
