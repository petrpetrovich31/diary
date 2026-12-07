<?php

namespace App\Console\Commands;

use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use JetBrains\PhpStorm\NoReturn;
use PetrPetrovich\Telegram\Services\TelegramService;

class VersionCheckerCommand extends Command
{
    protected $signature = 'versions:sync';

    protected $description = 'Sync versions';

    private string $filePath = 'public/versions.txt';

    /**
     * @throws GuzzleException
     */
    #[NoReturn] public function handle()
    {
        if (file_exists($this->filePath)) {
            $versions = file_get_contents($this->filePath);
        } else {
            $versions = null;
        }

        $service = new TelegramService(config('services.telegram.bot-birthdays.token'), config('services.telegram.bot-birthdays.chat'));

        if ($versions !== null) {
            $versions = json_decode($versions, true);
        } else {
            $versions = [];
        }

        $response = Http::get('https://endoflife.date/api/php/8.5.json');
        $version = $response->json()['latest'] ?? null;

        if ($version !== null && (!isset($versions['php']) || $versions['php'] !== $version)) {
            $versions['php'] = $version;
            $service->sendMessage('PHP: ' . $version);
            $this->info('PHP: ' . $version);
        }

        $response = Http::get('https://endoflife.date/api/postgresql/19.json');
        $version = $response->json()['latest'] ?? null;

        if ($version !== null && (!isset($versions['postgresql']) || $versions['postgresql'] !== $version)) {
            $versions['postgresql'] = $version;
            $service->sendMessage('Postgresql: ' . $version);
            $this->info('Postgresql: ' . $version);
        }

        $response = Http::get('https://endoflife.date/api/redis.json');
        $version = $response->json()[0]['latest'] ?? null;

        if ($version !== null && (!isset($versions['redis']) || $versions['redis'] !== $version)) {
            $versions['redis'] = $version;
            $service->sendMessage('Redis: ' . $version);
            $this->info('Redis: ' . $version);
        }

        $response = Http::get('https://endoflife.date/api/nginx/1.30.json');
        $version = $response->json()['latest'] ?? null;

        if ($version !== null && (!isset($versions['nginx']) || $versions['nginx'] !== $version)) {
            $versions['nginx'] = $version;
            $service->sendMessage('Nginx: ' . $version);
            $this->info('Nginx: ' . $version);
        }

        $response = Http::get('https://endoflife.date/api/keycloak.json');
        $version = $response->json()[0]['latest'] ?? null;

        if ($version !== null && (!isset($versions['keycloak']) || $versions['keycloak'] !== $version)) {
            $versions['keycloak'] = $version;
            $service->sendMessage('Keycloak: ' . $version);
            $this->info('Keycloak: ' . $version);
        }

        $response = Http::get('https://endoflife.date/api/laravel/13.json');
        $version = $response->json()['latest'] ?? null;

        if ($version !== null && (!isset($versions['laravel']) || $versions['laravel'] !== $version)) {
            $versions['laravel'] = $version;
            $service->sendMessage('Laravel: ' . $version);
            $this->info('Laravel: ' . $version);
        }

        file_put_contents($this->filePath, json_encode($versions));

        $this->info('Command finished!');
    }
}
