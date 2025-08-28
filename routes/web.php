<?php
use App\Http\Controllers\PostController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;
//use Inertia\Inertia;

/*Route::get('/',function(){
    return view('layouts.app');
});*/

Route::get('/', fn() => redirect()->route('posts.index'));

Route::resource('posts', PostController::class);

Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store']);

Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store']);
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

Route::get('/dashboard', function () {
    return redirect('/'); 
})->name('dashboard');

// Route::put('posts/{post}', [PostController::class, 'update'])->name('posts.update')->middleware('auth');

/*Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
*/
require __DIR__.'/settings.php';
require __DIR__.'/auth.php'; 
;