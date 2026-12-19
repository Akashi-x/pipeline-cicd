<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Emploi du temps TDSI</title>
</head>
<body>
    <h1>Emploi du temps - TDSI</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <h2>Ajouter un cours</h2>
    <form method="POST" action="/cours">
        @csrf
        <input name="matiere" placeholder="Matière">
        <input name="enseignant" placeholder="Enseignant">
        <input name="salle" placeholder="Salle">
        <input name="jour" placeholder="Jour">
        <input name="heure_debut" placeholder="08:00">
        <input name="heure_fin" placeholder="10:00">
        <button type="submit">Ajouter</button>
    </form>

    <h2>Liste des cours</h2>
    <table border="1" cellpadding="6">
        <tr>
            <th>Jour</th><th>Début</th><th>Fin</th><th>Matière</th><th>Enseignant</th><th>Salle</th><th></th>
        </tr>
        @foreach ($cours as $c)
            <tr>
                <td>{{ $c->jour }}</td>
                <td>{{ $c->heure_debut }}</td>
                <td>{{ $c->heure_fin }}</td>
                <td>{{ $c->matiere }}</td>
                <td>{{ $c->enseignant }}</td>
                <td>{{ $c->salle }}</td>
                <td>
                    <form method="POST" action="/cours/{{ $c->id }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
</body>
</html>
