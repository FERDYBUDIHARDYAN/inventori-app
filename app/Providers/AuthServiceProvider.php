<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Barang;
use App\Policies\BarangPolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // Daftarkan policy yang kamu buat di sini
        Barang::class => BarangPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        //
        // Kamu bisa menambahkan Gate tambahan di sini bila perlu
        // Contoh:
        Gate::define('isAdmin', function ($user) {
            return $user->role === 'admin';
        });
        
    }
}
