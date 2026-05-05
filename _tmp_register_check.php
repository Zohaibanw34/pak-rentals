<?php

use App\Models\User;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();
config()->set('database.default', 'sqlite');
config()->set('database.connections.sqlite.database', ':memory:');
config()->set('session.driver', 'array');
Artisan::call('migrate:fresh', ['--force' => true]);
$request = Request::create('/register', 'POST', [
    'name' => 'Test User',
    'email' => 'test@example.com',
    'phone' => '+92 300 1234567',
    'city' => 'Bahawalpur',
    'tehsil' => 'Hasilpur',
    'cnic' => '12345-1234567-1',
    'password' => 'password',
    'password_confirmation' => 'password',
]);
$request->headers->set('Accept', 'text/html');
$request->setLaravelSession(app('session')->driver());
$response = $app->make(Illuminate\Contracts\Http\Kernel::class)->handle($request);
echo 'STATUS='.$response->getStatusCode().PHP_EOL;
echo 'LOCATION='.($response->headers->get('Location') ?? '').PHP_EOL;
echo 'USERS='.User::count().PHP_EOL;
echo 'AUTH='.(app('auth')->check() ? 'yes' : 'no').PHP_EOL;
if (session()->has('errors')) {
    print_r(session('errors')->all());
}
