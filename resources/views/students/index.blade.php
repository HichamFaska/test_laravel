@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-5xl rounded bg-white p-6 text-black shadow-sm">
        <div class="mb-4 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-bold"><i class="fa-solid fa-user-graduate"></i> Liste des etudiants</h1>
            </div>
            @can('create', \App\Models\Student::class)
                <a href="{{ route('students.create') }}" class="btn bg-black text-white" title="Ajouter">
                    <i class="fa-solid fa-plus"></i>
                </a>
            @endcan
        </div>

        <div class="overflow-x-auto">
            <table class="table w-full text-black">
                <thead>
                    <tr class="text-black">
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Genre</th>
                        <th>Ville</th>
                        <th>Filiere</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($students as $student)
                        <tr>
                            <td>{{ $student->first_name }} {{ $student->last_name }}</td>
                            <td>{{ $student->email }}</td>
                            <td>{{ ucfirst($student->gender) }}</td>
                            <td>{{ $student->city ?: '-' }}</td>
                            <td>{{ $student->filiere?->name ?? '-' }}</td>
                            @canany(['view', 'update', 'delete'], $student)
                                <td class="flex flex-wrap gap-1">
                                    @can('view', $student)
                                        <a href="{{ route('students.show', $student) }}" class="btn btn-sm bg-black text-white" title="Voir">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                    @endcan

                                    @can('update', $student)
                                        <a href="{{ route('students.edit', $student) }}" class="btn btn-sm bg-black text-white" title="Modifier">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                    @endcan

                                    @can('delete', $student)
                                        <form method="POST" action="{{ route('students.destroy', $student) }}" onsubmit="return confirm('Supprimer cet etudiant ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm bg-black text-white" title="Supprimer">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </td>
                            @endcanany
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-gray-500">Aucun etudiant trouve.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $students->links() }}
        </div>
    </div>
@endsection
