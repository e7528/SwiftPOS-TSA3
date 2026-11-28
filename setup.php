<?php
// Portable local setup; run after composer install. Existing records are preserved.
if (!is_file(__DIR__.'/vendor/autoload.php')) {
    fwrite(STDERR, "Run composer install first.\n"); exit(1);
}
if (!is_file(__DIR__.'/.env') && !copy(__DIR__.'/.env.example', __DIR__.'/.env')) {
    fwrite(STDERR, "Could not create .env. Check folder permissions.\n"); exit(1);
}
foreach (['bootstrap/cache', 'storage/app/private', 'storage/app/public', 'storage/framework/cache/data', 'storage/framework/sessions', 'storage/framework/views', 'storage/logs'] as $dir) {
    if (!is_dir(__DIR__.'/'.$dir) && !mkdir(__DIR__.'/'.$dir, 0775, true)) {
        fwrite(STDERR, "Could not create $dir.\n"); exit(1);
    }
}
if (!file_exists(__DIR__.'/database/database.sqlite') && !touch(__DIR__.'/database/database.sqlite')) {
    fwrite(STDERR, "Could not create the local SQLite database.\n"); exit(1);
}
function artisan(array $arguments): void {
    $command = escapeshellarg(PHP_BINARY).' '.escapeshellarg(__DIR__.'/artisan');
    foreach ($arguments as $argument) { $command .= ' '.escapeshellarg($argument); }
    passthru($command, $code);
    if ($code !== 0) { exit($code); }
}
chdir(__DIR__);
artisan(['config:clear']);
$environment = file_get_contents(__DIR__.'/.env');
if (!preg_match('/^APP_KEY=.+$/m', $environment)) {
    artisan(['key:generate', '--ansi']);
}
artisan(['migrate', '--seed', '--ansi']);
echo "\nSetup complete. Start the app: php artisan serve\n";
