@extends('layout.master')
@section('content')
    <header>
    <title> Liste des fiches de frais</title>
    </header>
<div>

    <table class="table table-bordered table-striped">
        <thead>


        <tr>
            <th>Mois</th>
            <th>Titre</th>
            <th>Modification</th>
            <th> Montant saisi</th>
            <th>Nb justicatifs</th>
            <th>Montant validé</th>
            <th>Etat</th>
            <th>Modifier</th>
        </tr>
        </thead>

        <tbody>
        @foreach($fiches as $frais)
            <tr>
        <td>{{$frais->anneemois}}</td>
                <td>{{$frais->titre}}</td>
        <td>{{$frais->datemodification}}</td>
        <td></td>
        <td>{{$frais->nbjustificatifs}}</td>
        <td>{{$frais->montantvalide}}</td>
        <td>{{ $frais->lib_etat }}</td>
        <td><a href="{{ url('/editerFrais/'.$frais->id_frais) }}" method="POST">modifier</a></td>

            </tr>
        @endforeach

        </tbody>


    </table>


        <p><a href="{{ url('/listerFraisHF/'.$frais->id_frais=1) }}">Hors forfait</a></p>

</div>
@endsection
