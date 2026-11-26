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
        <td></td>
        <td>{{$frais->nbjustificatifs}}</td>
        <td>{{$frais->montantvalide}}</td>
        <td>{{$frais->id_etat}}</td>
        <td><a href="{{ url('/editerFrais/'.$frais->id_frais) }}" method="POST">modifier</a></td>
            </tr>
        @endforeach
        </tbody>


    </table>


</div>
@endsection
