<?php
use Illuminate\Foundation\Application;
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: __DIR__.'/../routes/web.php', commands: __DIR__.'/../routes/console.php')
    ->withMiddleware(fn($m) => $m->alias(['role' => \App\Http\Middleware\Role::class]))
    ->withExceptions(fn($e) => null)->create();
