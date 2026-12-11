<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    //return view('welcome');
    return '¡Hola Mundo!';
});

Route::get('foo/bar', function () {
    return '¡Hola Mundo! Saludos desde public/foo/bar';
});

Route::get('/Guillermo', function () {
    return 'Estamos en public/Guillermo';
});

Route::get('user/{id}', function ($id) {
    return '¡Hola, usuario '.$id.'!';
});

// RETO: CREAR RUTA 'SUMA', SI SE INVOCA /SUMA/5/7, MUESTRA 12
Route::get('suma/{num1}/{num2}', function ($num1, $num2){
    return 'Hola, la suma de '.$num1.' y '.$num2.' es: '.($num1 + $num2);
});

// RETO: CREAR UNA RUTA 'PRIMERAVISTA', SI SE INVOCA, QUE MUESTRE "¡Hola, esta es mi primera vista en Laravel!", A TRAVÉS DE UNA VISTA (NO DESDE LA RUTA)
Route::get('/primeravista', function () {
    return view('primeravista');
});

Route::get('user2/{name?}', function($name = null)
{
    return $name;
});

Route::get('user3/{name}', function($name)
{
    return $name;
})
->where('name', '[A-Za-z]+');

Route::get('user4/{id}/{name}', function($id, $name)
{
    return 'ID: '.$id.', Name: '.$name;
})
->where(array('id' => '[0-9]+', 'name' => '[A-Za-z]+'));

Route::get('operacion/{num1}/{num2}/{operador}', function($num1, $num2, $operador)
{
    return view('vistaoperacion', array('num1' => $num1, 'num2' => $num2, 'operador' => $operador));
});

Route::get('operacionForm', function()
{
    return view('operacionform');
});

Route::post('resultado', function(Request $request)
{
    $num1 = $request -> input('num1');
    $num2 = $request -> input('num2');
    $operador = $request -> input('operador');
    return view('vistaoperacion', array('num1' => $num1, 'num2' => $num2, 'operador' => $operador));
})
->name('resultado');

Route::get('binarioForm', function()
{
    return view('decimalbinarioform');
});

Route::post('binario', function(Request $request)
{
    $num = $request -> input('num');
    return view('vistabinario', array('num' => $num));
})
->name('binario');