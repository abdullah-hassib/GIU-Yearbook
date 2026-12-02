<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;

class CloudinaryService
{
    private array $config;

    public function __construct()
    {
        $this->config = config('services.cloudinary');
    }

    public function upload(UploadedFile $file): array
    {
        $params = ['folder' => $this->config['folder'], 'timestamp' => time()];

        return Http::attach('file', fopen($file->getRealPath(), 'r'), $file->getClientOriginalName())
            ->post($this->endpoint('image/upload'), $this->sign($params))
            ->throw()
            ->json();
    }

    public function delete(string $publicId): bool
    {
        $params = ['public_id' => $publicId, 'timestamp' => time()];

        return Http::asForm()
            ->post($this->endpoint('image/destroy'), $this->sign($params))
            ->successful();
    }

    private function endpoint(string $action): string
    {
        return "https://api.cloudinary.com/v1_1/{$this->config['cloud_name']}/{$action}";
    }

    private function sign(array $params): array
    {
        ksort($params);
        $toSign = urldecode(http_build_query($params));

        return $params + [
            'api_key' => $this->config['api_key'],
            'signature' => sha1($toSign . $this->config['api_secret']),
        ];
    }
}
