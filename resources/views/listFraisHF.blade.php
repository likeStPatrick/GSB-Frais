@extends('layout.master')
@section('content')
</header>
<div>
    <h1>Frais Hors Forfait de la fiche : {{ $frais->anneemois }} /</h1>

    <table class="table table-bordered table-striped">
        <thead>


        <tr>
            <th>Date</th>
            <th>Libellé</th>
            <th>Montant</th>
            <th> </th>
            <th></th>

        </tr>
        </thead>

        <tbody>
@foreach($listeHF as $fraisHF)
    <tr>
        <td>{{$fraisHF->date_fraishorsforfait}}</td>
        <td>{{$fraisHF->lib_fraishorsforfait}}</td>
        <td>{{$fraisHF->montant_fraishorsforfait}}</td>
        <td><a href="{{ url('/editerFraisHF/'.$fraisHF->id_fraishorsforfait) }}"  title="Modifier"><i class="bi bi-pencil"></i></a></a></td>

        <td class="text-center">
            @if($fraisHF->id_fraishorsforfait)
                <a href="{{ url('/supprimerFraisHF/' . $fraisHF->id_fraishorsforfait) }}"
                   class="text-danger"
                   onclick="return confirm('Supprimer ce frais hors forfait ?')"
                   title="Supprimer">
                    <i class="bi bi-trash"></i>
                </a>
            @endif
        </td>
    </tr>
    @endforeach
        <tr>
            <th colspan="2" class="text-end">Montant total</th>
            <th class="text-end">{{$totalHF}}</th>
            <th colspan="2" class="text-end"></th>

        </tr>
    </tbody>


    </table>
    <a href="{{ url('/ajouterFraisHF/'.$frais->id_frais) }}" id="ajout" class="btn btn-primary">Ajouter</a>
    <a href="{{ url('/listerFrais') }}" id="retour" class="btn btn-secondary">Retour</a>

    </div>
    @endsection

