<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\File;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Direct storage fallback route to serve uploaded media on live production 
| environments where symlinks might be disabled or broken.
|
*/
Route::get('storage/{path}', function (string $path) {
    $filePath = storage_path('app/public/' . $path);
    
    if (file_exists($filePath)) {
        $mime = File::mimeType($filePath) ?: 'application/octet-stream';
        return Response::file($filePath, [
            'Content-Type' => $mime,
            'Cache-Control' => 'public, max-age=31536000',
        ]);
    }
    
    abort(404);
})->where('path', '.*');

use App\Http\Controllers\Api\v1\AuthController;
use App\Http\Controllers\SeoController;

Route::get('/robots.txt', [SeoController::class, 'robots'])->name('seo.robots');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('seo.sitemap');

Route::post('/login', [AuthController::class, 'login']);
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/auth/reset-password', [AuthController::class, 'resetPassword']);

Route::get('{any}', [SeoController::class, 'spa'])
    ->name('login')
    ->where('any', '.*');
