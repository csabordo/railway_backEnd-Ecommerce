<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * The application's global HTTP middleware stack.
     *
     * @var array
     */
    protected $middleware = [
        // TrustProxies is usually first, but based on your structure:
        // \App\Http\Middleware\TrustProxies::class, 

        // \App\Http\Middleware\PreventRequestsDuringMaintenance::class, 
        
        \Illuminate\Foundation\Http\Middleware\ValidatePostSize::class,
        
        // 💡 FIX: Use Illuminate namespace if TrimStrings is missing in App\Http\Middleware
        \Illuminate\Foundation\Http\Middleware\TrimStrings::class, 
        
        // 💡 FIX: Use Illuminate namespace if ConvertEmptyStringsToNull is missing in App\Http\Middleware
        \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class, 
    ];

    /**
     * The application's route middleware groups.
     *
     * @var array
     */
    protected $middlewareGroups = [
        'web' => [
            // 💡 FIX 1: EncryptCookies moved to Illuminate\Cookie namespace
            \Illuminate\Cookie\Middleware\EncryptCookies::class, 
            
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            
            // 💡 FIX 2: VerifyCsrfToken moved to Illuminate\Foundation\Http\Middleware namespace
            \Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class, 
            
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ],

        'api' => [
            \Illuminate\Routing\Middleware\ThrottleRequests::class.':api',
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ],
    ];

    /**
     * The application's route middleware.
     *
     * @var array
     */
    protected $routeMiddleware = [
        'auth' => \App\Http\Middleware\Authenticate::class,
        'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
        'bindings' => \Illuminate\Routing\Middleware\SubstituteBindings::class,
        'cache.headers' => \Illuminate\Http\Middleware\SetCacheHeaders::class,
        'can' => \Illuminate\Auth\Middleware\Authorize::class,
        
        // 💡 FIX 3: Use Illuminate namespace if RedirectIfAuthenticated is missing in App\Http\Middleware
        'guest' => \Illuminate\Auth\Middleware\RedirectIfAuthenticated::class, 
        
        'signed' => \Illuminate\Routing\Middleware\ValidateSignature::class,
        'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,

        // Common API/Sanctum Middleware
        'sanctum' => \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
        
        // Custom Middleware (Based on your folder structure in image_54fb59.png)
        // NOTE: If the filename is isAdmin.php, the class must be named IsAdmin.
        'is_admin' => \App\Http\Middleware\IsAdmin::class, 
    ];
}