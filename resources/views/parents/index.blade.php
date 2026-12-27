@extends('layouts.parent')
@section('title', 'Tableau de bord - Espace Parent')
@section('content')
<h1 class="dashboard-title mb-3">Tableau de bord</h1>
@forelse ($parents as $parent)
    <section class="dashboard-card mb-4">
        <h2 class="h4">Bonjour {{ $parent->prenom }} {{ $parent->nom }}</h2>
        <p class="mb-1">{{ $parent->email }}</p>
        <p class="mb-0">{{ $parent->telephone }}</p>
    </section>
@empty
    <p>Aucun profil disponible.</p>
@endforelse
<div class="row g-3">
    @foreach ([
        ['Mes enfants', '/eleves', 'people-fill'],
        ['Notes', '/notes', 'journal-check'],
        ['Absences', '/absences', 'calendar-x'],
        ['Emploi du temps', '/emploi-temps', 'calendar-week'],
        ['Annonces', '/annonces', 'megaphone'],
        ['Messagerie', '/messages', 'chat-dots'],
    ] as [$titre, $lien, $icone])
        <div class="col-12 col-sm-6 col-xl-4">
            <section class="dashboard-card">
                <i class="bi bi-{{ $icone }} section-icon" aria-hidden="true"></i>
                <h2 class="h5">{{ $titre }}</h2>
                <a class="btn btn-primary btn-sm" href="{{ url($lien) }}">Consulter</a>
            </section>
        </div>
    @endforeach
</div>
@endsection
