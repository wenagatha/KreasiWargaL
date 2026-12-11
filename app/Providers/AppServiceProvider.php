<?php

namespace App\Providers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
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
        View::composer(['layouts.public', 'layouts.participant', 'public.*', 'participant.*'], function ($view): void {
            $attributes = request()->attributes;

            if (! $attributes->has('kreasiwarga.shared')) {
                $id = session('uid');
                $user = $id ? DB::table('pengguna')->where('id', $id)->where('role', 'peserta')->first() : null;

                $attributes->set('kreasiwarga.shared', [
                    'authUser' => $user,
                    'unreadCount' => $user ? DB::table('notifikasi')->where('pengguna_id', $user->id)->where('dibaca', 0)->count() : 0,
                ]);
            }

            $view->with($attributes->get('kreasiwarga.shared'));
        });
    }
}
