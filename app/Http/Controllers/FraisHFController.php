<?php

namespace App\Http\Controllers;

use App\Models\FraisHF;
use App\Services\FraisService;
use App\Services\FraisHFService;
use Illuminate\Http\Request;
use App\Models\Frais;
use Exception;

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
            $fraisHF->date_fraishorsforfait = date('d-m-Y');
            return view('formFraisHF',compact('fraisHF','id'));

        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }

    }

    public function editFraisHF($idHF)
    {
        try {

        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }

    }

    public function validFraisHF(Request $request)
    {
        $service = new FraisHFService();
        $frais=new Frais();
        $id = $request->input('id');
        $idHF = $request->input('idHF');
        try {
            if($idHF) {
                $fraisHF= $service->getFraisHF($idHF);
            }else{
                $fraisHF = new FraisHF();
                $fraisHF->id_frais =$id;
            }
            $fraisHF->date_fraishorsforfait = $request->input('date');
            $fraisHF->lib_fraishorsforfait = $request->input('libelle');
            $fraisHF->montant_fraishorsforfait = $request->input('montant');
            $service->saveFraisHF($fraisHF);
            return redirect(route('listerFraisHF', $fraisHF->id_frais),compact('frais'));


        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }

    }



}
