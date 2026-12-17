<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ajouter un livre</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">Ajouter un livre</h2>

        <form action="{{ route('livres.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Titre</label>
                <input type="text" name="titre" class="form-control" value="{{ old('titre') }}">
                @error('titre')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Auteur</label>
                <input type="text" name="auteur" class="form-control" value="{{ old('auteur') }}">
                @error('auteur')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Prix</label>
                <input type="number" step="0.01" min="0" name="prix" class="form-control" value="{{ old('prix') }}">
                @error('prix')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Quantité</label>
                <input type="number" min="0" name="quantite" class="form-control" value="{{ old('quantite') }}">
                @error('quantite')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-success">Enregistrer</button>
            <a href="{{ route('livres.index') }}" class="btn btn-secondary">Retour</a>
        </form>
    </div>
</body>
</html>
