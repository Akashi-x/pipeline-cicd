<?php

namespace App\Http\Controllers;

use App\Models\Cours;
use Illuminate\Http\Request;

class CoursController extends Controller
{
    public function index()
    {
        $cours = Cours::orderBy('jour')->orderBy('heure_debut')->get();

        return view('cours.index', ['cours' => $cours]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'matiere' => 'required|string|max:100',
            'enseignant' => 'required|string|max:100',
            'salle' => 'required|string|max:50',
            'jour' => 'required|string|max:20',
            'heure_debut' => 'required|date_format:H:i',
            'heure_fin' => 'required|date_format:H:i',
        ], [
            'required' => 'Le champ :attribute est obligatoire.',
            'max' => 'Le champ :attribute ne doit pas dépasser :max caractères.',
            'date_format' => 'Le champ :attribute doit être une heure valide (HH:MM).',
        ], [
            'matiere' => 'matière',
            'enseignant' => 'enseignant',
            'salle' => 'salle',
            'jour' => 'jour',
            'heure_debut' => 'heure de début',
            'heure_fin' => 'heure de fin',
        ]);

        Cours::create($data);

        return redirect('/');
    }

    public function destroy(Cours $cours)
    {
        $cours->delete();

        return redirect('/');
    }
}
