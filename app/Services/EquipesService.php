<?php

namespace App\Services;

use App\Exceptions\UserException;
use App\Models\Equipe;
use Illuminate\Database\QueryException;

class EquipesService
{

    public function getAllEquipes()
    {
        try {
            $equipes = Equipe::query()->get();

            return $equipes;
        }
        catch (QueryException $qe)
        {
            $useMessage = 'Une erreur est survenue lors de la récupération des equipes.';
            throw new UserException($useMessage, $qe->getMessage(), $qe->getCode());
        }
    }

    public function getEquipe(mixed $eq_id)
    {
        try {
            $equipe = Equipe::query()->find($eq_id);

            return $equipe;
        }
        catch (QueryException $qe)
        {
            $useMessage = 'Une erreur est survenue lors de la récupération le l\'equipes.';
            throw new UserException($useMessage, $qe->getMessage(), $qe->getCode());
        }
    }
}
