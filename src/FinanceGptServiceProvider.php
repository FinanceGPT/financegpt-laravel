<?php
namespace FinanceGPT\Laravel;
use Illuminate\Support\ServiceProvider;
use Illuminate\Http\Client\Factory;
class FinanceGptServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/financegpt.php','financegpt');
        $this->app->singleton(FinanceGptClient::class,fn($app)=>new FinanceGptClient($app->make(Factory::class),(array)$app['config']->get('financegpt',[])));
        $this->app->alias(FinanceGptClient::class,'financegpt');
        $this->app->singleton(FinanceGptWebhookVerifier::class,fn()=>new FinanceGptWebhookVerifier());
    }
    public function boot(): void
    {
        $this->publishes([__DIR__.'/../config/financegpt.php'=>config_path('financegpt.php')],'financegpt-config');
    }
}
