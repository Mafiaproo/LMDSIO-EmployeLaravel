@extends('layouts.master')

@section('content')

    <form method="POST" action="{{ url('/validerEquipe') }}">
        {{ csrf_field() }}

        <input type="hidden" name="id" value="{{ $equipe->numEqui }}" readonly>

        <h1>@if($equipe->numEqui) Fiche @else Ajout @endif d'une equipe</h1>
        <div class="col-md-12 card card-body bg-light">
            <div class="form-group">
                <label class="col-md-3">Code :<span class="champ-obli">* requis</span></label>
                <input type="text" name="code" id="code" max="5" min="5" value="{{ $equipe->code }}" required>
            </div>
            <div class="form-group">
                <label class="col-md-3">Libelle :<span class="champ-obli">* requis</span></label>
                <div class="col-md-6">
                    <input type="text" name="libelle" value="{{ $equipe->libelle }}" class="form-control" required>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3">Secteur :<span class="champ-obli">* requis</span></label>
                <div class="col-md-6">
                    <input type="text" name="secteur" value="{{ $equipe->secteur }}" class="form-control" required>
                </div>
            </div>
            <div class="form-group">
                <div class="col-md-12 col-md-offset-3">
                    <button type="submit" class="btn btn-primary">
                        Valider
                    </button>
                    <button type="button" class="btn btn-secondary" onclick="if (confirm('Annuler la saisie ?')) window.location='{{ url('/') }}">
                        Annuler
                    </button>
                </div>
            </div>

        </div>
    </form>

@endsection
