@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="mb-4">Liste des Filières</h2>

    <!-- Button ajouter filiere -->
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalAdd">
        Ajouter une filière
    </button>

    <!-- Tableau -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Code</th>
                <th>Label</th>
                <th>Description</th>
            </tr>
        </thead>

        <tbody>
            @csrf
            @foreach ($filieres as $filiere)
                <tr>
                    <td>{{ $filiere->code_filiere }}</td>
                    <td>{{ $filiere->label_filiere }}</td>
                    <td>{{ $filiere->desc_filiere }}</td>
                    <td>
                        <!-- Bouton Modifier -->
                        <button class="btn btn-warning btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#modalEdit{{ $filiere->code_filiere }}">
                            Modifier
                        </button>

                        <!-- Bouton Supprimer -->
                        <button class="btn btn-danger btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#modalDelete{{ $filiere->code_filiere }}">
                            Supprimer
                        </button>
                    </td>
                </tr>

                <!-- Modal Modifier -->
                <div class="modal fade" id="modalEdit{{ $filiere->code_filiere }}">
                    <div class="modal-dialog">
                        <div class="modal-content">

                            <form action="{{ route('filieres.update', $filiere->code_filiere) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="modal-header">
                                    <h5 class="modal-title">Modifier la filière</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">
                                    <label>Nom</label>
                                    <input type="text" name="nom" class="form-control"
                                           value="{{ $filiere->code_filiere }}" required>
                                    <label>Label filiere</label>
                                    <input type="text" name="nom" class="form-control"
                                           value="{{ $filiere->label_filiere }}" required>
                                    <label>Description filiere</label>
                                    <input type="text" name="nom" class="form-control"
                                           value="{{ $filiere->desc_filiere }}" required>
                                </div>

                                <div class="modal-footer">
                                    <button class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                                    <button class="btn btn-primary" type="submit">Enregistrer</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Modal Supprimer -->
                <div class="modal fade" id="modalDelete{{ $filiere->code_filiere }}">
                    <div class="modal-dialog">
                        <div class="modal-content">

                            <form action="{{ route('filieres.destroy', $filiere->code_filiere) }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <div class="modal-header">
                                    <h5 class="modal-title">Confirmer la suppression</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">
                                    Voulez-vous vraiment supprimer la filière <strong>{{ $filiere->code_filiere }}</strong> ?
                                </div>

                                <div class="modal-footer">
                                    <button class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                    <button class="btn btn-danger" type="submit">Supprimer</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </tbody>
    </table>
</div>


<!-- Modal Ajouter -->
<div class="modal fade" id="modalAdd">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('filieres.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Ajouter une filière</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label>Code filiere</label>
                    <input type="text" name="code_filiere" class="form-control" required>
                    <label>Label filiere</label>
                    <input type="text" name="label_filiere" class="form-control" required>
                    <label>Description filiere</label>
                    <input type="text" name="desc_filiere" class="form-control" required>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    <button class="btn btn-success" type="submit">Ajouter</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
