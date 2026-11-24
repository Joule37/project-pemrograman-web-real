
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProgramController;

Route::get('/', function () {
    return redirect()->route('programs.index');
});

Route::resource('programs', ProgramController::class)
    ->except(['show']);
