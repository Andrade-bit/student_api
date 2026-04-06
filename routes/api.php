<?php

use App\Http\Controllers\Api\StudentController;
 
use Illuminate\Support\Facades\Route;
Route::get('/students', function () {
    return response()->json([
        ['name' => 'Mina'],
        ['name' => 'Andy']
    ]);
});
Route::post('/students', function () {
    return response()->json([
        'message' => 'Student created'
    ]);
});
Route::get('/students/{id}', function ($id) {
    return response()->json([
        'id' => $id,
        'name' => 'Student '.$id
    ]);
});
Route::put('/students/{id}', function ($id) {
    return response()->json([
        'message' => 'Student updated',
        'id' => $id
    ]);
});
Route::delete('/students/{id}', function ($id) {
    return response()->json([
        'deleted' => 'delete success message',
        'id' => $id
    ]);
});