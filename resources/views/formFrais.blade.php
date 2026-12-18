@extends('layout.master')

@section('content')
    <div>
    <form method="POST" action="{{ url('/validerFrais') }}">
        @csrf

        <h1>@if($frais->id_frais)Modification @else Ajout @endif Fiche frais</h1>
        <input type="hidden" name="id" value ="{{$frais->id_frais}}">
        <div class="col-md-12 card card-body bg-light">
            <div class="form-group">
                <label class="col-md-3">Mois</label>
                <div class="col-md-6">
                    <input type="text" name="mois" class="form-control" maxlength="7" value="{{ $frais->anneemois }}" placeholder="AAAA-MM" required>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3">Titre</label>
                <div class="col-md-6">
                    <input type="text" name="titre" class="form-control"  value="{{ $frais->titre }}">
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3">Montant saisi</label>
                <div class="col-md-6">
                    <input type="number" name="total" class="form-control " min="0" step="0.01" value="" disabled>
                </div>
                <div class="col-md-12 col-md-offset-3"></div>
                    <a href=" {{url('/listerFraisHF/'.$frais->id_frais)}}" class="btn btn-info @if(!$frais->id_frais)disabled @endif" >Frais hors forfait</a>
                    <a href=" " class="btn btn-info @if(!$frais->id_frais)disabled @endif">Frais au forfait</a>
            </div>
            <div class="form-group">
                <label class="col-md-3">Nb justificatifs</label>
                <div class="col-md-6">
                    <input type="number" name="nbjustif" class="form-control" min="0" value="{{ $frais->nbjustificatifs }}">
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3">Montant validé</label>
                <div class="col-md-6">
                    <input type="number" name="valide" class="form-control" min="0" step="0.01" value="{{$frais->montantvalide}}">
                </div>


            </div>
            <div class="form-group">
                <label class="col-md-3">Etat</label>
                <div class="col-md-6">
                    <select name="id_etat" class="form-control">
                        @foreach($etats as $etat)
                            <option value="{{ $etat->id_etat }}" @selected($frais->id_etat == $etat->id_etat)>
                                {{ $etat->lib_etat }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <hr>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-3">Valider</button>
                <button type="reset" class="btn btn-secondary px-3">Annuler</button>
                @if($frais->id_frais)
                <a href="{{ url('/supprimerFrais/'.$frais->id_frais) }}"
                   id="suppr" class="btn btn-danger ms-auto"
                   onclick="return confirm('Supprimer cette fiche de frais ?')">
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
