<?php

use App\Models\Departamento;
use App\Models\Publicacion;
use App\Models\User;

uses(Illuminate\Foundation\Testing\RefreshDatabase::class);

test('usuarios internos pueden dar like y quitarlo', function () {
    $departamento = Departamento::factory()->create();
    $usuario = User::factory()->create([
        'id_departamento' => $departamento->id,
    ]);

    $publicacion = Publicacion::create([
        'titulo' => 'Prueba',
        'cuerpo' => 'Contenido',
        'link' => null,
        'posicion' => 'centro',
        'published_at' => now(),
    ]);

    $this->actingAs($usuario);

    $response = $this->postJson(route('perfil.usuario.publicaciones.reaccion', $publicacion), [
        'tipo' => 'like',
    ]);

    $response->assertOk()->assertJson([
        'ok' => true,
        'reaccion' => 'like',
        'likes' => 1,
        'dislikes' => 0,
    ]);

    $this->assertDatabaseHas('publicacion_reacciones', [
        'id_publicacion' => $publicacion->id,
        'id_user' => $usuario->id,
        'tipo' => 'like',
    ]);

    $response2 = $this->postJson(route('perfil.usuario.publicaciones.reaccion', $publicacion), [
        'tipo' => 'like',
    ]);

    $response2->assertOk()->assertJson([
        'reaccion' => null,
        'likes' => 0,
    ]);

    $this->assertDatabaseMissing('publicacion_reacciones', [
        'id_publicacion' => $publicacion->id,
        'id_user' => $usuario->id,
    ]);

    $response3 = $this->postJson(route('perfil.usuario.publicaciones.reaccion', $publicacion), [
        'tipo' => 'dislike',
    ]);

    $response3->assertOk()->assertJson([
        'reaccion' => 'dislike',
        'likes' => 0,
        'dislikes' => 1,
    ]);

    $response4 = $this->postJson(route('perfil.usuario.publicaciones.reaccion', $publicacion), [
        'tipo' => 'like',
    ]);

    $response4->assertOk()->assertJson([
        'reaccion' => 'like',
        'likes' => 1,
        'dislikes' => 0,
    ]);

    $this->assertDatabaseHas('publicacion_reacciones', [
        'id_publicacion' => $publicacion->id,
        'id_user' => $usuario->id,
        'tipo' => 'like',
    ]);
});

test('sin autenticacion no puede reaccionar', function () {
    $departamento = Departamento::factory()->create();
    $usuario = User::factory()->create([
        'id_departamento' => $departamento->id,
    ]);

    $publicacion = Publicacion::create([
        'titulo' => 'Prueba',
        'cuerpo' => 'Contenido',
        'link' => null,
        'posicion' => 'centro',
        'published_at' => now(),
    ]);

    $response = $this->postJson(route('perfil.usuario.publicaciones.reaccion', $publicacion), [
        'tipo' => 'like',
    ]);

    $response->assertUnauthorized();
});
