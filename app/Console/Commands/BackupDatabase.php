<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class BackupDatabase extends Command
{
    protected $signature = 'app:backup-db {--keep=14 : Cantidad máxima de respaldos a conservar}';
    protected $description = 'Genera un respaldo automático de la base de datos MySQL en storage/app/backups';

    public function handle(): int
    {
        $dbHost = config('database.connections.mysql.host', '127.0.0.1');
        $dbPort = config('database.connections.mysql.port', '3306');
        $dbName = config('database.connections.mysql.database');
        $dbUser = config('database.connections.mysql.username');
        $dbPass = config('database.connections.mysql.password');

        if (empty($dbName)) {
            $this->error('No se encontró el nombre de la base de datos en la configuración.');
            return self::FAILURE;
        }

        $backupDir = storage_path('app/backups');
        if (!File::exists($backupDir)) {
            File::makeDirectory($backupDir, 0755, true);
        }

        $filename = sprintf('%s_%s.sql', $dbName, now()->format('Y-m-d_H-i-s'));
        $outputPath = $backupDir . DIRECTORY_SEPARATOR . $filename;

        $mysqldump = $this->findMysqldump();
        if (!$mysqldump) {
            $this->error('No se encontró mysqldump en el sistema (PATH, XAMPP o Laragon).');
            return self::FAILURE;
        }

        $passArg = $dbPass !== '' && $dbPass !== null ? '--password=' . escapeshellarg($dbPass) : '';
        $cmd = sprintf(
            '"%s" --host=%s --port=%s --user=%s %s --single-transaction --routines --triggers %s > "%s" 2>&1',
            $mysqldump,
            escapeshellarg($dbHost),
            escapeshellarg($dbPort),
            escapeshellarg($dbUser),
            $passArg,
            escapeshellarg($dbName),
            $outputPath
        );

        exec($cmd, $output, $exitCode);

        if ($exitCode !== 0 || !File::exists($outputPath) || File::size($outputPath) === 0) {
            if (File::exists($outputPath)) {
                File::delete($outputPath);
            }
            $this->error('Error al generar el respaldo: ' . implode("\n", $output));
            return self::FAILURE;
        }

        $this->cleanOldBackups($backupDir, (int) $this->option('keep'));

        $sizeKb = round(File::size($outputPath) / 1024, 1);
        $this->info("Respaldo creado exitosamente: {$filename} ({$sizeKb} KB)");
        return self::SUCCESS;
    }

    protected function findMysqldump(): ?string
    {
        $candidates = [
            'mysqldump',
            'C:\\xampp\\mysql\\bin\\mysqldump.exe',
            'C:\\laragon\\bin\\mysql\\mysql-8.0.30-winx64\\bin\\mysqldump.exe',
            'C:\\Program Files\\MySQL\\MySQL Server 8.0\\bin\\mysqldump.exe',
        ];

        foreach ($candidates as $bin) {
            if ($bin === 'mysqldump') {
                exec('where mysqldump 2>NUL', $out, $code);
                if ($code === 0 && !empty($out[0])) {
                    return trim($out[0]);
                }
            } elseif (File::exists($bin)) {
                return $bin;
            }
        }

        return null;
    }

    protected function cleanOldBackups(string $dir, int $keep): void
    {
        if ($keep <= 0) {
            return;
        }

        $files = collect(File::files($dir))
            ->filter(fn($f) => $f->getExtension() === 'sql')
            ->sortByDesc(fn($f) => $f->getMTime())
            ->values();

        if ($files->count() > $keep) {
            $files->slice($keep)->each(fn($f) => File::delete($f->getPathname()));
        }
    }
}
