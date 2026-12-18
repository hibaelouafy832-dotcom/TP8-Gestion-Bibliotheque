<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Livre;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LivreApiController extends Controller
{
    public function index(): JsonResponse
    {
        $livres = Livre::query()
            ->select(['id', 'titre', 'auteur', 'prix', 'quantite'])
            ->get();

        return response()->json([
            'data' => $livres
        ], 200);
    }

    public function show(int $id): JsonResponse
    {
        $livre = Livre::query()
            ->select(['id', 'titre', 'auteur', 'prix', 'quantite'])
            ->find($id);

        if (!$livre) {
            return response()->json([
                'message' => 'Livre introuvable.'
            ], 404);
        }

        return response()->json([
            'data' => $livre
        ], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'titre' => 'required|string',
            'auteur' => 'required|string',
            'prix' => 'required|numeric|min:0',
            'quantite' => 'required|integer|min:0',
        ]);

        $livre = Livre::create($validated);

        return response()->json([
            'message' => 'Livre ajouté avec succès.',
            'data' => $livre->only([
                'id',
                'titre',
                'auteur',
                'prix',
                'quantite'
            ])
        ], 201);
    }
}
