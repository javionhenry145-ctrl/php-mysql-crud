
<?php

define('DB_SERVER', getenv('DB_HOST') ?: 'mysql-33772f21-javionhenry145-c583.j.aivencloud.com');
define('DB_USERNAME', getenv('DB_USER') ?: 'avnadmin');
define('DB_PASSWORD', getenv('DB_PASSWORD') ?: '');
define('DB_NAME', getenv('DB_NAME') ?: 'defaultdb');
define('DB_PORT', getenv('DB_PORT') ?: '17974');

$link = mysqli_init();

mysqli_ssl_set($link, null, null, __DIR__ . '/ca.pem', null, null);

if (!mysqli_real_connect(
    $link,
    DB_SERVER,
    DB_USERNAME,
    DB_PASSWORD,
    DB_NAME,
    (int) DB_PORT,
    null,
    MYSQLI_CLIENT_SSL
)) {
    die("Database connection failed. Please check your settings.");
}

?>
git add config.php .gitignore
$caFile = file_exists('/etc/secrets/ca.pem')
    ? '/etc/secrets/ca.pem'
    : __DIR__ . '/ca.pem';

$link = mysqli_init();

mysqli_options($link, MYSQLI_OPT_SSL_VERIFY_SERVER_CERT, true);
mysqli_ssl_set($link, null, null, $caFile, null, null);