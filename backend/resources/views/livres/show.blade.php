<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Détails du livre</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">Détails du livre</h2>

        <div class="card">
            <div class="card-body">
                <p><strong>ID :</strong> {{ $livre->id }}</p>
                <p><strong>Titre :</strong> {{ $livre->titre }}</p>
                <p><strong>Auteur :</strong> {{ $livre->auteur }}</p>
                <p><strong>Prix :</strong> {{ $livre->prix }}</p>
                <p><strong>Quantité :</strong> {{ $livre->quantite }}</p>

                <a href="{{ route('livres.index') }}" class="btn btn-secondary">Retour</a>
                <a href="{{ route('livres.edit', $livre->id) }}" class="btn btn-warning">Modifier</a>
            </div>
        </div>
    </div>
</body>
</html>
