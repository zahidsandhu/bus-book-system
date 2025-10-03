<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Interfaces\RegisterUserInterface;
use App\Repositories\RegisterUserRepository;

use App\Interfaces\Admin\BusInterface;
use App\Repositories\Admin\BusRepository;
 
use App\Interfaces\Admin\TerminalInterface;
use App\Repositories\Admin\TerminalRepository;

use App\Interfaces\Admin\TimetableInterface;
use App\Repositories\Admin\TimetableRepository;

use App\Services\OtpService;
use App\Interfaces\OtpServiceInterface;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(RegisterUserInterface::class,RegisterUserRepository::class);
        
        $this->app->bind(BusInterface::class,BusRepository::class);
        $this->app->bind(TerminalInterface::class,TerminalRepository::class);
        $this->app->bind(TimetableInterface::class,TimetableRepository::class);
        
        $this->app->bind(OtpServiceInterface::class, OtpService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
