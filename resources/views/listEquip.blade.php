@extends('layouts.master')

@section('content')
    <div class="container">
        <h1>Liste des equipes</h1>
    </div>
    <table class="table table-bordered table-striped">
        <thead>
        <tr>
            <th>Code</th>
            <th>Libellé</th>
            <th>Secteur</th>
            <th>Modifier</th>
        </tr>
        </thead>
        @foreach($equipe as $equ)
            <tr>
                <td>{{$equ->code}}</td>
                <td>{{$equ->libelle}}</td>
                <td>{{$equ->secteur}}</td>
                <td><a href="{{url('/editerEquipe/'.$equ->numEqu)}}">Afficher</a></td>
            </tr>
        @endforeach
    </table>
@endsection
