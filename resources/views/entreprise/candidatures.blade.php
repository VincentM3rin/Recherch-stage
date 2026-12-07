@extends('layouts.app')

@section('content')
    <div style="max-width: 1000px; margin: 0 auto;">
        <h1>Candidatures reçues ({{ $candidatures->count() }})</h1>

        @if($candidatures->isEmpty())
            <x-alerte type="info">
                Vous n'avez reçu aucune candidature pour le moment.
            </x-alerte>
        @else
            <table style="width: 100%; border-collapse: collapse; margin-top: 15px;">
                <thead>
                    <tr style="background: #333; color: white; text-align: left;">
                        <th style="padding: 10px; border: 1px solid #ddd;">Étudiant</th>
                        <th style="padding: 10px; border: 1px solid #ddd;">Ville</th>
                        <th style="padding: 10px; border: 1px solid #ddd;">Période souhaitée</th>
                        <th style="padding: 10px; border: 1px solid #ddd;">Date d'envoi</th>
                        <th style="padding: 10px; border: 1px solid #ddd;">CV</th>
                        <th style="padding: 10px; border: 1px solid #ddd;">Lettre de motivation</th>
                        <th style="padding: 10px; border: 1px solid #ddd;">Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($candidatures as $candidature)
                        @php
                            $debut = \Carbon\Carbon::parse($candidature->dateDebutStage);
                            $fin = \Carbon\Carbon::parse($candidature->dateFinStage);
                            $nbJours = $debut->diffInDays($fin) + 1;
                        @endphp
                        <tr>
                            <td style="padding: 10px; border: 1px solid #ddd;">
                                <strong>{{ $candidature->etudiant->nomEtudiant ?? 'Étudiant inconnu' }}</strong>
                            </td>
                            <td style="padding: 10px; border: 1px solid #ddd;">
                                {{ $candidature->etudiant->villeEtudiant ?? '-' }}
                            </td>
                            <td style="padding: 10px; border: 1px solid #ddd;">
                                {{ $nbJours }} jour{{ $nbJours > 1 ? 's' : '' }}
                                <br>
                                <small style="color: #666;">
                                    (du {{ $debut->format('d/m/Y') }} au {{ $fin->format('d/m/Y') }})
                                </small>
                            </td>
                            <td style="padding: 10px; border: 1px solid #ddd;">
                                {{ \Carbon\Carbon::parse($candidature->dateEnvoi)->format('d/m/Y') }}
                            </td>
                            <td style="padding: 10px; border: 1px solid #ddd; text-align: center;">
                                @if($candidature->cvEtudiant)
                                    <a href="{{ route('entreprise.candidatures.cv', $candidature->idCandidature) }}"
                                       target="_blank"
                                       style="display: inline-block; white-space: nowrap; padding: 6px 12px; background: #0066cc; color: white; text-decoration: none; border-radius: 4px; font-size: 0.9em; font-weight: bold;">
                                        Voir le CV
                                    </a>
                                @else
                                    Non fourni
                                @endif
                            </td>
                            <td style="padding: 10px; border: 1px solid #ddd;">
                                @if(\Illuminate\Support\Str::endsWith($candidature->demandeStage, ['.pdf', '.doc', '.docx']))
                                    <a href="{{ asset('storage/' . $candidature->demandeStage) }}"
                                       target="_blank"
                                       style="display: inline-block; white-space: nowrap; padding: 6px 12px; background: #28a745; color: white; text-decoration: none; border-radius: 4px; font-size: 0.9em; font-weight: bold;">
                                        Voir la lettre
                                    </a>
                                @else
                                    <div style="max-width: 250px; white-space: pre-line; font-size: 0.9em;">
                                        {{ $candidature->demandeStage }}
                                    </div>
                                @endif
                            </td>
                            <td style="padding: 10px; border: 1px solid #ddd;">
                                {{ $candidature->statut ?? 'En attente' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection