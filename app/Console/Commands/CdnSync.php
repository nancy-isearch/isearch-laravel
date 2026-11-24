<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use League\MimeTypeDetection\ExtensionMimeTypeDetector;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class CdnSync extends Command
{
    protected $signature = 'cdn:sync
                            {--only=* : Limit to some of config(cdn.paths), e.g. --only=storage}
                            {--force : Re-upload everything, ignoring the manifest}
                            {--dry-run : Only list what would be uploaded}';

    protected $description = 'Upload css/js/images from public/ to the CDN bucket (only new or changed files)';

    public function handle(): int
    {
        if (! config('cdn.enabled')) {
            $this->error('CDN is off: set ASSET_URL and AWS_BUCKET in .env first.');
            return self::FAILURE;
        }

        $paths = $this->option('only') ?: config('cdn.paths');
        $prefix = config('cdn.prefix');
        $manifestFile = config('cdn.manifest');
        $manifest = (! $this->option('force') && is_file($manifestFile))
            ? (json_decode(file_get_contents($manifestFile), true) ?: [])
            : [];

        $disk = Storage::disk(config('cdn.disk'));
        $mime = new ExtensionMimeTypeDetector();
        $uploaded = $skipped = $failed = 0;

        foreach ($this->files($paths) as $relative => $absolute) {
            $key = ltrim($prefix . '/' . $relative, '/');
            $signature = filesize($absolute) . '-' . filemtime($absolute);

            if (($manifest[$key] ?? null) === $signature) {
                $skipped++;
                continue;
            }

            if ($this->option('dry-run')) {
                $this->line($key);
                $uploaded++;
                continue;
            }

            $stream = fopen($absolute, 'rb');
            try {
                $ok = $disk->writeStream($key, $stream, [
                    'ContentType' => $mime->detectMimeTypeFromPath($absolute) ?? 'application/octet-stream',
                    'CacheControl' => config('cdn.cache_control'),
                ]);
                if ($ok === false) {
                    throw new \RuntimeException('upload rejected by S3');
                }
                $manifest[$key] = $signature;
                $uploaded++;
                $this->line("  uploaded  {$key}", null, 'v');
            } catch (\Throwable $e) {
                $failed++;
                $this->error("  failed    {$key}: " . $e->getMessage());
                if ($failed >= 3 && $uploaded === 0) {
                    $this->error('Stopping - check AWS keys / bucket permissions.');
                    break;
                }
            } finally {
                if (is_resource($stream)) {
                    fclose($stream);
                }
            }
        }

        if (! $this->option('dry-run')) {
            file_put_contents($manifestFile, json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        }

        $label = $this->option("dry-run") ? "Would upload" : "Uploaded";
        $this->info("{$label}: {$uploaded}, unchanged: {$skipped}, failed: {$failed}");

        return $failed ? self::FAILURE : self::SUCCESS;
    }

    /**
     * @return iterable<string, string> "assets/css/x.css" => absolute path
     */
    private function files(array $paths): iterable
    {
        $extensions = config('cdn.extensions');

        foreach ($paths as $path) {
            $root = public_path($path);

            if (is_file($root)) {
                yield $path => $root;
                continue;
            }
            if (! is_dir($root)) {
                continue;
            }

            $iterator = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($root, RecursiveDirectoryIterator::SKIP_DOTS | RecursiveDirectoryIterator::FOLLOW_SYMLINKS)
            );

            foreach ($iterator as $file) {
                if (! $file->isFile() || ! in_array(strtolower($file->getExtension()), $extensions, true)) {
                    continue;
                }

                $inside = str_replace('\\', '/', substr($file->getPathname(), strlen($root) + 1));
                yield $path . '/' . $inside => $file->getPathname();
            }
        }
    }
}
