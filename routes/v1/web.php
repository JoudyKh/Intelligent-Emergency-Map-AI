<?php

use Illuminate\Support\Facades\Route;

Route::get('/language-switch', function () {
    $language = request()->get('language');
    session()->put('language', $language);
    return redirect()->back();
})->name('language.switch');

Route::redirect('/', '/home');

Route::get('/home', function () {
    return view('home');
});
