<?php
// Kredensial dibaca dari environment agar tidak ikut ke repositori
define('DB_DSN',  'mysql:host='.(getenv('DB_HOST')?:'127.0.0.1').';dbname=db_kepegawaian;charset=utf8mb4');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
