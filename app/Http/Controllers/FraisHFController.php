<?php

namespace App\Http\Controllers;

use App\Models\FraisHF;
use App\Services\FraisService;
use App\Services\FraisHFService;
use Illuminate\Http\Request;
use App\Models\Frais;
use Exception;
use Illuminate\Support\Facades\Session;

class FraisHFController extends Controller
{
    public function listFraisHF($id)
    {
        try {
            $service = new FraisService();
            $frais = $service->getFrais($id);
            $serviceHF = new FraisHFService();
            $listeHF = $serviceHF->getListFraisHF($id);
            $totalHF = $serviceHF->getTotalHF($id);
            return view('listFraisHF', compact('frais','listeHF', 'totalHF'));

        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }

    }

    public function addFraisHF($id)
    {
        try {
            ;
            $fraisHF=new FraisHF();

            //$fraisHF->date_fraishorsforfait = date('Y-m-d');
            return view('formFraisHF',compact('id','fraisHF'));

        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }

    }

    public function editFraisHF($idHF)
    {
        try {
            $service=new FraisHFService();
            $fraisHF=$service->getFraisHF($idHF);
            if(!$fraisHF){
                return redirect('/listerFrais')->with('erreur', 'Frais hors forfait introuvable.');
            }
                $id = $fraisHF->id_frais;


            return view('formFraisHF',compact('fraisHF','idHF','id'));

        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }

    }

    public function validFraisHF(Request $request)
    {
        try {
            $serviceHF = new FraisHFService();
            $idHF = $request->input('idHF');
            $id= $request->input('id');

            if ($idHF) {
                $fraisHF = $serviceHF->getFraisHF($idHF);
            } else {
                $fraisHF = new FraisHF();
                $fraisHF->id_frais = $id;
            }

            $fraisHF->date_fraishorsforfait = $request->input('date');
            $fraisHF->lib_fraishorsforfait = $request->input('libelle');
            $fraisHF->montant_fraishorsforfait = $request->input('montant');

            $serviceHF->saveFraisHF($fraisHF);

            return redirect('/listerFraisHF/' . $fraisHF->id_frais);
        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }
    }
    public function removeFraisHF($idFraisHF){
        try {
            $service = new FraisHFService();
            $service->deleteFraisHF($idFraisHF);
            return back();
        } catch (Exception $exception) {
            if ($exception->getCode() == 23000) {
                Session::put('erreur', $exception->getUserMessage());
                return back();
            } else {

                return view('error', compact('exception'));
            }
        }

    }


}
