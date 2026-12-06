<?php

namespace App\Http\Controllers;

use App\Models\FraisHF;
use App\Services\FraisService;
use App\Services\FraisHFService;
use Illuminate\Http\Request;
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
        try {

        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }

    }



}
