<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/status', function () {
    return response()->json([
        'status' => 'online',
        'mensagem' => 'API Radar Eventos está operando corretamente.',
        'versao' => '1.0.0'
    ]);
});

Route::get('/eventos', function () {
    return response()->json([
        [
            'id' => 1,
            'titulo' => 'Festival de Jazz no Parque',
            'data' => '2026-06-15',
            'local' => 'Parque Central',
            'categoria' => 'Música'
        ],
        [
            'id' => 2,
            'titulo' => 'Exposição Arte Moderna',
            'data' => '2026-06-20',
            'local' => 'Museu Nacional',
            'categoria' => 'Artes Visuais'
        ],
        [
            'id' => 3,
            'titulo' => 'Peça: O Mistério da Noite',
            'data' => '2026-06-22',
            'local' => 'Teatro Municipal',
            'categoria' => 'Teatro'
        ]
    ]);
});

Route::get('/eventos/{id}', function ($id) {
    // Simulação de busca por ID
    return response()->json([
        'id' => (int) $id,
        'titulo' => 'Festival de Jazz no Parque',
        'descricao' => 'Um evento incrível com os maiores nomes do jazz atual.',
        'data' => '2026-06-15',
        'hora' => '18:00',
        'local' => 'Parque Central',
        'categoria' => 'Música',
        'organizador' => 'Cultura Viva'
    ]);
});

Route::get('/categorias', function () {
    return response()->json([
        ['id' => 1, 'nome' => 'Música'],
        ['id' => 2, 'nome' => 'Teatro'],
        ['id' => 3, 'nome' => 'Artes Visuais'],
        ['id' => 4, 'nome' => 'Cinema'],
        ['id' => 5, 'nome' => 'Literatura']
    ]);
});
