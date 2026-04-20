<?php

namespace App\Services;

use App\Exceptions\UserException;
use App\Models\Equipe;
use Illuminate\Database\QueryException;

class EquipeService
{
    public function getListEquip()
    {
        try{
            $liste=Equipe::query()->select()->orderBy('numEqu')->get();
        }catch(QueryException $exception){
            $userMessage="Impossible d'acceder a la base de donnees.";
            throw new UserException($userMessage, $exception->getMessage(),$exception->getCode());
        }
        return $liste;
    }

    public function saveEquip(Equipe $equipe){
        $equipe->save();
    }

    public function getEquip($numEqu){
        $equipe=Equipe::query()->find($numEqu);
        return $equipe;
    }
}
