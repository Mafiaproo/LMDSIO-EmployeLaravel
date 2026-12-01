@extends('layouts.master')

@section('content')
    <div class="container">
        <h1>Liste des equipes</h1>
    </div>
    <table class="table table-bordered table-striped">
        <thead>
        <tr>
            <th>Code</th>
            <th>Libelle</th>
            <th>Secteur</th>
            <th>Actions</th>
        </tr>
        </thead>
        @foreach($equipes as $equi)
            <tr>
                <td>{{ $equi->code }}</td>
                <td>{{ $equi->libelle }}</td>
                <td>{{ $equi->secteur }}</td>

                <td><a href="{{ url('/editerEquipe/' . $equi->numEqui) }}">Afficher</a></td>
            </tr>

        @endforeach
    </table>
@endsection
