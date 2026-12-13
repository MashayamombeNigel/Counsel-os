<?php

namespace App\Providers;

use App\Models\Matter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // The workspace sidebar lists active matters for one-click switching.
        View::composer('layouts.app', function ($view) {
            if (! auth()->check()) {
                return;
            }

            $view->with('sidebarMatters', Matter::query()
                ->with('client:id,name')
                ->where('status', '!=', 'closed')
                ->latest('updated_at')
                ->limit(6)
                ->get(['id', 'client_id', 'title', 'status']));
        });
    }
}
