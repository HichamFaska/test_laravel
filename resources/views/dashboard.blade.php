@extends('layouts.app')

@section('content')
    <div class="grid gap-4 md:grid-cols-2">
        <div class="rounded bg-white p-6 text-black shadow-sm">
            <h1 class="mb-3 text-3xl font-bold">Dashboard</h1>
            <p class="mb-4 text-gray-700">Bienvenue {{ auth()->user()->name }}.</p>
            <a href="{{ route('students.index') }}" class="btn bg-black text-white">
                <i class="fa-solid fa-user-graduate"></i>
                Gerer les etudiants
            </a>
        </div>

        <div class="grid gap-4">
            <div class="rounded bg-white p-6 text-black shadow-sm">
                <p class="text-sm text-gray-500">Nombre d'etudiants</p>
                <p class="text-3xl font-bold">{{ $studentsCount }}</p>
            </div>
            <div class="rounded bg-white p-6 text-black shadow-sm">
                <p class="text-sm text-gray-500">Nombre de filieres</p>
                <p class="text-3xl font-bold">{{ $filieresCount }}</p>
            </div>
        </div>
    </div>
@endsection
