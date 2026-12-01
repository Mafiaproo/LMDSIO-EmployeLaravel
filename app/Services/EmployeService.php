<?php

namespace App\Services;

use App\Exceptions\UserException;
use App\Models\Employe;
use Illuminate\Database\QueryException;

class EmployeService
{
    public function getListEmployes()
    {
        try
        {
            $liste = Employe::query()->select("employe.*", "equipe.libelle")->join('equipe', 'employe.numEqui', '=', 'equipe.numEqui')->orderBy('nom')->get();
        }
        catch (QueryException $e)
        {
            $userMessage = "Impossible d'accéder à la base de donnée.";
            throw new UserException($userMessage, $e->getMessage(), $e->getCode());
        }
        return $liste;
    }

    public function saveEmploye(Employe $employe)
    {
        try
        {
            $employe->save();
        }
        catch (QueryException $e)
        {
            $userMessage = "Une erreur est survenue lors de l'enregistrement de l'employe.";
            throw new UserException($userMessage, $e->getMessage(), $e->getCode());
        }
    }

    public function getEmploye(string $id)
    {
        try
        {
            $employe = Employe::query()->find($id);
            return $employe;
        }
        catch (QueryException $e)
        {
            $userMessage = "Une erreur est survenue lors de la récupération de l'employe.";
            throw new UserException($userMessage, $e->getMessage(), $e->getCode());
        }
    }
}
