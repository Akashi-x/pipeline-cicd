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
