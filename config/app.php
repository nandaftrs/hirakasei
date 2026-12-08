<?php
// config/app.php

session_start();

require_once __DIR__ . '/constants.php';
require_once __DIR__ . '/database.php';
// require_once __DIR__ . '/../functions/helper.php';
// require_once __DIR__ . '/../functions/auth.php';

// Set timezone
date_default_timezone_set('Asia/Jakarta');

// Connect to DB
$db = getDB();
