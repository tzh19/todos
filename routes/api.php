<?php
use App\Http\Controllers\Api\TodoStatusController;
use Illuminate\Support\Facades\Route;
Route::patch('/todos/{id}/toggle', [TodoStatusController::class, 'toggle']);