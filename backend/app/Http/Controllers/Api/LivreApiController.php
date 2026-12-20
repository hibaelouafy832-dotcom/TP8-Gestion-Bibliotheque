<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Livre;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LivreApiController extends Controller
{
    // Exercice 3 - A : Consulter tous les livres
    public function index(): JsonResponse
    {
        $livres = Livre::query()
            ->select(['id', 'titre', 'auteur', 'prix', 'quantite'])
            ->get();

        return response()->json([
            'data' => $livres
        ], 200);
    }

    // Exercice 3 - B : Consulter un livre par ID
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

    // Exercice 3 - C : Ajouter un livre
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

    // Exercice 4 - A : Modification complète (PUT)
    public function update(Request $request, int $id): JsonResponse
    {
        $livre = Livre::find($id);

        if (!$livre) {
            return response()->json([
                'message' => 'Livre introuvable.'
            ], 404);
        }

        $validated = $request->validate([
            'titre' => 'required|string',
            'auteur' => 'required|string',
            'prix' => 'required|numeric|min:0',
            'quantite' => 'required|integer|min:0',
        ]);

        $livre->update($validated);

        return response()->json([
            'message' => 'Livre modifié avec succès.',
            'data' => $livre->only([
                'id',
                'titre',
                'auteur',
                'prix',
                'quantite'
            ])
        ], 200);
    }

    // Exercice 4 - B : Modification partielle (PATCH)
    public function partialUpdate(Request $request, int $id): JsonResponse
    {
        $livre = Livre::find($id);

        if (!$livre) {
            return response()->json([
                'message' => 'Livre introuvable.'
            ], 404);
        }

        $validated = $request->validate([
            'titre' => 'sometimes|required|string',
            'auteur' => 'sometimes|required|string',
            'prix' => 'sometimes|required|numeric|min:0',
            'quantite' => 'sometimes|required|integer|min:0',
        ]);

        if (empty($validated)) {
            return response()->json([
                'message' => 'Veuillez fournir au moins un champ à modifier.'
            ], 422);
        }

        $livre->update($validated);

        return response()->json([
            'message' => 'Livre modifié partiellement avec succès.',
            'data' => $livre->only([
                'id',
                'titre',
                'auteur',
                'prix',
                'quantite'
            ])
        ], 200);
    }

    // Exercice 4 - C : Supprimer un livre
    public function destroy(int $id): JsonResponse
    {
        $livre = Livre::find($id);

        if (!$livre) {
            return response()->json([
                'message' => 'Livre introuvable.'
            ], 404);
        }

        $livre->delete();

        return response()->json([
            'message' => 'Livre supprimé avec succès.'
        ], 200);
    }
}
