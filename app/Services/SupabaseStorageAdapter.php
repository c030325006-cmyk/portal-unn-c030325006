<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use League\Flysystem\Config;
use League\Flysystem\FileAttributes;
use League\Flysystem\FilesystemAdapter;
use League\Flysystem\UnableToDeleteFile;
use League\Flysystem\UnableToReadFile;
use League\Flysystem\UnableToWriteFile;

class SupabaseStorageAdapter implements FilesystemAdapter
{
    private string $baseUrl;

    public function __construct(
        string $supabaseUrl,
        private readonly string $serviceKey,
        private readonly string $bucket,
    ) {
        $this->baseUrl = rtrim($supabaseUrl, '/');
    }

    public function fileExists(string $path): bool
    {
        $response = $this->client()->head($this->publicUrl($path));

        return $response->successful();
    }

    public function directoryExists(string $path): bool
    {
        return true;
    }

    public function write(string $path, string $contents, Config $config): void
    {
        $mime = $this->detectMimeType($path, $contents);
        $cleanPath = ltrim($path, '/');

        $response = $this->client(['x-upsert' => 'true'])
            ->withBody($contents, $mime)
            ->post("{$this->baseUrl}/storage/v1/object/{$this->bucket}/{$cleanPath}");

        if (! $response->successful()) {
            throw UnableToWriteFile::atLocation($path, $response->body());
        }
    }

    public function writeStream(string $path, $contents, Config $config): void
    {
        $bytes = stream_get_contents($contents);
        if ($bytes === false) {
            throw UnableToWriteFile::atLocation($path, 'Gagal membaca stream berkas unggahan.');
        }

        $this->write($path, $bytes, $config);
    }

    public function read(string $path): string
    {
        $cleanPath = ltrim($path, '/');
        $response = $this->client()
            ->get("{$this->baseUrl}/storage/v1/object/{$this->bucket}/{$cleanPath}");

        if (! $response->successful()) {
            throw UnableToReadFile::fromLocation($path, $response->body());
        }

        return $response->body();
    }

    public function readStream(string $path)
    {
        $body = $this->read($path);
        $stream = fopen('php://temp', 'r+b');
        fwrite($stream, $body);
        rewind($stream);

        return $stream;
    }

    public function delete(string $path): void
    {
        $cleanPath = ltrim($path, '/');
        $response = $this->client()
            ->delete("{$this->baseUrl}/storage/v1/object/{$this->bucket}/{$cleanPath}");

        if (! $response->successful() && $response->status() !== 404) {
            throw UnableToDeleteFile::atLocation($path, $response->body());
        }
    }

    public function deleteDirectory(string $path): void
    {
        // Not required for single-object uploads
    }

    public function createDirectory(string $path, Config $config): void
    {
        // Supabase Storage creates virtual prefixes automatically on object upload
    }

    public function setVisibility(string $path, string $visibility): void
    {
        // Controlled at Supabase bucket level
    }

    public function visibility(string $path): FileAttributes
    {
        return new FileAttributes($path, null, 'public');
    }

    public function mimeType(string $path): FileAttributes
    {
        return new FileAttributes($path, null, null, null, $this->detectMimeType($path, ''));
    }

    public function lastModified(string $path): FileAttributes
    {
        return new FileAttributes($path, null, null, time());
    }

    public function fileSize(string $path): FileAttributes
    {
        return new FileAttributes($path, strlen($this->read($path)));
    }

    public function listContents(string $path, bool $deep): iterable
    {
        return [];
    }

    public function move(string $source, string $destination, Config $config): void
    {
        $this->copy($source, $destination, $config);
        $this->delete($source);
    }

    public function copy(string $source, string $destination, Config $config): void
    {
        $this->write($destination, $this->read($source), $config);
    }

    public function getUrl(string $path): string
    {
        return $this->publicUrl($path);
    }

    private function publicUrl(string $path): string
    {
        $cleanPath = ltrim($path, '/');

        return "{$this->baseUrl}/storage/v1/object/public/{$this->bucket}/{$cleanPath}";
    }

    /**
     * @param  array<string, string>  $extraHeaders
     */
    private function client(array $extraHeaders = []): PendingRequest
    {
        $request = Http::withHeaders(array_merge([
            'Authorization' => "Bearer {$this->serviceKey}",
            'apikey' => $this->serviceKey,
        ], $extraHeaders));

        $winCaBundle = 'C:/Program Files/Git/mingw64/etc/ssl/certs/ca-bundle.crt';
        if (PHP_OS_FAMILY === 'Windows' && ! ini_get('curl.cainfo') && is_file($winCaBundle)) {
            $request = $request->withOptions(['verify' => $winCaBundle]);
        }

        return $request;
    }

    private function detectMimeType(string $path, string $contents): string
    {
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        return match ($ext) {
            'png' => 'image/png',
            'jpg', 'jpeg' => 'image/jpeg',
            'webp' => 'image/webp',
            'svg' => 'image/svg+xml',
            'pdf' => 'application/pdf',
            default => $contents !== '' ? ((new \finfo(FILEINFO_MIME_TYPE))->buffer($contents) ?: 'application/octet-stream') : 'application/octet-stream',
        };
    }
}
