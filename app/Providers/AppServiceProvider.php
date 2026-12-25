<?php

namespace App\Providers;

use App\Models\CampusProfile;
use App\Services\SupabaseStorageAdapter;
use Carbon\Carbon;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use League\Flysystem\Filesystem;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Carbon::setLocale('id');
        Paginator::useTailwind();

        Storage::extend('supabase', function ($app, array $config): FilesystemAdapter {
            $adapter = new SupabaseStorageAdapter(
                (string) ($config['url'] ?? ''),
                (string) ($config['key'] ?? ''),
                (string) ($config['bucket'] ?? 'portal-unn'),
            );

            return new FilesystemAdapter(new Filesystem($adapter, $config), $adapter, $config);
        });

        View::composer('layouts.public', function ($view): void {
            $contacts = collect();
            $systemLinks = collect();

            try {
                if (Schema::hasTable('campus_profiles')) {
                    $profiles = CampusProfile::active()
                        ->whereIn('section', ['contact', 'system_link'])
                        ->orderBy('sort_order')
                        ->get();

                    $contacts = $profiles->where('section', 'contact')->keyBy('key_name');
                    $systemLinks = $profiles->where('section', 'system_link')->values();
                }
            } catch (\Throwable) {
                // Fallback aman apabila koneksi belum dimigrasi
            }

            $view->with('globalContacts', $contacts)
                ->with('globalSystemLinks', $systemLinks);
        });
    }
}
