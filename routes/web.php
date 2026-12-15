<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VsController;

Route::get('/', [VsController::class, 'index'])->name('home');
Route::view('/yellow', 'yellow');
Route::view('/pink', 'pink');
Route::view('/white', 'white');
Route::view('/silver', 'silver');
Route::view('/platinum', 'platinum');
Route::view('/solder', 'solder');
Route::view('/burnout-furnace', 'burnout-furnace');
Route::view('/casting-equipment', 'casting-equipment');
Route::view('/master-blasting', 'master-blasting');
Route::view('/filing-equipment', 'filing-equipment');
Route::view('/electro-polish', 'electro-polish');
Route::view('/rhodium-machine', 'rhodium-machine');
Route::view('/laser-welding-machine', 'laser-welding-machine');
Route::view('/powder-investment-machine', 'powder-investment-machine');
Route::view('/elctro-polish-chemical', 'elctro-polish-chemical');
Route::view('/plating-solution', 'plating-solution');
Route::view('/micro-motor', 'micro-motor');
Route::view('/gold-testing-machine', 'gold-testing-machine');
Route::view('/diamond-testing-machine', 'diamond-testing-machine');
Route::view('/about-us', 'about-us');