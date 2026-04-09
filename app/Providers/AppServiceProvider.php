<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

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
        // Tambahkan kolom 'foto' ke tabel aspirasis jika belum ada
        $this->addFotoColumnToAspirasusTableIfNotExists();
        
        // Buat symbolic link untuk storage
        $this->createStorageLink();
    }

    /**
     * Buat symbolic link untuk storage
     */
    protected function createStorageLink(): void
    {
        try {
            $link = public_path('storage');
            $target = storage_path('app/public');
            
            if (!file_exists($link) && file_exists($target)) {
                @symlink($target, $link);
            }
            
            // Buat direktori aspirasi jika belum ada
            $aspirasiDir = storage_path('app/public/aspirasi');
            if (!file_exists($aspirasiDir)) {
                @mkdir($aspirasiDir, 0755, true);
            }
        } catch (\Exception $e) {
            \Log::debug('Storage link error: ' . $e->getMessage());
        }
    }

    /**
     * Tambahkan kolom foto ke tabel aspirasis
     */
    protected function addFotoColumnToAspirasusTableIfNotExists(): void
    {
        try {
            if (Schema::hasTable('aspirasis') && !Schema::hasColumn('aspirasis', 'foto')) {
                Schema::table('aspirasis', function ($table) {
                    $table->string('foto')->nullable()->after('ket');
                });
            }
        } catch (\Exception $e) {
            // Logging jika ada error
            \Log::debug('Migration check failed: ' . $e->getMessage());
        }
    }
}
