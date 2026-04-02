@extends('layouts.app')

@section('content')
    <div class="rounded bg-white p-6 text-black shadow-sm">
        <div class="mb-6 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-3xl font-bold">{{ $student->first_name }} {{ $student->last_name }}</h1>
                <p class="text-gray-600">Details de l'etudiant.</p>
            </div>
            <div class="flex gap-2">
                @can('update', $student)
                    <a href="{{ route('students.edit', $student) }}" class="btn bg-black text-white" title="Modifier">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </a>
                @endcan
                <a href="{{ route('students.index') }}" class="btn bg-black text-white" title="Retour">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-2">
            <div class="rounded bg-gray-50 p-4">
                <p><strong>Email :</strong> {{ $student->email }}</p>
                <p><strong>Telephone :</strong> {{ $student->phone ?: '-' }}</p>
                <p><strong>Date de naissance :</strong> {{ $student->birth_date?->format('Y-m-d') ?: '-' }}</p>
                <p><strong>Genre :</strong> {{ $student->gender }}</p>
            </div>

            <div class="rounded bg-gray-50 p-4">
                <p><strong>Ville :</strong> {{ $student->city ?: '-' }}</p>
                <p><strong>Adresse :</strong> {{ $student->address ?: '-' }}</p>
                <p><strong>Filiere :</strong> {{ $student->filiere?->name ?: '-' }}</p>
                <p><strong>Photo :</strong> {{ $student->photo ?: '-' }}</p>
            </div>
        </div>
    </div>
@endsection
