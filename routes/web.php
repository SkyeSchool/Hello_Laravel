<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/skye', function () {
    return view('satu');
});

Route::get('/ict', function () {
    return view('ict.home');
});

Route::get('/profile', function () {
    $nama = 'Prof. wawan irwansyah';
    $kelas = 'IF-1A';
    $hobi = ['Berenang', 'Membaca', 'Menulis'];
    return view('profile', compact('nama', 'kelas', 'hobi'));
});

Route::prefix('student')->group(function () {
    Route::get('/', [studentController::class, 'index'])->name('student.index');
    Route::get('/add', [studentController::class, 'create'])->name('student.add');
    Route::post('/store', [studentController::class, 'store'])->name('student.store');
    
    Route::get('/edit/{id}', [studentController::class, 'edit'])->name('student.edit');
    Route::put('/update/{id}', [studentController::class, 'update'])->name('student.update');
    Route::delete('/delete/{id}', [studentController::class, 'destroy'])->name('student.delete');
});
