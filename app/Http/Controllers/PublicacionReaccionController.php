<?php

namespace App\Http\Controllers;

use App\Models\Publicacion;
use App\Models\PublicacionReaccion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PublicacionReaccionController extends Controller
{
    public function toggle(Request $request, Publicacion $publicacion): JsonResponse
    {
        $data = $request->validate([
            'tipo' => ['required', 'in:like,dislike'],
        ]);

        $tipo = $data['tipo'];
        $userId = Auth::id();

        $reaccionActual = null;

        DB::transaction(function () use ($publicacion, $userId, $tipo, &$reaccionActual) {
            $reaccion = PublicacionReaccion::where('id_publicacion', $publicacion->id)
                ->where('id_user', $userId)
                ->lockForUpdate()
                ->first();

            if ($reaccion && $reaccion->tipo === $tipo) {
                $reaccion->delete();
                $reaccionActual = null;
            } elseif ($reaccion) {
                $reaccion->update(['tipo' => $tipo]);
                $reaccionActual = $tipo;
            } else {
                PublicacionReaccion::create([
                    'id_publicacion' => $publicacion->id,
                    'id_user' => $userId,
                    'tipo' => $tipo,
                ]);
                $reaccionActual = $tipo;
            }
        });

        $likes = $publicacion->reacciones()->with('user:id,name')->where('tipo', 'like')->orderBy('created_at')->get();
        $dislikes = $publicacion->reacciones()->with('user:id,name')->where('tipo', 'dislike')->orderBy('created_at')->get();

        $likesNames = $likes->pluck('user.name')->filter()->sort()->values();
        $dislikesNames = $dislikes->pluck('user.name')->filter()->sort()->values();

        return response()->json([
            'ok' => true,
            'reaccion' => $reaccionActual,
            'likes' => $likes->count(),
            'dislikes' => $dislikes->count(),
            'likes_names' => $likesNames->all(),
            'dislikes_names' => $dislikesNames->all(),
        ]);
    }
}
