<?php

namespace App\Services;

use App\Exception\UserException;
use Illuminate\Database\QueryException;
use App\Models\FraisHF;
class FraisHFService
{
    public function getListFraisHF($id)
    {
        try {
            $liste = FraisHF::query()
                ->select('fraishorsforfait.*', 'fraishorsforfait.lib_fraishorsforfait')
                ->join('frais', 'fraishorsforfait.id_frais', '=', 'frais.id_frais')
                ->where('fraishorsforfait.id_frais', '=', $id)
                ->orderBy('fraishorsforfait.date_fraishorsforfait', 'desc')
                ->orderBy('fraishorsforfait.id_frais', 'desc')
                ->get();
            return $liste;

        } catch (QueryException $exception) {
            $userMessage = "Impossible d'acceder à la base de donnée";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }

    }

    public function getFraisHF($idHF)
    {
        try {
            $fraisHF = FraisHF::query()->find($idHF);
            return $fraisHF;

        } catch (QueryException $exception) {
            $userMessage = "Impossible d'acceder à la base de donnée";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }

    public function saveFraisHF(FraisHF $fraisHF)
    {
        try {
            $fraisHF->save();

        } catch (QueryException $exception) {
            $userMessage = "Impossible d'acceder à la base de donnée";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }

    public function deleteFraisHF($idHF)
    {
        try {
            $fraisHF = FraisHF::query()->find($idHF);
            if ($fraisHF){
                $fraisHF->delete();
            }

        } catch (QueryException $exception) {
            $userMessage = "Impossible d'acceder à la base de donnée";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }

    public function getTotalHF($id)
    {
        try {
            $totalHF=FraisHF::query()
                ->where('id_frais', '=', $id)
                ->sum('montant_fraishorsforfait');
            return $totalHF;

        } catch (QueryException $exception) {
            $userMessage = "Impossible d'acceder à la base de donnée";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }

}
