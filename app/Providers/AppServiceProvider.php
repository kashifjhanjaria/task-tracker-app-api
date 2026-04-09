<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Dedoc\Scramble\Scramble;
use Dedoc\Scramble\Support\Generator\OpenApi;
use Dedoc\Scramble\Support\Generator\SecurityScheme;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rules\Password;
use Symfony\Component\HttpFoundation\Request;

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
    Scramble::afterOpenApiGenerated(function (OpenApi $openApi) {
        $openApi->secure(
            SecurityScheme::http('bearer')
        );
    });
    $LoginRateLimitReqeust = function(Request $request){
        
    if($request->expectsJson()){
        
            return response()->json([
                'message' => 'Too many login attempts for this email. Please try again later.'
            ], 429);
    } 
    return response()->json([
        'message' => 'Too many login attempts for this email. Please try again later.'
    ], 429)->withInput($request->except('password'));
    };
    RateLimiter::for('login' , function(Request $request){
        return[
            Limit::perMinute(100)->by($request->ip())->response(function(){
                return redirect()->back()->withErrors(['email' => 'Too many login attempts for this email. Please try again later.']);
            }),
            Limit::perMinute(5)->by($request->input('email'))->response(function(){
                return redirect()->back()->withErrors(['email' => 'Too many login attempts for this email. Please try again later.']);
            }),
        ];
    });


    Password::default(function(){
        if($this->app->isLocal()){
            return Password::min(4);
        }
        return Password::min(8)
            ->letters()
            ->mixedCase()
            ->numbers()
            ->symbols()
            ->uncompromised();
    });
    
}
}
