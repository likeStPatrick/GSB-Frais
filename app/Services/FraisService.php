<?php

namespace App\Services;

use App\Exceptions\UserException;
use App\Models\Frais;
use Illuminate\Database\QueryException;


class FraisService
{
    public function getListFrais($id_visiteur)
    {
        try {
            $liste = Frais::query()->where('id_visiteur', '=', $id_visiteur)->get();
            return $liste;
        } catch (QueryException $exception) {
            $userMessage = "Impossible d'acceder à la base de donnée";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }

    public function saveFrais($frais)
    {
        try{
        $frais->save();
        }catch (QueryException $exception){
            $userMessage = "Impossible d'acceder à la base de donnée";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }

    public function getFrais($id)
    {
        try {
            $frais = Frais::query()->find($id);
            return $frais;
        } catch (QueryException $exception) {
            $userMessage = "Impossible d'acceder à la base de donnée";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }
}
