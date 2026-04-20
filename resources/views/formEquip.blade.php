@extends("layouts.master")

@section('content')
    <form method="POST" action="{{url('/validerEquipe')}}">
        {{csrf_field()}}
        <input type="hidden" name="numEqu" value="{{$equipe->numEqu}}">
        <h1>@if ($equipe->numEqu)Fiche @else Ajout @endif d'une equipe</h1>
        <div class="col-md-12 card card-body bg-light">

            <div class="form-group">
                <label class="col-md-3">Code</label>
                <div class="col-md-6">
                    <input type="text" name="code" value="{{$equipe->code}}" class="form-control">
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3">Libellé</label>
                <div class="col-md-6">
                    <input type="text" name="libelle" value="{{$equipe->libelle}}" class="form-control">
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-6">Secteur :</label>
                <div class="col-md-6">
                    <p><input type="radio" name="secteur" value="vente" @if ($equipe->secteur=="vente") checked @endif/> Vente</p>
                    <p><input type="radio" name="secteur" value="prod"  @if ($equipe->secteur=="prod") checked @endif/> Production</p>
                    <p><input type="radio" name="secteur" value="admin" @if ($equipe->secteur=="admin") checked @endif/> Administration</p>
                </div>
            </div>

            <div class="form-group">
                <div class="col-md-12 col-md-offset-3">
                    <button type="submit" class="btn btn-primary">
                        Valider
                    </button>
                    <button type="button" class="btn btn-secondary"
                            onclick="if (confirm('Annuler la saisie ?')) windows.location='{{url('/')}}'">
                        Annuler
                    </button>
                </div>
            </div>


        </div>
    </form>
@endsection
