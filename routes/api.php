<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BebidaController;
use App\Http\Controllers\OfertaController;
use App\Http\Controllers\FabricaController;
use App\Http\Controllers\ProduceController;

Route::get("/bebidas", [BebidaController::class, "Index"]);
Route::get("/bebidas/{id}", [BebidaController::class, "Detalle"]);
Route::post("/bebidas", [BebidaController::class, "Insertar"]);
Route::delete("/bebidas/{id}", [BebidaController::class, "Eliminar"]);
Route::put("/bebidas/{id}", [BebidaController::class, "Editar"]);

Route::get("/ofertas", [OfertaController::class, "Index"]);
Route::get("/ofertas/{id}", [OfertaController::class, "Details"]);
Route::post("/ofertas", [OfertaController::class, "Create"]);

Route::get("/fabricas", [FabricaController::class, "Index"]);
Route::get("/fabricas/{id}", [FabricaController::class, "Details"]);
Route::post("/fabricas", [FabricaController::class, "Create"]);

Route::get("/produce", [ProduceController::class, "Index"]);
Route::get("/produce/{id}", [ProduceController::class, "Details"]);
Route::post("/produce", [ProduceController::class, "Create"]);