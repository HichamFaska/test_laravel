@extends('layouts.app')

@section('content')
    <div class="rounded bg-white p-6 text-black shadow-sm">
        <h1 class="mb-6 text-3xl font-bold">Ajouter un etudiant</h1>

        <form method="POST" action="{{ route('students.store') }}">
            @include('students._form', ['submitLabel' => 'Enregistrer'])
        </form>
    </div>
@endsection
