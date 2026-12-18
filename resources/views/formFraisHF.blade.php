@extends('layout.master')

@section('content')
    <div>
        <form method="POST" action="{{ route('validFraisHF') }}"> <!-- Je ne sais pour quel raison le route ne fonctionnait pas j'ai donc décider de le remplacer par URL -->
            @csrf

            <h1>@if($fraisHF->id_fraishorsforfait )Modification @else Ajout @endif Frais Hors Forfait</h1>

            <input  type="hidden" name="idHF" value ="{{$fraisHF->id_fraishorsforfait}}">
            <input  type="hidden" name="id" value ="{{$id}}">
            <div class="col-md-12 card card-body bg-light">
                <div class="form-group">
                    <label class="col-md-3">Date</label>
                    <div class="col-md-6">
                        <input type="date" name="date" class="form-control"  value="{{ $fraisHF->date_fraishorsforfait }}" placeholder="jj / mm / aa" required>
                        <!-- J'ai convertit le type en date pluôt que texte car j'avais une erreur du à la conversion du format, j'ai donc penser que ce serait plus simple comme cela. -->
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-3">Libellé</label>
                    <div class="col-md-6">
                        <input type="text" name="libelle" class="form-control"  value="{{ $fraisHF->lib_fraishorsforfait }}">
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-3">Montant </label>
                    <div class="col-md-6">
                        <input type="number" name="montant" class="form-control" min="0" step="0.01" value="{{$fraisHF->montant_fraishorsforfait}}">
                    </div>


                </div>
                <hr>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-3">Valider</button>
                    <button type="reset" class="btn btn-secondary px-3">Annuler</button>
                    @if($fraisHF->id_fraishorsforfait)
                        <a href="{{ url('/supprimerFraisHF/' . $fraisHF->id_fraishorsforfait) }}"
                           id="suppr" class="btn btn-danger ms-auto"
                           onclick="return confirm('Supprimer le frais hors forfait ?')">
                            Supprimer
                        </a>
                    @endif

                </div>
            </div>
        </form>

        @if(isset($erreur))
            <div class="alert alert-danger" role="alert">{{ $erreur }}</div>
        @endif
    </div>
@endsection

