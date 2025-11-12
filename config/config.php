<?php
declare(strict_types=1);

/* defino o caminho do banco */
define('DB_PATH', __DIR__ . '/../data/database.sqlite');

/* defino o DSN do PDO */
define('DB_DSN', 'sqlite:' . DB_PATH);

/* garanto a pasta /data */
if (!is_dir(__DIR__ . '/../data')) {
    mkdir(__DIR__ . '/../data', 0775, true);
}

/* garanto o arquivo do banco */
if (!file_exists(DB_PATH)) {
    touch(DB_PATH);
}
