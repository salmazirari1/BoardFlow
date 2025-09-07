@extends('layouts.app')

@section('content')
<div class="flex flex-col gap-8 p-0 bg-[#f4f7fa] min-h-screen w-full">
    <!-- Header -->
    <header class="bg-white border-b border-gray-200 px-6 py-4 w-full">
        <div class="flex items-center justify-between w-full">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Nouvelle Réunion</h1>
                <p class="text-gray-600">Créer une nouvelle réunion de comité</p>
            </div>
            

        </div>
    </header>

    <!-- Main Content Area -->
    <main class="p-6">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-lg border border-gray-200 p-6">
                <!-- Header -->
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Informations de la réunion</h3>
                        <p class="text-sm text-gray-600">Remplissez les détails de la nouvelle réunion</p>
                    </div>
                    <a href="{{ route('meetings.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 flex items-center space-x-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        <span>Retour</span>
                    </a>
                </div>

                <!-- Form -->
                <form action="{{ route('meetings.store') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Titre -->
                        <div class="md:col-span-2">
                            <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Titre de la réunion *</label>
                            <input type="text" name="title" id="title" value="{{ old('title') }}" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('title') border-red-500 @enderror"
                                   placeholder="Ex: Réunion Comité d'Audit - Q1 2025">
                            @error('title')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Comité -->
                        <div>
                            <label for="committee_id" class="block text-sm font-medium text-gray-700 mb-2">Comité *</label>
                            <select name="committee_id" id="committee_id" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('committee_id') border-red-500 @enderror">
                                <option value="">Sélectionner un comité</option>
                                @foreach($committees as $committee)
                                    <option value="{{ $committee->id }}" {{ old('committee_id') == $committee->id ? 'selected' : '' }}>
                                        {{ $committee->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('committee_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                            <!-- Type -->
                            <div>
                                <label for="type" class="block text-sm font-medium text-gray-700 mb-2">Type de réunion</label>
                                <select name="type" id="type"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="regular" {{ old('type') == 'regular' ? 'selected' : '' }}>Régulière</option>
                                    <option value="extraordinary" {{ old('type') == 'extraordinary' ? 'selected' : '' }}>Extraordinaire</option>
                                    <option value="quarterly" {{ old('type') == 'quarterly' ? 'selected' : '' }}>Trimestrielle</option>
                                    <option value="monthly" {{ old('type') == 'monthly' ? 'selected' : '' }}>Mensuelle</option>
                                </select>
                            </div>

                            <!-- Date -->
                            <div>
                                <label for="date" class="block text-sm font-medium text-gray-700 mb-2">Date *</label>
                                <input type="date" name="date" id="date" value="{{ old('date') }}" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('date') border-red-500 @enderror">
                                @error('date')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Heure -->
                            <div>
                                <label for="time" class="block text-sm font-medium text-gray-700 mb-2">Heure</label>
                                <input type="time" name="time" id="time" value="{{ old('time') }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>

                            <!-- Durée -->
                            <div>
                                <label for="duration" class="block text-sm font-medium text-gray-700 mb-2">Durée (minutes)</label>
                                <input type="number" name="duration" id="duration" value="{{ old('duration', 120) }}" min="15" max="480"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>

                            <!-- Lieu -->
                            <div>
                                <label for="location" class="block text-sm font-medium text-gray-700 mb-2">Lieu</label>
                                <input type="text" name="location" id="location" value="{{ old('location') }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       placeholder="Ex: Salle de Conférence A">
                            </div>

                            <!-- Statut -->
                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Statut</label>
                                <select name="status" id="status"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Brouillon</option>
                                    <option value="confirmed" {{ old('status') == 'confirmed' ? 'selected' : '' }}>Confirmé</option>
                                    <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Annulé</option>
                                </select>
                            </div>

                            <!-- Statut de préparation -->
                            <div>
                                <label for="preparation_status" class="block text-sm font-medium text-gray-700 mb-2">Statut de préparation</label>
                                <select name="preparation_status" id="preparation_status"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="pending" {{ old('preparation_status') == 'pending' ? 'selected' : '' }}>En attente</option>
                                    <option value="in-progress" {{ old('preparation_status') == 'in-progress' ? 'selected' : '' }}>En cours</option>
                                    <option value="complete" {{ old('preparation_status') == 'complete' ? 'selected' : '' }}>Terminé</option>
                                </select>
                            </div>

                            <!-- Nombre de participants -->
                            <div>
                                <label for="participants_count" class="block text-sm font-medium text-gray-700 mb-2">Nombre de participants</label>
                                <input type="number" name="participants_count" id="participants_count" value="{{ old('participants_count', 0) }}" min="0"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>

                        <!-- Ordre du jour -->
                        <div>
                            <label for="agenda" class="block text-sm font-medium text-gray-700 mb-2">Ordre du jour</label>
                            <textarea name="agenda" id="agenda" rows="4"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                      placeholder="Entrez l'ordre du jour de la réunion...">{{ old('agenda') }}</textarea>
                        </div>

                        <!-- Procès-verbal -->
                        <div>
                            <label for="minutes" class="block text-sm font-medium text-gray-700 mb-2">Procès-verbal</label>
                            <textarea name="minutes" id="minutes" rows="4"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                      placeholder="Entrez le procès-verbal de la réunion...">{{ old('minutes') }}</textarea>
                        </div>

                        <!-- Participants selector -->
<div class="mt-6">
  <h4 class="text-md font-semibold text-gray-900 mb-2">Participants</h4>
  <div id="participants-wrapper" class="space-y-2">
    <div class="grid grid-cols-4 gap-3 items-end participant-row">
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
        <input type="text" name="participants_names[]" class="w-full px-3 py-2 border border-gray-300 rounded-lg" placeholder="Nom">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
        <input type="email" name="participants_emails[]" class="w-full px-3 py-2 border border-gray-300 rounded-lg" placeholder="email@exemple.com">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Rôle</label>
        <select name="participants_roles[]" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
          <option value="Président">Président</option>
          <option value="Membre">Membre</option>
          <option value="Invité">Invité</option>
          <option value="Secrétaire">Secrétaire</option>
        </select>
      </div>
      <div class="flex items-center space-x-3">
        <label class="inline-flex items-center text-sm"><input type="checkbox" name="participants_required[]" class="mr-2">Requis</label>
        <button type="button" class="px-3 py-2 border border-gray-300 rounded-lg hover:bg-gray-50" onclick="addParticipantRow()">+
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Documents uploader -->
<div class="mt-6">
  <h4 class="text-md font-semibold text-gray-900 mb-2">Documents</h4>
  <div id="documents-wrapper" class="space-y-2">
    <div class="grid grid-cols-3 gap-3 items-end document-row">
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
        <input type="text" name="documents_names[]" class="w-full px-3 py-2 border border-gray-300 rounded-lg" placeholder="Nom du document">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
        <select name="documents_types[]" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
          <option value="agenda">Ordre du jour</option>
          <option value="minutes">Procès-verbal</option>
          <option value="report">Rapport</option>
          <option value="presentation">Présentation</option>
          <option value="other">Autre</option>
        </select>
      </div>
      <div class="flex items-center space-x-3">
        <input type="file" name="documents_files[]" class="w-full">
        <button type="button" class="px-3 py-2 border border-gray-300 rounded-lg hover:bg-gray-50" onclick="addDocumentRow()">+
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Agenda builder (simple) -->
<div class="mt-6">
  <h4 class="text-md font-semibold text-gray-900 mb-2">Agenda (optionnel)</h4>
  <p class="text-sm text-gray-600 mb-2">Utilisez le champ Description ci-dessus pour détailler l'ordre du jour et les points à discuter.</p>
</div>

@push('scripts')
<script>
function addParticipantRow() {
  const wrapper = document.getElementById('participants-wrapper');
  const div = document.createElement('div');
  div.className = 'grid grid-cols-4 gap-3 items-end participant-row';
  div.innerHTML = `
    <div>
      <input type="text" name="participants_names[]" class="w-full px-3 py-2 border border-gray-300 rounded-lg" placeholder="Nom">
    </div>
    <div>
      <input type="email" name="participants_emails[]" class="w-full px-3 py-2 border border-gray-300 rounded-lg" placeholder="email@exemple.com">
    </div>
    <div>
      <select name="participants_roles[]" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
        <option value="Président">Président</option>
        <option value="Membre">Membre</option>
        <option value="Invité">Invité</option>
        <option value="Secrétaire">Secrétaire</option>
      </select>
    </div>
    <div class="flex items-center space-x-3">
      <label class="inline-flex items-center text-sm"><input type="checkbox" name="participants_required[]" class="mr-2">Requis</label>
      <button type="button" class="px-3 py-2 border border-gray-300 rounded-lg hover:bg-gray-50" onclick="this.closest('.participant-row').remove()">-
      </button>
    </div>
  `;
  wrapper.appendChild(div);
}

function addDocumentRow() {
  const wrapper = document.getElementById('documents-wrapper');
  const div = document.createElement('div');
  div.className = 'grid grid-cols-3 gap-3 items-end document-row';
  div.innerHTML = `
    <div>
      <input type="text" name="documents_names[]" class="w-full px-3 py-2 border border-gray-300 rounded-lg" placeholder="Nom du document">
    </div>
    <div>
      <select name="documents_types[]" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
        <option value="agenda">Ordre du jour</option>
        <option value="minutes">Procès-verbal</option>
        <option value="report">Rapport</option>
        <option value="presentation">Présentation</option>
        <option value="other">Autre</option>
      </select>
    </div>
    <div class="flex items-center space-x-3">
      <input type="file" name="documents_files[]" class="w-full">
      <button type="button" class="px-3 py-2 border border-gray-300 rounded-lg hover:bg-gray-50" onclick="this.closest('.document-row').remove()">-
      </button>
    </div>
  `;
  wrapper.appendChild(div);
}
</script>
@endpush

                        <!-- Actions -->
                        <div class="flex items-center justify-end space-x-3 pt-6 border-t border-gray-200">
                            <a href="{{ route('meetings.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                                Annuler
                            </a>
                            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                Créer la réunion
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

@endsection 