<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cours extends Model
{
    protected $table = 'cours';

    protected $fillable = ['matiere', 'enseignant', 'salle', 'jour', 'heure_debut', 'heure_fin'];
}
