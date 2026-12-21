<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Emploi du temps TDSI</title>
    <style>
        :root {
            --bg: #f1f5f9; --carte: #ffffff; --texte: #1e293b; --doux: #64748b;
            --bord: #e2e8f0; --prim: #2563eb; --prim-fonce: #1d4ed8; --danger: #dc2626;
        }
        @media (prefers-color-scheme: dark) {
            :root {
                --bg: #0f172a; --carte: #1e293b; --texte: #e2e8f0; --doux: #94a3b8;
                --bord: #334155; --prim: #3b82f6; --prim-fonce: #2563eb; --danger: #f87171;
            }
        }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; background: var(--bg); color: var(--texte); }
        header { background: linear-gradient(135deg, #1e3a8a, #2563eb 60%, #0ea5e9); color: #fff; padding: 36px 20px 64px; text-align: center; }
        header h1 { margin: 0 0 6px; font-size: 30px; letter-spacing: -.5px; }
        header p { margin: 0; opacity: .85; }
        main { max-width: 1100px; margin: -40px auto 0; padding: 0 16px 48px; }

        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 14px; margin-bottom: 22px; }
        .stat { background: var(--carte); border-radius: 14px; padding: 16px 18px; box-shadow: 0 2px 8px rgba(0,0,0,.08); }
        .stat .nb { font-size: 30px; font-weight: 700; color: var(--prim); line-height: 1; }
        .stat .lib { margin-top: 6px; font-size: 13px; color: var(--doux); }

        .card { background: var(--carte); border-radius: 14px; box-shadow: 0 2px 8px rgba(0,0,0,.08); padding: 22px; margin-bottom: 22px; }
        .card h2 { margin: 0 0 16px; font-size: 18px; }
        .entete { display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; }
        .entete h2 { margin: 0; }
        .badge { background: rgba(37,99,235,.15); color: var(--prim); padding: 3px 12px; border-radius: 999px; font-size: 13px; font-weight: 600; }

        .erreurs { background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; border-radius: 8px; padding: 10px 14px 10px 30px; margin-bottom: 16px; }
        .grille-form { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 12px; }
        label { display: block; font-size: 12px; font-weight: 600; margin-bottom: 4px; color: var(--doux); text-transform: uppercase; letter-spacing: .04em; }
        input, select { width: 100%; padding: 10px; border: 1px solid var(--bord); border-radius: 8px; font-size: 14px; background: var(--carte); color: var(--texte); }
        input:focus, select:focus { outline: 2px solid #93c5fd; border-color: var(--prim); }
        .btn { margin-top: 16px; background: var(--prim); color: #fff; border: 0; padding: 11px 22px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; }
        .btn:hover { background: var(--prim-fonce); }

        .semaine { display: grid; grid-template-columns: repeat(6, minmax(150px, 1fr)); gap: 10px; overflow-x: auto; }
        .jour-col { background: var(--bg); border-radius: 10px; padding: 10px; min-height: 120px; }
        .jour-col h3 { margin: 0 0 10px; font-size: 13px; text-transform: uppercase; letter-spacing: .06em; color: var(--doux); text-align: center; }
        .creneau { border-left: 4px solid; border-radius: 8px; padding: 8px 10px; margin-bottom: 8px; font-size: 13px; background: var(--carte); }
        .creneau .h { font-weight: 700; font-size: 12px; }
        .creneau .m { font-weight: 600; margin: 2px 0; }
        .creneau .d { color: var(--doux); font-size: 12px; }
        .libre { text-align: center; color: var(--doux); font-size: 12px; padding-top: 18px; }

        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; font-size: 12px; text-transform: uppercase; letter-spacing: .05em; color: var(--doux); padding: 10px; border-bottom: 2px solid var(--bord); }
        td { padding: 12px 10px; border-bottom: 1px solid var(--bord); font-size: 14px; }
        tr:hover td { background: var(--bg); }
        .pastille { display: inline-block; width: 10px; height: 10px; border-radius: 50%; margin-right: 8px; }
        .btn-suppr { margin: 0; padding: 6px 12px; background: transparent; color: var(--danger); border: 1px solid var(--danger); font-size: 13px; }
        .btn-suppr:hover { background: var(--danger); color: #fff; }
        .vide { text-align: center; color: var(--doux); padding: 28px 0; }
        .scroll { overflow-x: auto; }
        footer { text-align: center; color: var(--doux); font-size: 13px; padding-bottom: 24px; }
    </style>
</head>
<body>
    @php
        $jours = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
        $parJour = $cours->groupBy('jour');
        $tries = $cours->sortBy(function ($c) use ($jours) {
            $pos = array_search($c->jour, $jours);
            $pos = $pos === false ? 9 : $pos;
            return $pos * 10000 + (int) str_replace(':', '', substr($c->heure_debut, 0, 5));
        });
        $teinte = fn ($texte) => crc32($texte) % 360;
    @endphp

    <header>
        <h1>Emploi du temps TDSI - version 2</h1>
        <p>Gestion simple des cours de l'école</p>
    </header>

    <main>
        <div class="stats">
            <div class="stat"><div class="nb">{{ $cours->count() }}</div><div class="lib">Cours planifiés</div></div>
            <div class="stat"><div class="nb">{{ $cours->pluck('enseignant')->unique()->count() }}</div><div class="lib">Enseignants</div></div>
            <div class="stat"><div class="nb">{{ $cours->pluck('salle')->unique()->count() }}</div><div class="lib">Salles utilisées</div></div>
            <div class="stat"><div class="nb">{{ $parJour->keys()->count() }}</div><div class="lib">Jours occupés</div></div>
        </div>

        <div class="card">
            <h2>Ajouter un cours</h2>

            @if ($errors->any())
                <ul class="erreurs">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <form method="POST" action="/cours">
                @csrf
                <div class="grille-form">
                    <div><label for="matiere">Matière</label><input id="matiere" name="matiere" value="{{ old('matiere') }}" placeholder="Réseaux"></div>
                    <div><label for="enseignant">Enseignant</label><input id="enseignant" name="enseignant" value="{{ old('enseignant') }}" placeholder="M. Diop"></div>
                    <div><label for="salle">Salle</label><input id="salle" name="salle" value="{{ old('salle') }}" placeholder="Salle 1"></div>
                    <div>
                        <label for="jour">Jour</label>
                        <select id="jour" name="jour">
                            @foreach ($jours as $j)
                                <option value="{{ $j }}" @selected(old('jour') === $j)>{{ $j }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div><label for="heure_debut">Début</label><input id="heure_debut" type="time" name="heure_debut" value="{{ old('heure_debut', '08:00') }}"></div>
                    <div><label for="heure_fin">Fin</label><input id="heure_fin" type="time" name="heure_fin" value="{{ old('heure_fin', '10:00') }}"></div>
                </div>
                <button class="btn" type="submit">Ajouter le cours</button>
            </form>
        </div>

        <div class="card">
            <div class="entete"><h2>Semaine type</h2><span class="badge">Lundi – Samedi</span></div>
            <div class="semaine">
                @foreach ($jours as $j)
                    <div class="jour-col">
                        <h3>{{ $j }}</h3>
                        @forelse (($parJour[$j] ?? collect())->sortBy('heure_debut') as $c)
                            <div class="creneau" style="border-color: hsl({{ $teinte($c->matiere) }}, 70%, 50%)">
                                <div class="h">{{ substr($c->heure_debut, 0, 5) }} – {{ substr($c->heure_fin, 0, 5) }}</div>
                                <div class="m">{{ $c->matiere }}</div>
                                <div class="d">{{ $c->enseignant }} · {{ $c->salle }}</div>
                            </div>
                        @empty
                            <div class="libre">Libre</div>
                        @endforelse
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card">
            <div class="entete"><h2>Liste des cours</h2><span class="badge">{{ $cours->count() }} cours</span></div>
            <div class="scroll">
                <table>
                    <thead>
                        <tr><th>Jour</th><th>Horaire</th><th>Matière</th><th>Enseignant</th><th>Salle</th><th></th></tr>
                    </thead>
                    <tbody>
                        @forelse ($tries as $c)
                            <tr>
                                <td>{{ $c->jour }}</td>
                                <td>{{ substr($c->heure_debut, 0, 5) }} – {{ substr($c->heure_fin, 0, 5) }}</td>
                                <td><span class="pastille" style="background: hsl({{ $teinte($c->matiere) }}, 70%, 50%)"></span>{{ $c->matiere }}</td>
                                <td>{{ $c->enseignant }}</td>
                                <td>{{ $c->salle }}</td>
                                <td>
                                    <form method="POST" action="/cours/{{ $c->id }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-suppr" type="submit">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="vide">Aucun cours pour le moment. Ajoutez-en un ci-dessus.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <footer>Projet CI/CD : Jenkins, SonarQube, Nexus</footer>
</body>
</html>
