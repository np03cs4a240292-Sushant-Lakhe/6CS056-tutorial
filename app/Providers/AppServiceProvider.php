<?php

namespace App\Providers;

use App\Models\Task;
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
        Gate::define('view-all-tasks', function (User $user): bool {
            return $user->isAdmin();
        });

        Gate::define('manage-task', function (User $user, Task $task): bool {
            return $user->isAdmin() || $user->id === $task->user_id;
        });
    }
}
