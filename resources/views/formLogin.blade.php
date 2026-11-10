@extends('layout.master')

@section('content')
    <div class="container mt-5 pt-4">
        <h1 class="display-6 mb-4">Authentification</h1>

        <div class="card p-4 shadow-sm border rounded">
            <form action="{{ url('/authentifier') }}" method="POST">
                @csrf

                <!-- Champ Identifiant -->
                <div class="mb-3">
                    <label for="login" class="form-label">Identifiant</label>
                    <input type="text"
                           class="form-control"
                           id="login"
                           name="login"
                           placeholder="votre identifiant"
                           autocomplete="username"
                           required>
                </div>

                <!-- Champ Mot de passe -->
                <div class="mb-4">
                    <label for="pwd" class="form-label">Mot de passe</label>
                    <input type="password"
                           class="form-control"
                           id="pwd"
                           name="pwd"
                           placeholder="votre mot de passe"
                           autocomplete="current-password"
                           required>
                </div>

                <hr class="my-3 text-secondary opacity-25">

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-3">Se connecter</button>
                    <button type="reset" class="btn btn-secondary px-3">Annuler</button>
                </div>
            </form>
        </div>

        @if (isset($erreur))
            <div class="alert alert-danger mt-3" role="alert">
                {{ $erreur }}
            </div>
        @endif
    </div>
@endsection
