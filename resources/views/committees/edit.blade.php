@extends('layouts.app')

@section('content')
<div class="p-8 max-w-xl mx-auto">
    <h1 class="text-2xl font-bold mb-4">Modifier le Comité</h1>
    <form method="POST" action="{{ route('committees.update', $committee) }}" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label for="name" class="block font-medium">Nom du comité</label>
            <input type="text" name="name" id="name" value="{{ old('name', $committee->name) }}" class="mt-1 block w-full border rounded px-3 py-2" required>
            @error('name')<div class="text-red-500 text-sm">{{ $message }}</div>@enderror
        </div>
        <div>
            <label for="description" class="block font-medium">Description</label>
            <textarea name="description" id="description" class="mt-1 block w-full border rounded px-3 py-2">{{ old('description', $committee->description) }}</textarea>
            @error('description')<div class="text-red-500 text-sm">{{ $message }}</div>@enderror
        </div>
        <div class="flex justify-end space-x-2">
            <a href="{{ route('committee-workspaces.index') }}" class="px-4 py-2 bg-gray-200 rounded">Annuler</a>
            <button type="submit" class="px-4 py-2 bg-primary text-white rounded">Enregistrer</button>
        </div>
    </form>
</div>
@endsection 