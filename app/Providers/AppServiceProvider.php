<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Kelola paket dan pelatih: admin saja
        Gate::define('manage-catalog', fn (User $user) => $user->isAdmin());

        // Kelola anggota, jadwal, pembayaran, booking: admin dan staff
        Gate::define('manage-operations', fn (User $user) => $user->isAdmin() || $user->isStaff());

        // Membuat dan membatalkan booking: semua role
        Gate::define('book-class', fn (User $user) => $user->isAdmin() || $user->isStaff() || $user->isMember());

        // Semua penghapusan: admin saja
        Gate::define('delete-records', fn (User $user) => $user->isAdmin());
    }
}