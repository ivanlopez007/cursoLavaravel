<?php

use App\Http\Controllers\BackendController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\QueriesController;
use Illuminate\Support\Facades\Route;

Route::get(
    '/test',
    function () {
        return 'El backend funciona';
    }
);

//es para enviar parametros el ? es para enviar el parametro opcional
Route::get(
    '/backend/{id?}',
    [BackendController::class, 'get']
);

Route::get(
    '/gtall',
    [BackendController::class, 'getAll']
);

Route::post(
    '/backend',
    [BackendController::class, 'create']
);

Route::put(
    '/backend/{id}',
    [BackendController::class, 'update']
);

Route::delete(
    '/backend/{id}',
    [BackendController::class, 'delete']
);

Route::get(
    '/querie',
    [QueriesController::class, 'get']
);

Route::get(
    '/querie/metods/names',
    [QueriesController::class, 'getNames']
);

Route::get(
    '/querie/{id}',
    [QueriesController::class, 'getId']
);

Route::get('/querie/metods/search/{name}/{price}', [QueriesController::class, 'getByNames']);

Route::get('/querie/metods/searchstring/{value}', [QueriesController::class, 'searchString']);

Route::get('/querie/metods/or/{value}', [QueriesController::class, 'searchOr']);

Route::post('/querie/methods/advancesearch', [QueriesController::class, 'advanceSearch']);

Route::get('/querie/metods/join', [QueriesController::class, 'searchJoin']);

Route::get('/querie/metods/groupby', [QueriesController::class, 'groupBy']);

Route::get(
    '/queries',
    [QueriesController::class, 'groupBy']
);

//Crud definido por laravel
Route::apiResource(
    '/product',
    ProductController::class
);
