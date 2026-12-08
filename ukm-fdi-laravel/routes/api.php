<?php
use Illuminate\Support\Facades\Route; use App\Http\Controllers\ApiAuthController; use App\Http\Controllers\ProgramApiController; use App\Http\Middleware\JwtMiddleware;
Route::post('/login',[ApiAuthController::class,'login']);
Route::get('/programs',[ProgramApiController::class,'index']);
Route::get('/programs/{program}',[ProgramApiController::class,'show']);
Route::middleware(JwtMiddleware::class)->group(function(){Route::post('/programs',[ProgramApiController::class,'store']);Route::put('/programs/{program}',[ProgramApiController::class,'update']);Route::patch('/programs/{program}',[ProgramApiController::class,'update']);Route::delete('/programs/{program}',[ProgramApiController::class,'destroy']);});
