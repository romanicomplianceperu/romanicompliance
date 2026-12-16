<?php

namespace App\Providers;

use Illuminate\Support\Carbon;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Carbon::setLocale(config('app.locale'));

        // Disco S3 ligero (sin el SDK de AWS, que pesa más de 1 GB): se usa en Vercel con un bucket S3/R2.
        \Illuminate\Support\Facades\Storage::extend('async-s3', function ($app, array $config) {
            $client = new \AsyncAws\S3\S3Client(array_filter([
                'accessKeyId' => $config['key'] ?? null,
                'accessKeySecret' => $config['secret'] ?? null,
                'region' => $config['region'] ?? 'auto',
                'endpoint' => $config['endpoint'] ?? null,
                'pathStyleEndpoint' => (bool) ($config['use_path_style_endpoint'] ?? true),
            ], fn ($v) => $v !== null));
            $adapter = new \League\Flysystem\AsyncAwsS3\AsyncAwsS3Adapter($client, $config['bucket'], $config['root'] ?? '');

            return new \Illuminate\Filesystem\FilesystemAdapter(new \League\Flysystem\Filesystem($adapter, $config), $adapter, $config);
        });

        // Publica los artículos incluidos en el código la primera vez que se visita el sitio.
        if (! $this->app->runningInConsole()) {
            $this->app->booted(function () {
                \App\Support\BundledArticles::ensure();
                \App\Support\BundledSeeders::ensure();
                \App\Support\BundledCourses::ensure();
            });
        }
    }
}
