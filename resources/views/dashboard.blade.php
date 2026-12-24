<x-app-layout>
    <x-slot name="header">
        <h1 class="h4 mb-0">Tableau de bord</h1>
    </x-slot>

    <div class="card shadow-sm">
        <div class="card-body">
            <h2 class="h5">Bienvenue, {{ Auth::user()->name }}</h2>
            <p class="mb-0">Vous êtes connecté à votre espace protégé.</p>
        </div>
    </div>
    </div>
</x-app-layout>
