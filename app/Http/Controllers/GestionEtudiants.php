<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Etudiant;
class GestionEtudiants extends Controller
{
    //

    public function saveStudent(Request $request){

        $validated = $request->validate([
            'nom' => 'required | min:3 | unique:Etudiants',
            'prenom' => 'required | min:3',
            'telephone' => 'required | min:9 | max:13',
            'sexe' => 'required',
            'age' => 'required |numeric| min:18',

        ]);

        $etudiant = new Etudiant();

        $etudiant -> nom = $request -> input('nom');
        $etudiant -> prenom = $request -> input('prenom');
        $etudiant -> age  = $request -> input('age');
        $etudiant -> sexe  = $request -> input('sexe');
        $etudiant -> telephone  = $request -> input('telephone');
        $etudiant -> save();

    return redirect() -> back() -> with('succes', "L'etudiant a ete enregistrer avec succes");

    }

    public function formulaire(){
        return view('etudiant_form');
    }
}
