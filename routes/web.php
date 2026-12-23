<?php
use Illuminate\Support\Facades\Route; use App\Http\Controllers\PublicTicketController;
Route::get('/', fn()=>view('welcome'))->name('home');
Route::get('/lapor', [PublicTicketController::class,'create'])->name('tickets.create');
Route::post('/lapor', [PublicTicketController::class,'store'])->middleware('throttle:10,60')->name('tickets.store');
Route::get('/status/{token}', [PublicTicketController::class,'track'])->name('tickets.track');
Route::get('/status/{token}/attachment', [\App\Http\Controllers\AttachmentController::class,'show'])->name('tickets.attachment');
