@extends('layouts.app')

@section('content')
    <div class="rounded bg-white p-6 text-black shadow-sm">
        <h1 class="mb-6 text-3xl font-bold">Modifier l'etudiant</h1>

        <form method="POST" action="{{ route('students.update', $student) }}">
            @method('PUT')
            @include('students._form', ['submitLabel' => 'Mettre a jour'])
        </form>
    </div>
@endsection
