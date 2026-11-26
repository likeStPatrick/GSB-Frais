<?php

namespace App\Services;

use App\Models\Frais;


class FraisService
{
    function getListFrais($id_visiteur)
    {
        $liste = Frais::query()->where('id_visiteur', '=', $id_visiteur)->get();
        return $liste;
    }
    function saveFrais($frais){
        $frais->save();
    }
    function getFrais($id){
        $frais = Frais::query()->find($id);
        return $frais;
    }


}
