<?php

namespace App\Http\Controllers;

use App\Models\Filiere;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Student::class);

        $students = Student::query()
            ->with('filiere')
            ->latest()
            ->paginate(10);

        return view('students.index', compact('students'));
    }

    public function create(): View
    {
        $this->authorize('create', Student::class);

        $filieres = Filiere::orderBy('name')->get();

        return view('students.create', compact('filieres'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Student::class);

        $validated = $this->validateStudent($request);

        Student::create($validated);

        return redirect()
            ->route('students.index')
            ->with('success', 'Etudiant ajoute avec succes.');
    }

    public function show(Student $student): View
    {
        $this->authorize('view', $student);

        $student->load('filiere');

        return view('students.show', compact('student'));
    }

    public function edit(Student $student): View
    {
        $this->authorize('update', $student);

        $filieres = Filiere::query()->orderBy('name')->get();

        return view('students.edit', compact('student', 'filieres'));
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        $this->authorize('update', $student);

        $validated = $this->validateStudent($request, $student);

        $student->update($validated);

        return redirect()
            ->route('students.index')
            ->with('success', 'Etudiant modifie avec succes.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $this->authorize('delete', $student);

        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Etudiant supprime avec succes.');
    }

    private function validateStudent(Request $request, ?Student $student = null): array
    {
        return $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students', 'email')->ignore($student?->id),
            ],
            'phone' => ['nullable', 'string', 'max:255'],
            'birth_date' => ['nullable', 'date'],
            'gender' => ['required', Rule::in(['male', 'female'])],
            'city' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'photo' => ['nullable', 'string', 'max:255'],
            'filiere_id' => ['required', 'exists:filieres,id'],
        ]);
    }
}
