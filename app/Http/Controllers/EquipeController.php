<?php

namespace App\Http\Controllers;

use App\Exceptions\UserException;
use App\Models\Equipe;
use App\Services\EquipesService;
use Exception;
use Illuminate\Http\Request;

class EquipeController extends Controller
{
    //
    public function listEquipes()
    {
        try {
            $service = new EquipesService();

            $equipes = $service->getAllEquipes();

            return view('showEquipe', compact('equipes'));
        }
        catch (Exception $exception)
        {
            return view('error', compact('exception'));
        }
    }

    public function ajoutEquipe()
    {
        try {
            $equipe = new Equipe();
            return view('formEquipe', compact('equipe'));
        }
        catch (Exception $exception)
        {
            return view('error', compact('exception'));
        }
    }

    public function validerEquipe(Request $req)
    {
        try {
            $eq_id = $req->input('id');

            if ($eq_id)
            {
                $service = new EquipesService();

                $equipe = $service->getEquipe($eq_id);
            }
            else
            {
                $equipe = new Equipe();
            }

            $equipe->code = $req->input('code');
            $equipe->libelle = $req->input('libelle');
            $equipe->secteur = $req->input('secteur');

            $equipe->save();

            return redirect(url('listerEquipes'));
        }
        catch (Exception $exception)
        {
            return view('error', compact('exception'));
        }
    }

    public function modifEquipe(string $id)
    {
        try {
            $service = new EquipesService();

            $equipe = $service->getEquipe($id);

            return view('formEquipe', compact('equipe'));
        }
        catch (Exception $exception)
        {
            return view('error', compact('exception'));
        }
    }



}
