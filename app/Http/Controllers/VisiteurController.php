<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\VisiteurService;
use Exception;

class  VisiteurController
{
    function login()
    {
        return view('formLogin');
    }

    public function auth(Request $request)
    {
        try {
            $login = $request->input('login');
            $pwd = $request->input('pwd');

            $service = new VisiteurService();
            if ($service->signIn($login, $pwd)) {
                return redirect(url('/'));
            } else {
                $erreur = "Identifiant ou mot de passe incorrect";
                return view('formLogin', compact('erreur'));
            }
        } catch (Exception $exception) {
            return view('error', compact('exception'));

        }
    }


    public function logout()
    {
        try {
            $service = new VisiteurService();
            $service->signOut();
            return redirect(url('/connecter'));
        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }
    }
}

