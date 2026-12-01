<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('netlify:export', function () {
    $pages = [
        ['name' => 'home', 'path' => '/', 'view' => 'pages.home', 'file' => 'index.html'],
        ['name' => 'about', 'path' => '/about', 'view' => 'pages.about', 'file' => 'about/index.html'],
        ['name' => 'services', 'path' => '/services', 'view' => 'pages.services', 'file' => 'services/index.html'],
        ['name' => 'contact', 'path' => '/contact', 'view' => 'pages.contact', 'file' => 'contact/index.html'],
        ['name' => 'track', 'path' => '/track', 'view' => 'pages.track', 'file' => 'track/index.html'],
        ['name' => 'thanks', 'path' => '/thanks', 'view' => 'pages.thanks', 'file' => 'thanks/index.html'],
    ];

    $outputDirectory = base_path('dist');
    $exportOrigin = 'https://netlify-export.invalid';

    if (dirname($outputDirectory) !== base_path() || is_link($outputDirectory)) {
        $this->error('The static output directory must be the project root dist folder.');

        return 1;
    }

    File::deleteDirectory($outputDirectory);
    File::ensureDirectoryExists($outputDirectory);
    URL::forceRootUrl($exportOrigin);

    foreach ($pages as $page) {
        $route = Route::getRoutes()->getByName($page['name']);
        $request = Request::create($exportOrigin.$page['path'], 'GET');
        $request->setRouteResolver(fn () => $route);
        app()->instance('request', $request);

        $html = str_replace($exportOrigin, '', View::make($page['view'])->render());
        $destination = $outputDirectory.DIRECTORY_SEPARATOR.$page['file'];

        File::ensureDirectoryExists(dirname($destination));
        File::put($destination, $html);
        $this->line('Exported '.$page['path']);
    }

    foreach (['css', 'js', 'images'] as $assetDirectory) {
        $source = public_path($assetDirectory);

        if (File::isDirectory($source)) {
            File::copyDirectory($source, $outputDirectory.DIRECTORY_SEPARATOR.$assetDirectory);
        }
    }

    foreach (['ep.jpg', 'favicon.ico', 'favicon.png', 'robots.txt'] as $assetFile) {
        $source = public_path($assetFile);

        if (File::exists($source)) {
            File::copy($source, $outputDirectory.DIRECTORY_SEPARATOR.$assetFile);
        }
    }

    $this->info('Static site is ready in dist/.');
})->purpose('Export the Blade pages and public assets as a Netlify-ready static site');
