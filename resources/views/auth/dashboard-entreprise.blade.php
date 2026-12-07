@extends('layouts.app')

@section('content')
    <div style="max-width: 900px; margin: 0 auto;">
        <h1>Tableau de bord Entreprise</h1>

        @if(session('success'))
            <x-alerte type="success">
                {{ session('success') }}
            </x-alerte>
        @else
            <x-alerte type="success">
                Connexion réussie ! Bienvenue sur votre espace professionnel, <strong>{{ $entreprise->nomEntreprise }}</strong>.
            </x-alerte>
        @endif

        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 30px; margin-bottom: 15px;">
            <h2 style="margin: 0;">Mes emplacements sur la carte ({{ $points->count() }})</h2>
            <a href="{{ route('entreprise.carte') }}"
               style="padding: 10px 15px; background: #28a745; color: white; text-decoration: none; border-radius: 4px; font-weight: bold;">
                + Ajouter un point
            </a>
        </div>

        @if($points->isEmpty())
            <x-alerte type="info">
                Vous n'avez encore placé aucun point sur la carte. Cliquez sur « + Ajouter un point » pour référencer votre entreprise.
            </x-alerte>
        @else
            <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
                <thead>
                    <tr style="background: #333; color: white; text-align: left;">
                        <th style="padding: 10px; border: 1px solid #ddd;">Nom de l'emplacement</th>
                        <th style="padding: 10px; border: 1px solid #ddd;">Adresse</th>
                        <th style="padding: 10px; border: 1px solid #ddd;">Coordonnées</th>
                        <th style="padding: 10px; border: 1px solid #ddd; text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($points as $index => $point)
                        <tr>
                            <td style="padding: 10px; border: 1px solid #ddd;">
                                <strong>{{ $point->nomPoint ?: 'Point ' . ($index + 1) }}</strong>
                            </td>
                            <td class="adresse-cell"
                                data-lat="{{ $point->latEntreprise }}"
                                data-lng="{{ $point->longEntreprise }}"
                                data-missing="{{ empty($point->adressePoint) ? '1' : '0' }}"
                                style="padding: 10px; border: 1px solid #ddd;">
                                {{ $point->adressePoint ?: 'Chargement de l\'adresse...' }}
                            </td>
                            <td style="padding: 10px; border: 1px solid #ddd;">
                                {{ $point->latEntreprise }}, {{ $point->longEntreprise }}
                            </td>
                            <td style="padding: 10px; border: 1px solid #ddd; text-align: center;">
                                <form action="{{ route('entreprise.carte.destroy', $point->idPoint) }}" method="POST"
                                      onsubmit="return confirm('Voulez-vous vraiment supprimer ce point de la carte ?');"
                                      style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            style="padding: 6px 12px; background: #d32f2f; color: white; border: none; border-radius: 4px; cursor: pointer;">
                                        Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <script>
        //remplit les adresse emails automatiquement 
        document.addEventListener('DOMContentLoaded', function () {
            var cells = document.querySelectorAll('.adresse-cell[data-missing="1"]');

            cells.forEach(function (cell, index) {
                var lat = cell.dataset.lat;
                var lng = cell.dataset.lng;

                setTimeout(function () {
                    //convertit lat et long et adresse
                    fetch('https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=' + lat + '&lon=' + lng + '&accept-language=fr')
                        .then(function (r) { return r.json(); })
                        .then(function (data) {
                            //refait l'adresse
                            var a = data.address || {};
                            var rue = [a.house_number, a.road].filter(Boolean).join(' ');
                            var ville = a.city || a.town || a.village || a.municipality || a.hamlet || '';
                            var cpVille = [a.postcode, ville].filter(Boolean).join(' ');
                            var resultat = [rue, cpVille].filter(Boolean).join(', ');

                            //resultat ou non renseigné 
                            cell.textContent = resultat || 'Non renseignée';
                        })
                        .catch(function () {
                            cell.textContent = 'Non renseignée';
                        });
                }, index * 500);
            });
        });
    </script>
@endsection