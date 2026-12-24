<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class MediaStorageService
{
    public function upload(UploadedFile $file, string $folder): string
    {
        $extension = $file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg';
        $filename = Str::uuid()->toString().'.'.strtolower($extension);
        $relativePath = trim($folder, '/').'/'.$filename;

        if ($this->usesSupabase()) {
            return $this->uploadToSupabase($file, $relativePath);
        }

        Storage::disk('public')->putFileAs(trim($folder, '/'), $file, $filename);

        return $relativePath;
    }

    public function delete(?string $path): void
    {
        if (! $path) {
            return;
        }

        if ($this->isSupabasePublicUrl($path)) {
            $this->deleteFromSupabase($path);

            return;
        }

        if (! Str::startsWith($path, ['http://', 'https://', '/images/'])) {
            Storage::disk('public')->delete(ltrim($path, '/'));
        }
    }

    public static function url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }

    protected function usesSupabase(): bool
    {
        return config('media.driver', 'public') === 'supabase'
            && ! empty(config('media.supabase.url'))
            && ! empty(config('media.supabase.service_role_key'))
            && ! empty(config('media.supabase.bucket'));
    }

    protected function uploadToSupabase(UploadedFile $file, string $relativePath): string
    {
        $baseUrl = rtrim((string) config('media.supabase.url'), '/');
        $bucket = trim((string) config('media.supabase.bucket'), '/');
        $serviceKey = (string) config('media.supabase.service_role_key');

        $endpoint = "{$baseUrl}/storage/v1/object/{$bucket}/{$relativePath}";
        $mimeType = $file->getMimeType() ?: 'application/octet-stream';

        $response = Http::withHeaders([
            'Authorization' => "Bearer {$serviceKey}",
            'apikey' => $serviceKey,
            'x-upsert' => 'true',
        ])->withBody(
            file_get_contents($file->getRealPath()),
            $mimeType
        )->post($endpoint);

        if ($response->failed()) {
            throw new RuntimeException('Gagal mengunggah media ke Supabase Storage: '.$response->body());
        }

        return "{$baseUrl}/storage/v1/object/public/{$bucket}/{$relativePath}";
    }

    protected function isSupabasePublicUrl(string $path): bool
    {
        $baseUrl = rtrim((string) config('media.supabase.url', ''), '/');

        return $baseUrl !== '' && Str::startsWith($path, "{$baseUrl}/storage/v1/object/public/");
    }

    protected function deleteFromSupabase(string $publicUrl): void
    {
        $baseUrl = rtrim((string) config('media.supabase.url'), '/');
        $bucket = trim((string) config('media.supabase.bucket'), '/');
        $serviceKey = (string) config('media.supabase.service_role_key');

        $prefix = "{$baseUrl}/storage/v1/object/public/{$bucket}/";
        if (! Str::startsWith($publicUrl, $prefix)) {
            return;
        }

        $relativePath = Str::after($publicUrl, $prefix);

        Http::withHeaders([
            'Authorization' => "Bearer {$serviceKey}",
            'apikey' => $serviceKey,
        ])->delete("{$baseUrl}/storage/v1/object/{$bucket}/{$relativePath}");
    }
}
