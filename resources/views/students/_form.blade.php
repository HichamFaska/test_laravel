@csrf

@if ($errors->any())
    <div class="mb-4 rounded bg-red-100 p-3 text-red-900">
        {{ $errors->first() }}
    </div>
@endif

<div class="grid gap-4 md:grid-cols-2">
    <div>
        <label class="mb-1 block">Prenom</label>
        <input type="text" name="first_name" value="{{ old('first_name', $student->first_name ?? '') }}" class="input w-full bg-gray-100 text-black" required>
    </div>

    <div>
        <label class="mb-1 block">Nom</label>
        <input type="text" name="last_name" value="{{ old('last_name', $student->last_name ?? '') }}" class="input w-full bg-gray-100 text-black" required>
    </div>

    <div>
        <label class="mb-1 block">Email</label>
        <input type="email" name="email" value="{{ old('email', $student->email ?? '') }}" class="input w-full bg-gray-100 text-black" required>
    </div>

    <div>
        <label class="mb-1 block">Telephone</label>
        <input type="text" name="phone" value="{{ old('phone', $student->phone ?? '') }}" class="input w-full bg-gray-100 text-black">
    </div>

    <div>
        <label class="mb-1 block">Date de naissance</label>
        <input type="date" name="birth_date" value="{{ old('birth_date', isset($student->birth_date) ? $student->birth_date->format('Y-m-d') : '') }}" class="input w-full bg-gray-100 text-black">
    </div>

    <div>
        <label class="mb-1 block">Genre</label>
        <select name="gender" class="select w-full bg-gray-100 text-black" required>
            <option value="">Choisir</option>
            <option value="male" @selected(old('gender', $student->gender ?? '') === 'male')>Male</option>
            <option value="female" @selected(old('gender', $student->gender ?? '') === 'female')>Female</option>
        </select>
    </div>

    <div>
        <label class="mb-1 block">Ville</label>
        <input type="text" name="city" value="{{ old('city', $student->city ?? '') }}" class="input w-full bg-gray-100 text-black">
    </div>

    <div>
        <label class="mb-1 block">Filiere</label>
        <select name="filiere_id" class="select w-full bg-gray-100 text-black" required>
            <option value="">Choisir une filiere</option>
            @foreach ($filieres as $filiere)
                <option value="{{ $filiere->id }}" @selected((string) old('filiere_id', $student->filiere_id ?? '') === (string) $filiere->id)>
                    {{ $filiere->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="md:col-span-2">
        <label class="mb-1 block">Adresse</label>
        <input type="text" name="address" value="{{ old('address', $student->address ?? '') }}" class="input w-full bg-gray-100 text-black">
    </div>

    <div class="md:col-span-2">
        <label class="mb-1 block">Photo (URL ou chemin)</label>
        <input type="text" name="photo" value="{{ old('photo', $student->photo ?? '') }}" class="input w-full bg-gray-100 text-black">
    </div>
</div>

<div class="mt-6 flex gap-2">
    <button type="submit" class="btn bg-black text-white" title="{{ $submitLabel }}">
        <i class="fa-solid fa-floppy-disk"></i>
    </button>
    <a href="{{ route('students.index') }}" class="btn bg-black text-white" title="Retour">
        <i class="fa-solid fa-arrow-left"></i>
    </a>
</div>
