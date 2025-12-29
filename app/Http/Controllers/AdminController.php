<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Utilisateur;
use App\Models\Equipe;
use App\Models\TypesPublication;
use App\Models\StatistiquesEquipe;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function utilisateurs()
    {
        if (!session('user_id')) {
            return redirect()->route('login')->with('error', 'Vous devez être connecté.');
        }

        $utilisateur = Utilisateur::find(session('user_id'));
        
        if (!$utilisateur || !$utilisateur->isAdmin()) {
            return redirect()->route('login')->with('error', 'Accès réservé aux administrateurs.');
        }

        $utilisateurs = Utilisateur::with(['equipe'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.utilisateurs', compact('utilisateurs'));
    }

    
    public function createUtilisateur()
    {
        if (!session('user_id')) {
            return redirect()->route('login');
        }

        $admin = Utilisateur::find(session('user_id'));
        
        if (!$admin || !$admin->isAdmin()) {
            return redirect()->route('login')->with('error', 'Accès réservé aux administrateurs.');
        }

        $equipes = Equipe::all();

        return view('admin.createUtilisateur', compact('equipes'));
    }

    
    public function storeUtilisateur(Request $request)
    {
        if (!session('user_id')) {
            return redirect()->route('login');
        }

        $admin = Utilisateur::find(session('user_id'));
        
        if (!$admin || !$admin->isAdmin()) {
            return redirect()->route('login')->with('error', 'Accès réservé aux administrateurs.');
        }

        $request->validate([
            'firstName' => 'required|string|max:255',
            'lastName' => 'required|string|max:255',
            'email' => 'required|email|unique:utilisateurs,email',
            'password' => 'required|string|min:6',
            'grade' => 'nullable|string|max:255',
            'equipe_id' => 'nullable|exists:equipes,id',
        ]);

        Utilisateur::create([
            'firstName' => $request->firstName,
            'lastName' => $request->lastName,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'grade' => $request->grade,
            'equipe_id' => $request->equipe_id,
        ]);

        return redirect()->route('admin.utilisateurs')
            ->with('success', 'Utilisateur créé avec succès !');
    }

    /**
     * Afficher le formulaire de modification d'utilisateur
     */
    public function editUtilisateur($id)
    {
        if (!session('user_id')) {
            return redirect()->route('login');
        }

        $admin = Utilisateur::find(session('user_id'));
        
        if (!$admin || !$admin->isAdmin()) {
            return redirect()->route('login')->with('error', 'Accès réservé aux administrateurs.');
        }

        $utilisateur = Utilisateur::with(['equipe'])->findOrFail($id);
        $equipes = Equipe::all();

        return view('admin.editUtilisateur', compact('utilisateur', 'equipes'));
    }

    /**
     * Mettre à jour un utilisateur
     */
    public function updateUtilisateur(Request $request, $id)
    {
        if (!session('user_id')) {
            return redirect()->route('login');
        }

        $admin = Utilisateur::find(session('user_id'));
        
        if (!$admin || !$admin->isAdmin()) {
            return redirect()->route('login')->with('error', 'Accès réservé aux administrateurs.');
        }

        $request->validate([
            'firstName' => 'required|string|max:255',
            'lastName' => 'required|string|max:255',
            'email' => 'required|email|unique:utilisateurs,email,' . $id,
            'grade' => 'nullable|string|max:255',
            'equipe_id' => 'nullable|exists:equipes,id',
            'password' => 'nullable|string|min:6',
        ]);

        $utilisateur = Utilisateur::findOrFail($id);
        $utilisateur->firstName = $request->firstName;
        $utilisateur->lastName = $request->lastName;
        $utilisateur->email = $request->email;
        $utilisateur->grade = $request->grade;
        $utilisateur->equipe_id = $request->equipe_id;

        if ($request->password) {
            $utilisateur->password = Hash::make($request->password);
        }

        $utilisateur->save();

        return redirect()->route('admin.utilisateurs')
            ->with('success', 'Utilisateur mis à jour avec succès !');
    }

    /**
     * Supprimer un utilisateur
     */
    public function destroyUtilisateur($id)
    {
        if (!session('user_id')) {
            return redirect()->route('login');
        }

        $admin = Utilisateur::find(session('user_id'));
        
        if (!$admin || !$admin->isAdmin()) {
            return redirect()->route('login')->with('error', 'Accès réservé aux administrateurs.');
        }

        // Ne pas permettre de supprimer l'administrateur actuel
        if ($id == session('user_id')) {
            return redirect()->route('admin.utilisateurs')
                ->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        $utilisateur = Utilisateur::findOrFail($id);
        $utilisateur->delete();

        return redirect()->route('admin.utilisateurs')
            ->with('success', 'Utilisateur supprimé avec succès !');
    }

    /**
     * Afficher la liste des équipes
     */
    public function equipes()
    {
        if (!session('user_id')) {
            return redirect()->route('login')->with('error', 'Vous devez être connecté.');
        }

        $utilisateur = Utilisateur::find(session('user_id'));
        
        if (!$utilisateur || !$utilisateur->isAdmin()) {
            return redirect()->route('login')->with('error', 'Accès réservé aux administrateurs.');
        }

        $equipes = Equipe::with(['chefEquipe', 'membres'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.equipes', compact('equipes'));
    }

    /**
     * Afficher le formulaire de création d'équipe
     */
    public function createEquipe()
    {
        if (!session('user_id')) {
            return redirect()->route('login');
        }

        $admin = Utilisateur::find(session('user_id'));
        
        if (!$admin || !$admin->isAdmin()) {
            return redirect()->route('login')->with('error', 'Accès réservé aux administrateurs.');
        }

        $utilisateurs = Utilisateur::all();

        return view('admin.createEquipe', compact('utilisateurs'));
    }

    /**
     * Enregistrer une nouvelle équipe
     */
    public function storeEquipe(Request $request)
    {
        if (!session('user_id')) {
            return redirect()->route('login');
        }

        $admin = Utilisateur::find(session('user_id'));
        
        if (!$admin || !$admin->isAdmin()) {
            return redirect()->route('login')->with('error', 'Accès réservé aux administrateurs.');
        }

        $request->validate([
            'name' => 'required|string|max:255|unique:equipes,name',
            'chef_equipe_id' => 'nullable|exists:utilisateurs,id',
        ]);

        Equipe::create([
            'name' => $request->name,
            'chef_equipe_id' => $request->chef_equipe_id,
        ]);

        return redirect()->route('admin.equipes')
            ->with('success', 'Équipe créée avec succès !');
    }

    /**
     * Afficher le formulaire de modification d'équipe
     */
    public function editEquipe($id)
    {
        if (!session('user_id')) {
            return redirect()->route('login');
        }

        $admin = Utilisateur::find(session('user_id'));
        
        if (!$admin || !$admin->isAdmin()) {
            return redirect()->route('login')->with('error', 'Accès réservé aux administrateurs.');
        }

        $equipe = Equipe::with(['chefEquipe', 'membres'])->findOrFail($id);
        $utilisateurs = Utilisateur::all();

        return view('admin.editEquipe', compact('equipe', 'utilisateurs'));
    }

    /**
     * Mettre à jour une équipe
     */
    public function updateEquipe(Request $request, $id)
    {
        if (!session('user_id')) {
            return redirect()->route('login');
        }

        $admin = Utilisateur::find(session('user_id'));
        
        if (!$admin || !$admin->isAdmin()) {
            return redirect()->route('login')->with('error', 'Accès réservé aux administrateurs.');
        }

        $request->validate([
            'name' => 'required|string|max:255|unique:equipes,name,' . $id,
            'chef_equipe_id' => 'nullable|exists:utilisateurs,id',
        ]);

        $equipe = Equipe::findOrFail($id);
        $equipe->name = $request->name;
        $equipe->chef_equipe_id = $request->chef_equipe_id;
        $equipe->save();

        return redirect()->route('admin.equipes')
            ->with('success', 'Équipe mise à jour avec succès !');
    }

    /**
     * Supprimer une équipe
     */
    public function destroyEquipe($id)
    {
        if (!session('user_id')) {
            return redirect()->route('login');
        }

        $admin = Utilisateur::find(session('user_id'));
        
        if (!$admin || !$admin->isAdmin()) {
            return redirect()->route('login')->with('error', 'Accès réservé aux administrateurs.');
        }

        $equipe = Equipe::findOrFail($id);
        $equipe->delete();

        return redirect()->route('admin.equipes')
            ->with('success', 'Équipe supprimée avec succès !');
    }

    /**
     * Afficher la liste des types de publications
     */
    public function typesPublications()
    {
        if (!session('user_id')) {
            return redirect()->route('login')->with('error', 'Vous devez être connecté.');
        }

        $utilisateur = Utilisateur::find(session('user_id'));
        
        if (!$utilisateur || !$utilisateur->isAdmin()) {
            return redirect()->route('login')->with('error', 'Accès réservé aux administrateurs.');
        }

        $types = TypesPublication::orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.types-publications', compact('types'));
    }

    /**
     * Afficher le formulaire de création de type de publication
     */
    public function createTypePublication()
    {
        if (!session('user_id')) {
            return redirect()->route('login');
        }

        $admin = Utilisateur::find(session('user_id'));
        
        if (!$admin || !$admin->isAdmin()) {
            return redirect()->route('login')->with('error', 'Accès réservé aux administrateurs.');
        }

        return view('admin.create-type-publication');
    }

    /**
     * Enregistrer un nouveau type de publication
     */
    public function storeTypePublication(Request $request)
    {
        if (!session('user_id')) {
            return redirect()->route('login');
        }

        $admin = Utilisateur::find(session('user_id'));
        
        if (!$admin || !$admin->isAdmin()) {
            return redirect()->route('login')->with('error', 'Accès réservé aux administrateurs.');
        }

        $request->validate([
            'nom' => 'required|string|max:255|unique:types_publications,nom',
            'description' => 'nullable|string',
        ]);

        TypesPublication::create([
            'nom' => $request->nom,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.types-publications')
            ->with('success', 'Type de publication créé avec succès !');
    }

    /**
     * Afficher le formulaire de modification de type de publication
     */
    public function editTypePublication($id)
    {
        if (!session('user_id')) {
            return redirect()->route('login');
        }

        $admin = Utilisateur::find(session('user_id'));
        
        if (!$admin || !$admin->isAdmin()) {
            return redirect()->route('login')->with('error', 'Accès réservé aux administrateurs.');
        }

        $type = TypesPublication::findOrFail($id);

        return view('admin.edit-type-publication', compact('type'));
    }

    /**
     * Mettre à jour un type de publication
     */
    public function updateTypePublication(Request $request, $id)
    {
        if (!session('user_id')) {
            return redirect()->route('login');
        }

        $admin = Utilisateur::find(session('user_id'));
        
        if (!$admin || !$admin->isAdmin()) {
            return redirect()->route('login')->with('error', 'Accès réservé aux administrateurs.');
        }

        $request->validate([
            'nom' => 'required|string|max:255|unique:types_publications,nom,' . $id,
            'description' => 'nullable|string',
        ]);

        $type = TypesPublication::findOrFail($id);
        $type->nom = $request->nom;
        $type->description = $request->description;
        $type->save();

        return redirect()->route('admin.types-publications')
            ->with('success', 'Type de publication mis à jour avec succès !');
    }

    /**
     * Supprimer un type de publication
     */
    public function destroyTypePublication($id)
    {
        if (!session('user_id')) {
            return redirect()->route('login');
        }

        $admin = Utilisateur::find(session('user_id'));
        
        if (!$admin || !$admin->isAdmin()) {
            return redirect()->route('login')->with('error', 'Accès réservé aux administrateurs.');
        }

        $type = TypesPublication::findOrFail($id);
        $type->delete();

        return redirect()->route('admin.types-publications')
            ->with('success', 'Type de publication supprimé avec succès !');
    }

    /**
     * Afficher les statistiques des équipes
     */
    public function statistiquesEquipes()
    {
        if (!session('user_id')) {
            return redirect()->route('login')->with('error', 'Vous devez être connecté.');
        }

        $utilisateur = Utilisateur::find(session('user_id'));
        
        if (!$utilisateur || !$utilisateur->isAdmin()) {
            return redirect()->route('login')->with('error', 'Accès réservé aux administrateurs.');
        }

        $statistiques = StatistiquesEquipe::with('equipe')
            ->where('annee', date('Y'))
            ->orderBy('nombre_membres', 'desc')
            ->paginate(15);

        return view('admin.statistiques-equipes', compact('statistiques'));
    }
}
