<?php


namespace App\Services;

use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Session;
use App\Models\Visiteur;
use App\Models\Frais;
use App\Exceptions\UserException;

class VisiteurService
{
    public function signIn($login, $pwd)
    {
        try {
            $visiteur = Visiteur::query()->where('login_visiteur', '=', $login)->first();
            if ($visiteur && $visiteur->pwd_visiteur == $pwd) {
                Session::put('id_visiteur', $visiteur->id_visiteur);
                Session::put('visiteur', "$visiteur->prenom_visiteur $visiteur->nom_visiteur");
                return true;
            }
            return false;
        } catch (QueryException $exception) {
            $userMessage = "Impossible d'acceder à la base de donnée";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }

    public function signOut()
    {
        try {
            Session::remove('id_visiteur');
        } catch (QueryException $exception) {
            $userMessage = "Impossible d'acceder à la base de donnée";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }
}

