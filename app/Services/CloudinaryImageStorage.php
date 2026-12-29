<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class CloudinaryImageStorage
{
    public function upload(UploadedFile $file): string
    {
        [$cloudName, $apiKey, $apiSecret] = $this->credentials();
        $timestamp = time();
        $publicId = 'siko-menu/'.Str::uuid();
        $parameters = [
            'public_id' => $publicId,
            'timestamp' => $timestamp,
        ];

        $response = Http::attach(
            'file',
            fopen($file->getRealPath(), 'r'),
            $file->getClientOriginalName()
        )->post("https://api.cloudinary.com/v1_1/{$cloudName}/image/upload", [
            ...$parameters,
            'api_key' => $apiKey,
            'signature' => $this->signature($parameters, $apiSecret),
        ]);

        $response->throw();

        $uploadedPublicId = $response->json('public_id');

        if (! is_string($uploadedPublicId) || $uploadedPublicId === '') {
            throw new RuntimeException('Cloudinary tidak mengembalikan public_id gambar.');
        }

        return 'cloudinary:'.$uploadedPublicId;
    }

    public function delete(?string $imagePath): void
    {
        if (! $imagePath || ! str_starts_with($imagePath, 'cloudinary:')) {
            return;
        }

        [$cloudName, $apiKey, $apiSecret] = $this->credentials();
        $parameters = [
            'public_id' => substr($imagePath, strlen('cloudinary:')),
            'timestamp' => time(),
        ];

        Http::asForm()
            ->post("https://api.cloudinary.com/v1_1/{$cloudName}/image/destroy", [
                ...$parameters,
                'api_key' => $apiKey,
                'signature' => $this->signature($parameters, $apiSecret),
            ])
            ->throw();
    }

    private function credentials(): array
    {
        $url = config('services.cloudinary.url');

        if (is_string($url) && $url !== '') {
            $parts = parse_url($url);

            $cloudName = $parts['host'] ?? null;
            $apiKey = $parts['user'] ?? null;
            $apiSecret = $parts['pass'] ?? null;
        } else {
            $cloudName = config('services.cloudinary.cloud_name');
            $apiKey = config('services.cloudinary.api_key');
            $apiSecret = config('services.cloudinary.api_secret');
        }

        if (! $cloudName || ! $apiKey || ! $apiSecret) {
            throw new RuntimeException('Konfigurasi Cloudinary belum lengkap. Periksa CLOUDINARY_URL atau CLOUDINARY_CLOUD_NAME, CLOUDINARY_API_KEY, dan CLOUDINARY_API_SECRET.');
        }

        return [$cloudName, $apiKey, $apiSecret];
    }

    private function signature(array $parameters, string $apiSecret): string
    {
        ksort($parameters);

        $payload = collect($parameters)
            ->map(fn ($value, $key) => "{$key}={$value}")
            ->implode('&');

        return sha1($payload.$apiSecret);
    }
}
