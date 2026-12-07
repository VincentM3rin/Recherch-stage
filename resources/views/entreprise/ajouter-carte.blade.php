@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@section('content')
    <div style="max-width: 800px; margin: 0 auto;">
        <h1>Ajouter un emplacement sur la carte</h1>
        <p>Entreprise : <strong>{{ $entreprise->nomEntreprise }}</strong> ({{ $entreprise->villeEntreprise }})</p>

        <x-alerte type="info">
            Cliquez sur la carte <strong>ou recherchez une adresse</strong> pour positionner un nouveau marqueur.
        </x-alerte>

        <!-- Bloc de recherche par adresse -->
        <div style="border: 1px solid #ccc; padding: 15px; border-radius: 5px; margin-bottom: 20px; background: #f9f9f9;">
            <label style="display: block; font-weight: bold; margin-bottom: 8px;">Rechercher par adresse</label>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <input type="text" id="search-adresse" placeholder="Adresse (ex: 10 rue de la République)" 
                       style="flex: 2; min-width: 200px; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                <input type="text" id="search-cp" placeholder="Code postal (ex: 13002)" 
                       style="flex: 1; min-width: 110px; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                <input type="text" id="search-ville" placeholder="Ville (ex: Marseille)" 
                       style="flex: 1; min-width: 140px; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                <button type="button" id="btn-rechercher-adresse" 
                        style="padding: 8px 15px; background: #0066cc; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;">
                    Placer le point
                </button>
            </div>
            <small id="search-status" style="display: block; margin-top: 6px; color: #555;"></small>
        </div>

        <div id="map-picker"
             data-existing-points="{{ json_encode($entreprise->points) }}"
             style="height: 350px; width: 100%; border-radius: 6px; border: 1px solid #ccc; margin-bottom: 20px;">
        </div>

        <form action="{{ route('entreprise.carte.store') }}" method="POST" style="border: 1px solid #ccc; padding: 20px; border-radius: 5px;">
            @csrf
            <div style="display: flex; gap: 15px;">
                <div style="flex: 1;">
                    <x-input name="nomPoint" label="Nom de l'emplacement (ex: Siège social, Agence Nord)" type="text" :value="old('nomPoint')" placeholder="Optionnel (sinon Emplacement #X)" />
                </div>
                <div style="flex: 1;">
                    <x-input name="adressePoint" label="Adresse complète" type="text" :value="old('adressePoint')" placeholder="Ex: 10 rue de la République, 13002 Marseille" />
                </div>
            </div>

            <div style="display: flex; gap: 15px;">
                <div style="flex: 1;">
                    <x-input name="latEntreprise" label="Latitude" type="text" :value="old('latEntreprise')" required />
                </div>
                <div style="flex: 1;">
                    <x-input name="longEntreprise" label="Longitude" type="text" :value="old('longEntreprise')" required />
                </div>
            </div>

            <button type="submit" style="padding: 10px 15px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer;">
                Enregistrer ce point
            </button>
            <a href="{{ route('entreprise.dashboard') }}" style="margin-left: 10px; color: #555;">Retour au tableau de bord</a>
        </form>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var mapElement = document.getElementById('map-picker');
            var existingPoints = JSON.parse(mapElement.dataset.existingPoints || '[]');

            var map = L.map('map-picker').setView([46.603354, 1.888334], 6);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap'
            }).addTo(map);

            // Affichage des points déjà enregistrés avec leur nom et adresse
            existingPoints.forEach(function (pt, index) {
                var titre = pt.nomPoint ? pt.nomPoint : ("Emplacement #" + (index + 1));
                var desc = pt.adressePoint ? ("<br><small>" + pt.adressePoint + "</small>") : "";
                L.marker([pt.latEntreprise, pt.longEntreprise])
                    .addTo(map)
                    .bindPopup("<b>" + titre + "</b>" + desc);
            });

            var newMarker = null;

            function majPopupNouveauMarqueur() {
                if (!newMarker) return;
                var nom = document.getElementById('nomPoint').value.trim() || "Nouveau point";
                var adr = document.getElementById('adressePoint').value.trim();
                var contenu = "<b>" + nom + "</b>" + (adr ? "<br><small>" + adr + "</small>" : "");
                newMarker.setPopupContent(contenu).openPopup();
            }

            function placerMarqueur(lat, lng, zoomer, adresseFormatee) {
                var latFixed = parseFloat(lat).toFixed(6);
                var lngFixed = parseFloat(lng).toFixed(6);

                document.getElementById('latEntreprise').value = latFixed;
                document.getElementById('longEntreprise').value = lngFixed;

                if (adresseFormatee) {
                    document.getElementById('adressePoint').value = adresseFormatee;
                }

                var latlng = [latFixed, lngFixed];

                if (newMarker) {
                    newMarker.setLatLng(latlng);
                } else {
                    newMarker = L.marker(latlng).addTo(map).bindPopup("");
                }
                majPopupNouveauMarqueur();

                if (zoomer) {
                    map.setView(latlng, 16);
                }
            }

            // Met à jour la bulle en direct si l'utilisateur tape le nom ou modifie l'adresse
            document.getElementById('nomPoint').addEventListener('input', majPopupNouveauMarqueur);
            document.getElementById('adressePoint').addEventListener('input', majPopupNouveauMarqueur);

            // 1. Clic sur la carte + récupération automatique de l'adresse
            map.on('click', function (e) {
                placerMarqueur(e.latlng.lat, e.latlng.lng, false, null);

                var champAdresse = document.getElementById('adressePoint');
                var btnSubmit = document.querySelector('form[action*="carte"] button[type="submit"]');

                champAdresse.value = "Recherche de l'adresse en cours...";
                if (btnSubmit) btnSubmit.disabled = true;

                fetch('https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=' + e.latlng.lat + '&lon=' + e.latlng.lng + '&accept-language=fr')
                    .then(function (r) { return r.json(); })
                    .then(function (data) {
                        var adresseComplete = '';
                        if (data && data.address) {
                            var a = data.address;
                            var rue = [a.house_number, a.road || a.pedestrian || a.industrial || a.suburb].filter(Boolean).join(' ');
                            var ville = a.city || a.town || a.village || a.municipality || a.hamlet || '';
                            var cpVille = [a.postcode, ville].filter(Boolean).join(' ');
                            adresseComplete = [rue, cpVille].filter(Boolean).join(', ');
                        }
                        if (!adresseComplete && data && data.display_name) {
                            adresseComplete = data.display_name.split(',').slice(0, 3).join(',');
                        }
                        champAdresse.value = adresseComplete;
                        majPopupNouveauMarqueur();
                    })
                    .catch(function () {
                        champAdresse.value = '';
                    })
                    .finally(function () {
                        if (btnSubmit) btnSubmit.disabled = false;
                    });
            });

            // 2. Recherche par adresse
            function rechercherAdresse() {
                var adresse = document.getElementById('search-adresse').value.trim();
                var cp = document.getElementById('search-cp').value.trim();
                var ville = document.getElementById('search-ville').value.trim();
                var status = document.getElementById('search-status');

                if (!adresse && !cp && !ville) {
                    status.style.color = '#d32f2f';
                    status.textContent = "Veuillez saisir au moins une ville ou une adresse.";
                    return;
                }

                status.style.color = '#555';
                status.textContent = "Recherche de l'adresse en cours...";

                var params = new URLSearchParams({
                    format: 'json',
                    limit: 1,
                    countrycodes: 'fr'
                });
                if (adresse) params.append('street', adresse);
                if (cp) params.append('postalcode', cp);
                if (ville) params.append('city', ville);

                fetch('https://nominatim.openstreetmap.org/search?' + params.toString())
                    .then(function (response) { return response.json(); })
                    .then(function (data) {
                        if (data && data.length > 0) {
                            // On formate proprement l'adresse saisie
                            var cpVille = [cp, ville].filter(Boolean).join(' ');
                            var adressePropre = [adresse, cpVille].filter(Boolean).join(', ');

                            placerMarqueur(data[0].lat, data[0].lon, true, adressePropre);
                            status.style.color = '#1b5e20';
                            status.textContent = "Adresse trouvée : " + data[0].display_name;
                        } else {
                            status.style.color = '#d32f2f';
                            status.textContent = "Adresse introuvable. Vérifiez l'orthographe ou cliquez directement sur la carte.";
                        }
                    })
                    .catch(function () {
                        status.style.color = '#d32f2f';
                        status.textContent = "Erreur lors de la recherche d'adresse.";
                    });
            }

            document.getElementById('btn-rechercher-adresse').addEventListener('click', rechercherAdresse);

            ['search-adresse', 'search-cp', 'search-ville'].forEach(function (id) {
                document.getElementById(id).addEventListener('keydown', function (e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        rechercherAdresse();
                    }
                });
            });
        });
    </script>
@endsection