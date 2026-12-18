<?php



if (PHP_SAPI !== 'cli') {
    exit(1);
}


umask(0077);
$target = __DIR__.'/KawalSPJ';
$archive = __DIR__.'/KawalSPJ.zip';
try {
    if (file_exists($target) || is_link($target)) {
        throw new RuntimeException('Folder KawalSPJ sudah ada. Gunakan folder baru.');
    }
    if (! is_file($archive) || ! hash_equals('__BACKUP_DIGEST__', hash_file('sha256', $archive))) {
        throw new RuntimeException('Salinan tidak lengkap atau rusak. Gunakan salinan lain.');
    }
    $zip = new ZipArchive;
    if ($zip->open($archive, ZipArchive::CHECKCONS) !== true) {
        throw new RuntimeException('ZIP rusak.');
    }
    for ($i = 0; $i < $zip->numFiles; $i++) {
        $name = $zip->getNameIndex($i);
        if (str_starts_with($name, '/') || str_contains($name, '\\') || str_contains($name, ':') || in_array('..', explode('/', $name), true)) {
            throw new RuntimeException('Jalur berkas tidak aman.');
        }
    }
    if (! mkdir($target, 0700) || ! $zip->extractTo($target)) {
        throw new RuntimeException('Ekstraksi gagal. Gunakan folder baru untuk mencoba lagi.');
    }
    $zip->close();
    foreach (['bootstrap/cache', 'storage/framework/cache/data', 'storage/framework/sessions', 'storage/framework/views', 'storage/logs', 'storage/app/private', 'storage/app/public'] as $path) {
        if (! is_dir("$target/$path") && ! mkdir("$target/$path", 0700, true)) {
            throw new RuntimeException('Folder tidak dapat dibuat.');
        }
    }
    $sqlite = is_file("$target/database/database.sqlite");
    $env = file_get_contents("$target/.env");
    $env = preg_replace('/^(?:APP_URL|APP_DEBUG|DB_[A-Z_]+|ASSET_URL|SESSION_DOMAIN|SESSION_SECURE_COOKIE|CACHE_STORE|QUEUE_CONNECTION|SESSION_DRIVER|MAIL_MAILER)=.*$/m', '', $env);
    $env .= "\nAPP_URL=http://127.0.0.1:8877\nAPP_DEBUG=false\nSESSION_DRIVER=database\nCACHE_STORE=file\nQUEUE_CONNECTION=database\nMAIL_MAILER=log\n";
    $env .= $sqlite ? "DB_CONNECTION=sqlite\n" : "DB_CONNECTION=mysql\nDB_DATABASE=kawalspj_baru\nDB_USERNAME=ISI_USER_BARU\nDB_PASSWORD=\n";
    if (file_put_contents("$target/.env", $env) !== strlen($env)) {
        throw new RuntimeException('Gagal menyiapkan konfigurasi.');
    }
    if ($sqlite) {
        $db = new PDO("sqlite:$target/database/database.sqlite");
        if ($db->query('PRAGMA integrity_check')->fetchColumn() !== 'ok') {
            throw new RuntimeException('Database rusak.');
        }
        echo "Database SQLite terverifikasi.\n";
    } else {
        echo "Impor database/restore.sql ke database kosong sesuai PETUNJUK.txt sebelum menjalankan aplikasi.\n";
    }
    echo "Berkas berhasil dipulihkan. Baca PETUNJUK.txt untuk menjalankan KawalSPJ.\n";
} catch (Throwable $e) {
    fwrite(STDERR, 'Pemulihan gagal: '.$e->getMessage()."\n");
    $failed = true;
}
exit(isset($failed) ? 1 : 0);
