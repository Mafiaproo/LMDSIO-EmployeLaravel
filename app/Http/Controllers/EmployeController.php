<?php

namespace App\Http\Controllers;

use App\Models\Employe;
use App\Services\EmployeService;
use App\Services\EquipesService;
use Illuminate\Http\Request;

class EmployeController extends Controller
{
    public function listEmployes()
    {
        try
        {
            $service = new EmployeService();

            $employes = $service->getListEmployes();

            return view('listEmployes', compact('employes'));
        }
        catch (\Exception $exception)
        {
            return view('error', compact('exception'));
        }
    }

    public function addEmploye()
    {
        try
        {
            $service = new EquipesService();
            $equipes = $service->getAllEquipes();

            $employe = new Employe();

            return view('formEmploye', compact('employe', 'equipes'));
        }
        catch (\Exception $exception)
        {
            return view('error', compact('exception'));
        }
    }

    public function validerEmploye(Request $request)
    {
        try
        {
            $service = new EmployeService();
            $id = $request->input('id');
            if ($id) {
                $employe = $service->getEmploye($id);
            } else {
                $employe = new Employe();
            }

            $employe->civilite = $request->input('civil');
            $employe->prenom = $request->input('prenom');
            $employe->nom = $request->input('nom');
            $pwd = $request->input('mdp');
            if (strlen($pwd) > 0) {
                $employe->pwd = password_hash($request->input('mdp'), PASSWORD_DEFAULT);
            }
            $employe->profil = $request->input('profil');
            $employe->interet = $request->input('interet');
            $employe->message = $request->input('msg');

            $employe->numEqui = $request->input('equipe');

            $service->saveEmploye($employe);

            return view('home');
        }
        catch (\Exception $exception)
        {
            return view('error', compact('exception'));
        }
    }

    public function editEmploye(string $id)
    {
        try
        {

            $serviceempl = new EmployeService();
            $serviceequi = new EquipesService();

            $employe = $serviceempl->getEmploye($id);
            $equipes = $serviceequi->getAllEquipes();

            return view('formEmploye', compact('employe', 'equipes'));
        }
        catch (\Exception $exception)
        {
            return view('error', compact('exception'));
        }
    }
}
