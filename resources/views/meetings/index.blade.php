@extends('layouts.app')

@section('content')
<div>
    <!-- Header avec le nouveau composant -->
    <x-header 
        title="Gestion des Réunions" 
        description="Coordination complète du cycle de vie des réunions de gouvernance"
        :showCommitteeSelector="true"
        :showNotifications="true"
        :showUserRole="true"
        :headerData="$headerData"
    />
    <!-- Calendar Container -->
    <div x-data="calendarData(@js($formattedMeetings), @js($actionItems))" class="bg-card border border-border rounded-lg p-6">
        <!-- Tabs -->
        <div class="mb-8">
            <div class="border-b border-gray-200">
                <nav class="flex space-x-8">
                    <button id="calendar-tab" @click="activeTab = 'calendar'" :class="activeTab === 'calendar' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="flex items-center space-x-2 py-4 px-1 border-b-2 font-medium transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <span>Calendrier</span>
                    </button>
                    <button id="agenda-tab" @click="activeTab = 'agenda'" :class="activeTab === 'agenda' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="flex items-center space-x-2 py-4 px-1 border-b-2 font-medium transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <span>Constructeur d'Agenda</span>
                    </button>
                    <button id="actions-tab" @click="activeTab = 'actions'" :class="activeTab === 'actions' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="flex items-center space-x-2 py-4 px-1 border-b-2 font-medium transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                        </svg>
                        <span>Suivi Actions</span>
                    </button>
                </nav>
            </div>
            <p class="text-sm text-gray-600 mt-4" x-text="activeTab === 'calendar' ? 'Vue d\'ensemble des réunions programmées' : activeTab === 'agenda' ? 'Création et modification des ordres du jour' : 'Gestion des actions et décisions'"></p>
        </div>

        <!-- Calendar Content -->
        <div x-show="activeTab === 'calendar'">
            <!-- Calendar Header -->
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center space-x-4">
                    <h3 class="font-heading font-semibold text-lg text-text-primary">
                        Calendrier des Réunions
                    </h3>
                    <div class="flex items-center space-x-2">
                        <button @click="viewMode = 'month'" :class="viewMode === 'month' ? 'bg-primary text-primary-foreground' : 'bg-surface text-text-secondary border border-border'" class="px-3 py-1.5 rounded-lg text-sm font-body font-medium transition-smooth">
                            Mois
                        </button>
                        <button @click="viewMode = 'week'" :class="viewMode === 'week' ? 'bg-primary text-primary-foreground' : 'bg-surface text-text-secondary border border-border'" class="px-3 py-1.5 rounded-lg text-sm font-body font-medium transition-smooth">
                            Semaine
                        </button>
                    </div>
                </div>
                
                <div class="flex items-center space-x-2">
                    <button @click="navigateMonth(-1)" class="p-2 border border-border rounded-lg hover:bg-muted transition-smooth">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                    </button>
                    <span class="font-body font-medium text-text-primary min-w-[200px] text-center" x-text="formatDate()"></span>
                    <button @click="navigateMonth(1)" class="p-2 border border-border rounded-lg hover:bg-muted transition-smooth">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </button>
                    <a href="{{ route('meetings.create') }}" class="ml-4 px-4 py-2 bg-primary text-primary-foreground rounded-lg text-sm font-body font-medium hover:bg-primary/90 transition-smooth flex items-center space-x-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                                                 <span>Nouvelle Réunion</span>
                     </a>
                 </div>
             </div>

            <!-- Legend for committee colors -->
            <div class="mt-2 mb-4 flex items-center space-x-4 text-xs text-text-secondary">
                <div class="flex items-center space-x-2">
                    <span class="inline-block w-3 h-3 rounded bg-blue-100 border border-blue-200"></span>
                    <span>Audit</span>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="inline-block w-3 h-3 rounded bg-green-100 border border-green-200"></span>
                    <span>Gouvernance</span>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="inline-block w-3 h-3 rounded bg-purple-100 border border-purple-200"></span>
                    <span>Stratégique</span>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="inline-block w-3 h-3 rounded bg-amber-100 border border-amber-200"></span>
                    <span>Conseil</span>
                </div>
            </div>

            <!-- Month View -->
            <div x-show="viewMode === 'month'">
                <!-- Calendar Grid Header -->
                <div class="grid grid-cols-7 gap-1 mb-4">
                    <template x-for="day in ['Dim', 'Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam']" :key="day">
                        <div class="p-3 text-center font-body font-medium text-text-secondary bg-muted rounded-lg">
                            <span x-text="day"></span>
                        </div>
                    </template>
                </div>

                <!-- Calendar Grid -->
                <div class="grid grid-cols-7 gap-1">
                    <template x-for="(day, index) in getDaysInMonth()" :key="index">
                        <div @click="handleDateClick(day)" :class="{'bg-surface hover:bg-muted cursor-pointer': day, 'bg-transparent': !day, 'ring-2 ring-primary': selectedDate === day, 'bg-primary/5 border-primary': isToday(day)}" class="min-h-[100px] p-2 border border-border rounded-lg transition-smooth">
                            <template x-if="day">
                                <div>
                                    <div :class="isToday(day) ? 'text-primary' : 'text-text-primary'" class="text-sm font-body font-medium mb-1">
                                        <span x-text="day"></span>
                                    </div>
                                    <div class="space-y-1">
                                        <template x-for="meeting in getMeetingsForDate(day).slice(0, 2)" :key="meeting.id">
                                            <div @click.stop="selectMeeting(meeting)" :class="getCommitteeColor(meeting.committee)" class="text-xs p-1 rounded border text-center truncate cursor-pointer hover:opacity-80 transition-smooth">
                                                                                                  <span x-text="meeting.time"></span>
                                             </div>
                                        </template>
                                        <template x-if="getMeetingsForDate(day).length > 2">
                                            <div class="text-xs text-text-secondary text-center">+<span x-text="getMeetingsForDate(day).length - 2"></span> autres</div>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Week View -->
            <div x-show="viewMode === 'week'" class="space-y-4">
                <template x-for="meeting in filteredMeetings" :key="meeting.id">
                    <div @click.stop="selectMeeting(meeting)" class="flex items-center space-x-4 p-4 bg-surface border border-border rounded-lg hover:bg-muted transition-smooth cursor-pointer">
                        <div :class="getCommitteeColor(meeting.committee).split(' ')[0] + ' w-4 h-16 rounded'"></div>
                        
                        <div class="flex-1">
                            <div class="flex items-center space-x-2 mb-1">
                                <h4 class="font-body font-medium text-text-primary" x-text="meeting.title"></h4>
                                <svg class="w-4 h-4" :class="meeting.status === 'confirmed' ? 'text-success' : 'text-warning'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path x-show="meeting.status === 'confirmed'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    <path x-show="meeting.status === 'draft'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="flex items-center space-x-4 text-sm text-text-secondary">
                                <span class="flex items-center space-x-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    <span x-text="formatMeetingDate(meeting.date)"></span>
                                </span>
                                <span class="flex items-center space-x-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span x-text="meeting.time + ' (' + meeting.duration + 'min)'"></span>
                                </span>
                                <span class="flex items-center space-x-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    <span x-text="meeting.location || 'Lieu non défini'"></span>
                                </span>
                            </div>
                        </div>
                        
                        <div class="flex items-center space-x-2">
                            <span class="inline-flex items-center space-x-1 px-2 py-1 rounded-full text-xs" :class="getStatusColor(meeting.status)">
                                <svg class="w-2 h-2" fill="currentColor" viewBox="0 0 8 8">
                                    <circle cx="4" cy="4" r="3"></circle>
                                </svg>
                                <span x-text="meeting.status === 'draft' ? 'Brouillon' : 'Confirmé'"></span>
                            </span>
                        </div>
                                         </div>
                 </template>
            </div>

            <!-- Meeting Details Panel -->
            <div x-show="selectedMeeting && selectedMeeting.id && selectedMeeting.id > 0" class="bg-white border border-[#E2E8F0] rounded-lg p-6 max-w-2xl mt-6">
                
                
                <!-- Header -->
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">
                                <span x-show="!editMode">Détails de la réunion</span>
                                <span x-show="editMode">Modifier la réunion</span>
                            </h3>
                            <p class="text-sm text-gray-500" x-text="selectedMeeting ? getCommitteeInfo(selectedMeeting.committee).name : ''"></p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2">
                        <template x-if="!editMode">
                            <div class="flex items-center space-x-2">
                                <button @click="editMode = true" class="px-3 py-2 border border-gray-300 rounded-lg text-sm hover:bg-gray-50 flex items-center space-x-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                    <span>Modifier</span>
                                </button>
                                <button @click="selectedMeeting = null" class="p-2 text-gray-400 hover:text-gray-600">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>
                        </template>
                        <template x-if="editMode">
                            <div class="flex items-center space-x-2">
                                <button @click="saveMeeting()" class="px-3 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700 flex items-center space-x-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    <span>Sauvegarder</span>
                                </button>
                                <button @click="cancelEdit()" class="px-3 py-2 border border-gray-300 rounded-lg text-sm hover:bg-gray-50">Annuler</button>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Meeting Info -->
                <div class="space-y-6">
                    <!-- Basic Information -->
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <template x-if="editMode">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-2">Titre de la réunion</label>
                                    <input type="text" x-model="selectedMeeting.title" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Entrez le titre...">
                                </div>
                            </template>
                            <template x-if="!editMode">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Titre</label>
                                    <p class="font-medium text-gray-900" x-text="selectedMeeting ? (selectedMeeting.title || 'Réunion sans titre') : ''"></p>
                                </div>
                            </template>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Statut</label>
                            <span class="inline-flex items-center space-x-1 px-2 py-1 rounded-full text-xs font-medium" :class="selectedMeeting ? getStatusColor(selectedMeeting.status) : ''">
                                <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                                <span x-text="selectedMeeting ? (selectedMeeting.status === 'draft' ? 'Brouillon' : 'Confirmé') : ''"></span>
                            </span>
                        </div>
                    </div>
 
                    <div class="grid grid-cols-2 gap-6 mb-2">
                        <div>
                            <template x-if="editMode">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-2">Date</label>
                                    <input type="date" x-model="selectedMeeting.date" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                            </template>
                            <template x-if="!editMode">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Date</label>
                                    <p class="text-gray-900" x-text="selectedMeeting ? formatMeetingDate(selectedMeeting.date) : ''"></p>
                                </div>
                            </template>
                        </div>
                        <div>
                            <template x-if="editMode">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-2">Heure</label>
                                    <input type="time" x-model="selectedMeeting.time" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                            </template>
                            <template x-if="!editMode">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Heure</label>
                                    <p class="text-gray-900" x-text="selectedMeeting ? selectedMeeting.time : ''"></p>
                                </div>
                            </template>
                        </div>
                    </div>
 
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <template x-if="editMode">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-2">Durée (minutes)</label>
                                    <input type="number" x-model="selectedMeeting.duration" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                            </template>
                            <template x-if="!editMode">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Durée</label>
                                    <p class="text-gray-900" x-text="selectedMeeting ? (selectedMeeting.duration + ' minutes') : ''"></p>
                                </div>
                            </template>
                        </div>
                        <div>
                            <template x-if="editMode">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-2">Lieu</label>
                                    <input type="text" x-model="selectedMeeting.location" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Salle de réunion...">
                                </div>
                            </template>
                            <template x-if="!editMode">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Lieu</label>
                                    <p class="text-gray-900" x-text="selectedMeeting ? (selectedMeeting.location || 'Lieu non défini') : ''"></p>
                                </div>
                            </template>
                        </div>
                    </div>
 
                    <!-- Participants Section -->
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <h4 class="font-medium text-gray-900">Participants</h4>
                            <button @click="openParticipantModal()" class="px-3 py-2 border border-gray-300 rounded-lg text-sm hover:bg-gray-50 flex items-center space-x-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                <span>Ajouter</span>
                            </button>
                        </div>
                        <div class="space-y-2">
                            <template x-for="participant in (selectedMeeting ? selectedMeeting.participants : [])" :key="participant.id">
                                <div class="flex items-center justify-between p-3 bg-[#F8FAFC] border border-[#E2E8F0] rounded-lg">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-8 h-8 rounded-full bg-[#0EA5E9] text-white flex items-center justify-center text-sm font-medium">
                                            <span x-text="participant.name ? participant.name.charAt(0).toUpperCase() : 'U'"></span>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-900" x-text="participant.name || (participant.user && participant.user.name) || 'Utilisateur'"></p>
                                            <p class="text-sm text-gray-500" x-text="participant.role || 'Participant'"></p>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <span class="inline-flex items-center space-x-1 px-2 py-1 rounded-full text-xs" :class="getParticipantStatusColor(participant.status)">
                                            <svg class="w-2 h-2" fill="currentColor" viewBox="0 0 8 8">
                                                <circle cx="4" cy="4" r="3"></circle>
                                            </svg>
                                            <span x-text="translateParticipantStatus(participant.status)"></span>
                                        </span>
                                        <button @click="deleteParticipant(participant.id)" class="p-1 text-[#64748B] hover:text-[#EF4444] transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
 
                    <!-- Documents Section -->
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <h4 class="font-medium text-gray-900">Documents</h4>
                            <button @click="openDocumentModal()" class="px-3 py-2 border border-gray-300 rounded-lg text-sm hover:bg-gray-50 flex items-center space-x-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                <span>Ajouter</span>
                            </button>
                        </div>
                        <div class="space-y-2">
                            <template x-for="document in (selectedMeeting ? selectedMeeting.documents : [])" :key="document.id">
                                <div class="flex items-center justify-between p-3 bg-[#F8FAFC] border border-[#E2E8F0] rounded-lg">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-8 h-8 rounded-lg flex items-center justify-center" :class="getDocumentTypeIcon((document.type || document.document_type || 'other')).bg">
                                            <svg class="w-4 h-4" :class="getDocumentTypeIcon((document.type || document.document_type || 'other')).color" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="getDocumentTypeIcon((document.type || document.document_type || 'other')).path"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-900" x-text="document.name"></p>
                                            <p class="text-sm text-gray-500" x-text="translateDocumentType(document.type || document.document_type || 'other')"></p>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <span class="inline-flex items-center space-x-1 px-2 py-1 rounded-full text-xs" :class="getDocumentStatusColor((document.status || document.document_status || 'draft'))">
                                            <svg class="w-2 h-2" fill="currentColor" viewBox="0 0 8 8">
                                                <circle cx="4" cy="4" r="3"></circle>
                                            </svg>
                                            <span x-text="translateDocumentStatus((document.status || document.document_status || 'draft'))"></span>
                                        </span>
                                        <button @click="loadDocumentPreview(document)" class="p-1 text-[#64748B] hover:text-[#0EA5E9] transition-colors" title="Aperçu">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                        </button>
                                                                                 <a :href="`/meetings/${selectedMeeting.id}/documents/${document.id}/download`" class="p-1 text-[#64748B] hover:text-[#0EA5E9] transition-colors" title="Télécharger" :download="document.name">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                        </a>
                                        <button @click="deleteDocument(document.id)" class="p-1 text-[#64748B] hover:text-[#EF4444] transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
 
                    <!-- Actions -->
                    <div class="flex items-center space-x-2 pt-4 border-t border-gray-200">
                        <button @click="sendInvitations()" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 flex items-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            <span>Envoyer invitations</span>
                        </button>
                        <button @click="duplicateMeeting()" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 flex items-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                            </svg>
                            <span>Dupliquer</span>
                        </button>
                        <button @click="deleteMeeting()" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 text-red-600 hover:text-red-700 flex items-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            <span>Supprimer</span>
                        </button>
                    </div>
                </div>

                <!-- Participant Modal -->
                <div x-show="showParticipantModal" x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
                    <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Ajouter un participant</h3>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Membre</label>
                                <select x-model="newParticipant.user_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="">Sélectionner un utilisateur</option>
                                    @foreach($users as $u)
                                        <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <input type="text" x-model="newParticipant.name" placeholder="Nom" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <input type="email" x-model="newParticipant.email" placeholder="Email" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Rôle</label>
                                <select x-model="newParticipant.role" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="Président">Président</option>
                                    <option value="Membre">Membre</option>
                                    <option value="Invité">Invité</option>
                                    <option value="Secrétaire">Secrétaire</option>
                                </select>
                            </div>
                            <label class="inline-flex items-center space-x-2 text-sm"><input type="checkbox" x-model="newParticipant.is_required"><span>Requis</span></label>
                        </div>
                        <div class="mt-4 flex justify-end space-x-2">
                            <button @click="showParticipantModal = false" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">Annuler</button>
                            <button @click="addParticipant()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Ajouter</button>
                        </div>
                    </div>
                </div>

                <!-- Document Modal -->
                <div x-show="showDocumentModal" x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
                    <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6" x-data="{ mode: 'upload' }">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Ajouter un document</h3>
                        <div class="flex items-center space-x-2 mb-4">
                            <button @click="mode='upload'" :class="mode==='upload' ? 'bg-blue-600 text-white' : 'border border-gray-300'" class="px-3 py-1 rounded">Uploader</button>
                            <button @click="mode='library'" :class="mode==='library' ? 'bg-blue-600 text-white' : 'border border-gray-300'" class="px-3 py-1 rounded">Depuis la bibliothèque</button>
                        </div>
                        <div class="space-y-3" x-show="mode==='upload'">
                            <input type="text" x-model="newDocument.name" placeholder="Nom du document" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <select x-model="newDocument.document_type" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="agenda">Ordre du jour</option>
                                <option value="minutes">Procès-verbal</option>
                                <option value="report">Rapport</option>
                                <option value="presentation">Présentation</option>
                                <option value="other">Autre</option>
                            </select>
                            <input type="file" @change="e => newDocument.file = e.target.files[0]" class="w-full">
                        </div>
                        <div class="space-y-3" x-show="mode==='library'">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Document existant</label>
                                <select x-model="newDocument.existing_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="">Sélectionner un document</option>
                                    @foreach($libraryDocuments as $d)
                                        <option value="{{ $d->id }}">{{ $d->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="mt-4 flex justify-end space-x-2">
                            <button @click="showDocumentModal = false" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">Annuler</button>
                            <button @click="mode==='upload' ? addDocument() : attachExistingDocument()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Ajouter</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Agenda Builder Tab Content -->
        <div x-show="activeTab === 'agenda'" class="space-y-6">
            <!-- Meeting Selection for Agenda -->
            <div class="bg-white border border-[#E2E8F0] rounded-lg p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="font-medium text-[#1E293B]">Réunion sélectionnée</h3>
                        <p class="text-sm text-[#64748B]" x-text="selectedMeeting ? selectedMeeting.title : 'Aucune réunion sélectionnée'"></p>
                    </div>
                    <button @click="activeTab = 'calendar'" class="px-4 py-2 border border-[#E2E8F0] rounded-lg text-sm font-medium hover:bg-[#F8FAFC] transition-colors flex items-center space-x-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <span>Sélectionner une réunion</span>
                    </button>
                </div>
            </div>

            <div class="bg-card border border-border rounded-lg p-6">
                <!-- Header -->
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="font-heading font-semibold text-lg text-text-primary">
                            Constructeur d'Agenda
                        </h3>
                        <p class="text-sm text-text-secondary mt-1" x-text="`Durée totale: ${formatDuration(getTotalDuration())} • ${agendaItems.length} points`">
                        </p>
                    </div>
                    
                    <div class="flex items-center space-x-2">
                        <button @click="isAddingItem = true" class="px-4 py-2 border border-border rounded-lg text-text-primary hover:bg-muted transition-colors flex items-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            <span>Ajouter Point</span>
                        </button>
                        <button @click="saveAgenda()" class="px-4 py-2 bg-primary text-primary-foreground rounded-lg hover:bg-primary/90 transition-colors flex items-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>Sauvegarder</span>
                        </button>
                    </div>
                </div>

                <!-- Add New Item Form -->
                <div x-show="isAddingItem" class="bg-muted border border-border rounded-lg p-4 mb-6">
                    <h4 class="font-body font-medium text-text-primary mb-4">Nouveau Point d'Agenda</h4>
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-body font-medium text-text-primary mb-2">Titre du point</label>
                            <input type="text" x-model="newItem.title" placeholder="Entrez le titre..." class="w-full px-3 py-2 border border-border rounded-lg bg-surface text-text-primary focus:outline-none focus:ring-2 focus:ring-ring">
                        </div>
                        <div>
                            <label class="block text-sm font-body font-medium text-text-primary mb-2">Intervenant</label>
                            <input type="text" x-model="newItem.speaker" placeholder="Nom de l'intervenant..." class="w-full px-3 py-2 border border-border rounded-lg bg-surface text-text-primary focus:outline-none focus:ring-2 focus:ring-ring">
                        </div>
                        <div>
                            <label class="block text-sm font-body font-medium text-text-primary mb-2">Durée (minutes)</label>
                            <input type="number" x-model="newItem.duration" min="5" max="120" class="w-full px-3 py-2 border border-border rounded-lg bg-surface text-text-primary focus:outline-none focus:ring-2 focus:ring-ring">
                        </div>
                        <div>
                            <label class="block text-sm font-body font-medium text-text-primary mb-2">Type de point</label>
                            <select x-model="newItem.type" class="w-full px-3 py-2 border border-border rounded-lg bg-surface text-text-primary focus:outline-none focus:ring-2 focus:ring-ring">
                                <option value="discussion">Discussion</option>
                                <option value="presentation">Présentation</option>
                                <option value="approval">Approbation</option>
                                <option value="decision">Décision</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-body font-medium text-text-primary mb-2">Notes (optionnel)</label>
                        <input type="text" x-model="newItem.notes" placeholder="Notes ou description..." class="w-full px-3 py-2 border border-border rounded-lg bg-surface text-text-primary focus:outline-none focus:ring-2 focus:ring-ring">
                    </div>
                    <div class="flex items-center space-x-2 mt-4">
                        <button @click="addAgendaItem()" class="px-4 py-2 bg-primary text-primary-foreground rounded-lg hover:bg-primary/90 transition-colors">Ajouter</button>
                        <button @click="isAddingItem = false" class="px-4 py-2 border border-border rounded-lg text-text-primary hover:bg-muted transition-colors">Annuler</button>
                    </div>
                </div>

                <!-- Agenda Items -->
                <div class="space-y-4" data-agenda-list>
                    <template x-for="item in agendaItems" :key="item.id">
                        <div class="bg-surface border border-border rounded-lg p-4 cursor-move transition-smooth hover:elevation-1 hover:border-primary/20" data-agenda-item :data-id="item.id" draggable="true">
                            <div class="flex items-start space-x-4">
                                <!-- Order Number -->
                                <div class="flex-shrink-0 w-8 h-8 bg-primary text-primary-foreground rounded-full flex items-center justify-center text-sm font-body font-medium" x-text="item.order"></div>

                                <!-- Content -->
                                <div class="flex-1">
                                    <div class="flex items-center space-x-3 mb-2">
                                        <div class="w-8 h-8 rounded-lg flex items-center justify-center" :class="getItemTypeColor(item.type)">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" x-html="getItemTypeIcon(item.type)"></path>
                                            </svg>
                                        </div>
                                        <h4 class="font-body font-medium text-text-primary" x-text="item.title"></h4>
                                        <span class="text-sm text-text-secondary" x-text="formatDuration(item.duration)"></span>
                                    </div>

                                    <div class="flex items-center space-x-4 text-sm text-text-secondary mb-3">
                                        <span class="flex items-center space-x-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                            </svg>
                                            <span x-text="item.speaker"></span>
                                        </span>
                                        <span class="flex items-center space-x-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                            </svg>
                                            <span x-text="`${item.documents.length} document(s)`"></span>
                                        </span>
                                    </div>

                                    <div x-show="item.notes" class="text-sm text-text-secondary mb-3 bg-muted p-2 rounded" x-text="item.notes"></div>

                                    <!-- Documents -->
                                    <div x-show="item.documents.length > 0" class="space-y-2 mb-3">
                                        <template x-for="doc in item.documents" :key="doc.id">
                                            <div class="flex items-center space-x-2 text-sm">
                                                <svg class="w-3.5 h-3.5 text-text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path>
                                                </svg>
                                                <span class="text-text-primary" x-text="doc.name"></span>
                                                <span class="text-text-secondary" x-text="`(${doc.size})`"></span>
                                            </div>
                                        </template>
                                    </div>

                                    <!-- File Upload -->
                                    <div class="flex items-center space-x-2">
                                        <input type="file" multiple @change="handleFileUpload(item.id, $event.target.files)" class="hidden" :id="`file-${item.id}`">
                                        <button @click="document.getElementById(`file-${item.id}`).click()" class="px-3 py-1.5 text-text-secondary hover:text-text-primary transition-colors flex items-center space-x-2 text-sm">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path>
                                            </svg>
                                            <span>Joindre</span>
                                        </button>
                                    </div>
                                </div>

                                <!-- Actions -->
                                <div class="flex items-center space-x-2">
                                    <button @click="openEditAgendaItem(item.id)" class="p-1.5 text-text-secondary hover:text-text-primary transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                    </button>
                                    <button @click="deleteAgendaItem(item.id)" class="p-1.5 text-text-secondary hover:text-error transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                    <button class="p-1.5 text-text-secondary hover:text-text-primary transition-colors cursor-grab">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9h8M8 15h8"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Footer Actions -->
                <div class="flex items-center justify-between mt-6 pt-4 border-t border-border">
                    <div class="text-sm text-text-secondary">
                        Glissez-déposez les points pour réorganiser l'agenda
                    </div>
                    <div class="flex items-center space-x-2">
                        <button @click="saveAgenda()" class="px-4 py-2 bg-primary text-primary-foreground rounded-lg hover:bg-primary/90 transition-colors flex items-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>Sauvegarder</span>
                        </button>
                        <button @click="exportAgenda()" class="px-4 py-2 border border-border rounded-lg text-text-primary hover:bg-muted transition-colors flex items-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <span>Exporter PDF</span>
                        </button>
                        <button @click="shareAgenda()" class="px-4 py-2 border border-border rounded-lg text-text-primary hover:bg-muted transition-colors flex items-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"></path>
                            </svg>
                            <span>Partager</span>
                        </button>
                    </div>
                </div>

                <!-- Edit Agenda Item Modal -->
                <div x-show="showEditItemModal" x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
                    <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Modifier le point</h3>
                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Titre</label>
                                <input type="text" x-model="editItem.title" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Intervenant</label>
                                <input type="text" x-model="editItem.speaker" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Durée (min)</label>
                                <input type="number" x-model.number="editItem.duration" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                                <select x-model="editItem.type" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="discussion">Discussion</option>
                                    <option value="presentation">Présentation</option>
                                    <option value="approval">Approbation</option>
                                    <option value="decision">Décision</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                            <textarea x-model="editItem.notes" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                        </div>
                        <div class="mt-4 flex justify-end space-x-2">
                            <button @click="showEditItemModal = false" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">Annuler</button>
                            <button @click="saveEditedAgendaItem()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Sauvegarder</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions Tab Content -->
        <div x-show="activeTab === 'actions'" class="space-y-6">
            <div class="bg-card border border-border rounded-lg p-6">
                <!-- Header -->
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="font-heading font-semibold text-lg text-text-primary">
                            Suivi des Actions
                        </h3>
                        <p class="text-sm text-text-secondary mt-1" x-text="`${actionItems.length} actions • ${getCompletedActionsCount()} terminées • ${getOverdueActionsCount()} en retard`">
                        </p>
                    </div>
                    
                    <div class="flex items-center space-x-2">
                        <button @click="openNewActionModal()" class="px-4 py-2 bg-primary text-primary-foreground rounded-lg hover:bg-primary/90 transition-colors flex items-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            <span>Nouvelle Action</span>
                        </button>
                    </div>
                </div>

                

                <!-- Stats Cards -->
                <div class="grid grid-cols-4 gap-4 mb-6">
                    <div class="bg-surface border border-border rounded-lg p-4 text-center">
                        <div class="text-2xl font-heading font-bold text-text-primary" x-text="actionItems.length"></div>
                        <div class="text-sm text-text-secondary">Total</div>
                    </div>
                    <div class="bg-surface border border-border rounded-lg p-4 text-center">
                        <div class="text-2xl font-heading font-bold text-blue-600" x-text="getInProgressActionsCount()"></div>
                        <div class="text-sm text-text-secondary">En cours</div>
                    </div>
                    <div class="bg-surface border border-border rounded-lg p-4 text-center">
                        <div class="text-2xl font-heading font-bold text-green-600" x-text="getCompletedActionsCount()"></div>
                        <div class="text-sm text-text-secondary">Terminées</div>
                    </div>
                    <div class="bg-surface border border-border rounded-lg p-4 text-center">
                        <div class="text-2xl font-heading font-bold text-red-600" x-text="getOverdueActionsCount()"></div>
                        <div class="text-sm text-text-secondary">En retard</div>
                    </div>
                </div>

                <!-- Filters -->
                <div class="flex items-center space-x-4 mb-6">
                    <div class="flex-1">
                        <div class="relative">
                            <input type="text" x-model="actionSearchTerm" placeholder="Rechercher par titre ou assigné..." class="w-full px-3 py-2 pl-10 border border-border rounded-lg bg-surface text-text-primary focus:outline-none focus:ring-2 focus:ring-ring">
                            <svg class="w-4 h-4 absolute left-3 top-2.5 text-text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                    </div>
                    
                    <select x-model="actionFilterStatus" class="px-3 py-2 border border-border rounded-lg bg-surface text-text-primary focus:outline-none focus:ring-2 focus:ring-ring">
                        <option value="all">Tous les statuts</option>
                        <option value="pending">En attente</option>
                        <option value="in-progress">En cours</option>
                        <option value="completed">Terminé</option>
                        <option value="overdue">En retard</option>
                    </select>

                    <select x-model="actionFilterPriority" class="px-3 py-2 border border-border rounded-lg bg-surface text-text-primary focus:outline-none focus:ring-2 focus:ring-ring">
                        <option value="all">Toutes priorités</option>
                        <option value="high">Élevée</option>
                        <option value="medium">Moyenne</option>
                        <option value="low">Faible</option>
                    </select>
                </div>

                <!-- Actions List -->
                <div class="space-y-4">
                    <template x-for="action in getFilteredActions()" :key="action.id">
                        <div class="bg-surface border border-border rounded-lg p-4 hover:elevation-1 transition-smooth">
                            <div class="flex items-start space-x-4">
                                <!-- Status Icon -->
                                <div class="w-10 h-10 rounded-lg flex items-center justify-center" :class="getActionStatusColor(action.status)">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="getActionStatusIcon(action.status)"></path>
                                    </svg>
                                </div>

                                <!-- Content -->
                                <div class="flex-1">
                                    <div class="flex items-center space-x-3 mb-2">
                                        <h4 class="font-body font-medium text-text-primary" x-text="action.title"></h4>
                                        <span class="flex items-center space-x-1" :class="getActionPriorityColor(action.priority)">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5z"></path>
                                            </svg>
                                            <span class="text-xs font-caption" x-text="getActionPriorityLabel(action.priority)"></span>
                                        </span>
                                    </div>

                                    <p class="text-sm text-text-secondary mb-3 line-clamp-2" x-text="action.description"></p>

                                    <div class="flex items-center space-x-6 text-sm text-text-secondary mb-3">
                                        <span class="flex items-center space-x-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                            </svg>
                                            <span x-text="getAssigneeName(action)"></span>
                                        </span>
                                        <span class="flex items-center space-x-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                            <span x-text="`Échéance: ${formatActionDate(action.dueDate)}`"></span>
                                            <span x-show="getDaysUntilDue(action.dueDate) < 0" class="text-red-600 font-medium" x-text="`(${Math.abs(getDaysUntilDue(action.dueDate))} jours de retard)`"></span>
                                            <span x-show="getDaysUntilDue(action.dueDate) >= 0 && getDaysUntilDue(action.dueDate) <= 3" class="text-orange-600 font-medium" x-text="`(${getDaysUntilDue(action.dueDate)} jours restants)`"></span>
                                        </span>
                                        <span class="flex items-center space-x-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                            </svg>
                                            <span x-text="`${action.comments} commentaires`"></span>
                                        </span>
                                        <span class="flex items-center space-x-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path>
                                            </svg>
                                            <span x-text="`${action.attachments} pièces jointes`"></span>
                                        </span>
                                    </div>

                                    <!-- Progress Bar -->
                                    <div class="mb-3">
                                        <div class="flex items-center justify-between text-xs text-text-secondary mb-1">
                                            <span>Progression</span>
                                            <span x-text="`${action.progress}%`"></span>
                                        </div>
                                        <div class="w-full bg-muted rounded-full h-2">
                                            <div class="h-2 rounded-full transition-all" :class="action.status === 'completed' ? 'bg-green-500' : action.status === 'overdue' ? 'bg-red-500' : 'bg-blue-500'" :style="`width: ${action.progress}%`"></div>
                                        </div>
                                    </div>

                                    <!-- Meeting Reference -->
                                    <div class="text-xs text-text-secondary bg-muted px-2 py-1 rounded inline-block" x-text="`Issu de: ${action.meetingTitle}`"></div>
                                </div>

                                <!-- Assignee Avatar -->
                                <div class="flex-shrink-0">
                                    <img :src="action.assigneeAvatar" :alt="getAssigneeName(action)" class="w-10 h-10 rounded-full object-cover">
                                </div>

                                <!-- Actions -->
                                <div class="flex items-center space-x-2">
                                    <button @click="editAction(action)" class="p-1.5 text-text-secondary hover:text-text-primary transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                    </button>
                                    <button @click="openActionComments(action)" class="p-1.5 text-text-secondary hover:text-text-primary transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                        </svg>
                                    </button>
                                    <button @click="deleteAction(action.id)" class="p-1.5 text-text-secondary hover:text-error transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <div x-show="getFilteredActions().length === 0" class="text-center py-12">
                    <svg class="w-12 h-12 text-text-secondary mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <h4 class="font-body font-medium text-text-primary mb-2">
                        Aucune action trouvée
                    </h4>
                    <p class="text-sm text-text-secondary">
                        Modifiez vos filtres ou créez une nouvelle action
                    </p>
                </div>

                <!-- Footer -->
                <div class="flex items-center justify-between mt-6 pt-4 border-t border-border">
                    <div class="text-sm text-text-secondary" x-text="`${getFilteredActions().length} action(s) affichée(s)`"></div>
                    <div class="flex items-center space-x-2">
                        <button @click="exportActions()" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 flex items-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <span>Exporter</span>
                        </button>
                        
                    </div>
                </div>
            </div>
        </div>

        <!-- New Action Modal -->
        <div id="newActionModal" x-show="showNewActionModal" x-cloak class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg p-6 w-full max-w-2xl">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Nouvelle Action</h3>
                <form>
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Titre *</label>
                            <input type="text" name="title" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Assigné à *</label>
                            <select name="assignee" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Sélectionner un assigné</option>
                                @foreach($users as $u)
                                    <option value="{{ $u->name }}" data-user-id="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Date d'échéance *</label>
                            <input type="date" name="dueDate" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Priorité *</label>
                            <select name="priority" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Sélectionner une priorité</option>
                                <option value="low">Faible</option>
                                <option value="medium">Moyenne</option>
                                <option value="high">Élevée</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea name="description" rows="3" placeholder="Description de l'action..." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Réunion associée</label>
                        <select name="meetingId" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Sélectionner une réunion (optionnel)</option>
                        </select>
                    </div>
                    <div class="flex justify-end space-x-3 mt-6">
                        <button type="button" @click="showNewActionModal = false" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                            Annuler
                        </button>
                        <button type="button" @click="createActionFromForm()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Créer l'action
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Keyboard Shortcuts Help -->
    <div class="fixed bottom-6 left-6">
        <button class="px-3 py-1.5 text-text-secondary hover:text-text-primary transition-colors text-sm">
            <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
            </svg>
            Raccourcis clavier
        </button>
    </div>



    <!-- Edit Action Modal -->
    <div id="editActionModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" style="display: none;">
        <div class="bg-white rounded-lg p-6 w-full max-w-2xl">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Modifier l'Action</h3>
            <form @submit.prevent="submitEditActionForm" onsubmit="window.meetingsApp && window.meetingsApp.submitEditActionForm(event)" data-action-id="">
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Titre de l'action</label>
                        <input type="text" name="title" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Assigné à</label>
                        <select name="assignee" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Sélectionner un assigné</option>
                            @foreach($users as $u)
                                <option value="{{ $u->name }}" data-user-id="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Date d'échéance</label>
                        <input type="date" name="dueDate" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Statut</label>
                        <select name="status" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="pending">En attente</option>
                            <option value="in-progress">En cours</option>
                            <option value="completed">Terminé</option>
                            <option value="cancelled">Annulé</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Priorité</label>
                        <select name="priority" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="low">Faible</option>
                            <option value="medium">Moyenne</option>
                            <option value="high">Élevée</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Progression (%)</label>
                        <input type="number" name="progress" min="0" max="100" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea name="description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
                </div>
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" @click="closeModal('editActionModal')" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                        Annuler
                    </button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Sauvegarder
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Action Comments Modal -->
    <div id="actionCommentsModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" style="display: none;">
        <div class="bg-white rounded-lg p-6 w-full max-w-2xl max-h-[80vh] overflow-hidden">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Commentaires</h3>
                <button @click="closeModal('actionCommentsModal')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="flex-1 overflow-auto mb-4">
                <div id="commentsList" class="space-y-4">
                    <!-- Comments will be loaded here -->
                </div>
            </div>
            <form @submit="submitActionComment($event)" onsubmit="window.meetingsApp && window.meetingsApp.submitActionComment(event)" class="flex space-x-2">
                <input type="text" id="newComment" placeholder="Ajouter un commentaire..." class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Envoyer
                </button>
            </form>
        </div>
    </div>

    <!-- Create Meeting Modal (disabled, use create.blade.php) -->
<!--
      <div class="bg-white rounded-lg shadow-lg w-full max-w-2xl p-6" @click.stop>
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-lg font-semibold text-gray-900">Créer une réunion</h3>
          <button @click="showCreateMeetingModal = false" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
          </button>
        </div>
        <form @submit.prevent="submitCreateMeeting">
          <div class="grid grid-cols-2 gap-4">
            <div class="col-span-2">
              <label class="block text-sm font-medium text-gray-700 mb-1">Titre</label>
              <input type="text" x-model="createForm.title" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="Ex: Réunion Comité d'Audit - Q1 2025">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Comité</label>
              <select x-model="createForm.committee_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <option value="">Sélectionner</option>
                @foreach($committees as $c)
                  <option value="{{ $c->id }}">{{ $c->name }}</option>
                @endforeach
              </select>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Date</label>
              <input type="date" x-model="createForm.date" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Heure</label>
              <input type="time" x-model="createForm.time" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Durée (min)</label>
              <input type="number" x-model.number="createForm.duration" min="15" max="480" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="120">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Lieu</label>
              <input type="text" x-model="createForm.location" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="Salle de Conférence A">
            </div>
            <div class="col-span-2">
              <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
              <textarea x-model="createForm.agenda" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="Ordre du jour / description"></textarea>
            </div>
          </div>

          <div class="mt-4">
            <h4 class="font-medium text-gray-900 mb-2">Participants</h4>
            <div class="flex items-center space-x-2">
              <select x-model="participantDraft.user_id" class="px-3 py-2 border border-gray-300 rounded-lg">
                <option value="">Sélectionner un utilisateur</option>
                @foreach($users as $u)
                  <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                @endforeach
              </select>
              <input type="text" x-model="participantDraft.name" placeholder="Nom" class="px-3 py-2 border border-gray-300 rounded-lg">
              <input type="email" x-model="participantDraft.email" placeholder="Email" class="px-3 py-2 border border-gray-300 rounded-lg">
              <select x-model="participantDraft.role" class="px-3 py-2 border border-gray-300 rounded-lg">
                <option value="">Rôle</option>
                <option value="Président">Président</option>
                <option value="Membre">Membre</option>
                <option value="Invité">Invité</option>
                <option value="Secrétaire">Secrétaire</option>
              </select>
              <button type="button" @click="pushCreateParticipant" class="px-3 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">Ajouter</button>
            </div>
            <div class="mt-2 space-y-1">
              <template x-for="(p, idx) in createForm.participants" :key="idx">
                <div class="text-sm text-gray-700">• <span x-text="p.name || p.email"></span> — <span x-text="p.role || 'Participant'"></span></div>
              </template>
            </div>
          </div>

          <div class="mt-4">
            <h4 class="font-medium text-gray-900 mb-2">Documents</h4>
            <div class="flex items-center space-x-2">
              <input type="text" x-model="documentDraft.name" placeholder="Nom" class="px-3 py-2 border border-gray-300 rounded-lg">
              <select x-model="documentDraft.document_type" class="px-3 py-2 border border-gray-300 rounded-lg">
                <option value="agenda">Ordre du jour</option>
                <option value="minutes">Procès-verbal</option>
                <option value="report">Rapport</option>
                <option value="presentation">Présentation</option>
                <option value="other">Autre</option>
              </select>
              <input type="file" @change="e => documentDraft.file = e.target.files[0]" class="px-3 py-2 border border-gray-300 rounded-lg">
              <button type="button" @click="pushCreateDocument" class="px-3 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">Joindre</button>
            </div>
            <div class="mt-2 space-y-1">
              <template x-for="(d, idx) in createForm.documents" :key="idx">
                <div class="text-sm text-gray-700">• <span x-text="d.name"></span> — <span x-text="translateDocumentType(d.document_type)"></span></div>
              </template>
            </div>
          </div>

          <div class="mt-6 flex justify-end space-x-2">
            <button type="button" @click="showCreateMeetingModal = false" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">Annuler</button>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Créer</button>
          </div>
        </form>
      </div>
    </div>
</div>
-->

<script>
function calendarData(meetings, actionItems = []) {
    // Si actionItems est vide côté vue, tenter de le récupérer depuis une variable injectée
    try { if (!Array.isArray(actionItems) || actionItems.length === 0) { actionItems = @js($actionItems ?? []); } } catch(e) {}
    return {
        activeTab: 'calendar',
        showAdvancedFiltersPanel: false,
        // Advanced filters state
        advFilters: {
            assignee: 'all',
            statuses: [],
            priorities: [],
            dateFrom: '',
            dateTo: ''
        },
        showEditItemModal: false,
        editItem: { id: null, title: '', speaker: '', duration: 0, type: 'discussion', notes: '' },
        selectedMeeting: null,
        selectedDate: null,
        editMode: false,
        viewMode: 'month',
        currentDate: new Date(),
        showParticipantModal: false,
        showDocumentModal: false,
        newParticipant: { name: '', email: '', role: '', is_required: false },
        newDocument: { name: '', file: null, document_type: 'agenda' },
        meetings: meetings,
        
        // Agenda Builder variables
        agendaItems: [],
        
        isAddingItem: false,
        newItem: {
            title: "",
            duration: 15,
            speaker: "",
            type: "discussion",
            notes: ""
        },

        // Action Tracker variables
        actionItems: actionItems,
        actionSearchTerm: "",
        actionFilterStatus: "all",
        actionFilterPriority: "all",
        showNewActionModal: false,
        showCreateMeetingModal: false,
        createForm: { title: '', committee_id: '', date: '', time: '', duration: 120, location: '', agenda: '', participants: [], documents: [] },
        participantDraft: { user_id: '', name: '', email: '', role: '' },
        documentDraft: { name: '', document_type: 'agenda', file: null },
        
        init() {
            window.meetingsApp = this;
            // Restaurer la dernière réunion sélectionnée
            const lastMeetingId = localStorage.getItem('lastSelectedMeetingId');
            if (lastMeetingId) {
                this.loadMeetingData(parseInt(lastMeetingId, 10)).then(() => {
                    // ok
                }).catch(() => {});
            }
            // Activer le drag & drop sur la liste d'agenda
            this.$nextTick(() => {
                const container = document.querySelector('[x-data] [data-agenda-list]');
                if (!container) return;
                let dragged;
                container.addEventListener('dragstart', (e) => {
                    const el = e.target.closest('[data-agenda-item]');
                    if (!el) return;
                    dragged = el;
                    e.dataTransfer.effectAllowed = 'move';
                    el.classList.add('opacity-60');
                });
                container.addEventListener('dragend', (e) => {
                    if (dragged) dragged.classList.remove('opacity-60');
                    dragged = null;
                    // Recalculer l'ordre et sauvegarder
                    this.reindexAgendaOrders();
                });
                container.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    const el = e.target.closest('[data-agenda-item]');
                    if (!dragged || !el || dragged === el) return;
                    const rect = el.getBoundingClientRect();
                    const next = (e.clientY - rect.top) / (rect.bottom - rect.top) > 0.5;
                    el.parentNode.insertBefore(dragged, next ? el.nextSibling : el);
                });
            });
        },

        get filteredMeetings() {
            return this.meetings;
        },

        selectMeeting(meeting) {
            if (meeting && meeting.id) {
                this.loadMeetingData(meeting.id);
                localStorage.setItem('lastSelectedMeetingId', String(meeting.id));
            } else if (meeting) {
                this.selectedMeeting = { ...meeting };
            }
        },

        async loadMeetingData(meetingId) {
            try {
                const response = await fetch(`/meetings/${meetingId}`);
                const data = await response.json();
                console.log('Données reçues:', data);
                
                // Transformer les données pour correspondre au format attendu
                this.selectedMeeting = {
                    id: data.id,
                    title: data.title,
                    committee: data.committee,
                    date: data.date,
                    time: data.time,
                    duration: data.duration,
                    status: data.status,
                    preparationStatus: data.preparationStatus,
                    location: data.location,
                    type: data.type,
                    description: data.description || '',
                    participants: data.participants_list || [],
                    documents: data.documents_list || []
                };
                this.agendaItems = Array.isArray(data.agenda_items) ? data.agenda_items : [];
                this.$nextTick(() => {});

            } catch (error) {
                console.error('Erreur lors du chargement des données de la réunion:', error);
            }
        },

        async saveMeeting() {
            if (!this.selectedMeeting) return;
            
            try {
                const response = await fetch(`/meetings/${this.selectedMeeting.id}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(this.selectedMeeting)
                });

                if (response.ok) {
                    // Mettre à jour la liste des réunions
                    const updatedMeeting = await response.json();
                    const index = this.meetings.findIndex(m => m.id === updatedMeeting.id);
                    if (index !== -1) {
                        this.meetings[index] = updatedMeeting;
                    }
                    alert('Réunion sauvegardée avec succès');
                }
            } catch (error) {
                console.error('Erreur lors de la sauvegarde:', error);
                alert('Erreur lors de la sauvegarde');
            }
        },

        async addParticipant() {
            if (!this.selectedMeeting) return;
            // Préremplir name/email si user sélectionné
            if (this.newParticipant.user_id && (!this.newParticipant.name || !this.newParticipant.email)) {
                const user = Array.from(document.querySelectorAll('[x-model="newParticipant.user_id"] option'))
                  .find(o => o.value == this.newParticipant.user_id);
                if (user) {
                    const label = user.textContent;
                    const match = label.match(/^(.*?) \((.*?)\)$/);
                    if (match) {
                        if (!this.newParticipant.name) this.newParticipant.name = match[1];
                        if (!this.newParticipant.email) this.newParticipant.email = match[2];
                    }
                }
            }
            if (!this.selectedMeeting) return;
            
            try {
                const response = await fetch(`/meetings/${this.selectedMeeting.id}/participants`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(this.newParticipant)
                });

                if (!response.ok) {
                    const errorText = await response.text();
                    console.error('Participant add failed:', errorText);
                    alert('Erreur lors de l\'ajout du participant');
                    return;
                }

                let payload;
                try {
                    payload = await response.json();
                } catch (e) {
                    const text = await response.text();
                    console.error('Invalid JSON participant response:', text);
                    alert('Réponse invalide du serveur (participant)');
                    return;
                }
                const participant = payload.participant || payload;
                if (this.selectedMeeting && this.selectedMeeting.participants) {
                    this.selectedMeeting.participants.push(participant);
                }
                this.newParticipant = { name: '', email: '', role: '', is_required: false };
                this.showParticipantModal = false;
            } catch (error) {
                console.error('Erreur lors de l\'ajout du participant:', error);
            }
        },

        async updateParticipantStatus(participantId, status) {
            if (!this.selectedMeeting) return;
            
            try {
                const response = await fetch(`/meetings/${this.selectedMeeting.id}/participants/${participantId}/status`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ status })
                });

                if (response.ok) {
                    const participant = this.selectedMeeting && this.selectedMeeting.participants ? 
                    this.selectedMeeting.participants.find(p => p.id === participantId) : null;
                    if (participant) {
                        participant.status = status;
                    }
                }
            } catch (error) {
                console.error('Erreur lors de la mise à jour du statut:', error);
            }
        },

        async attachExistingDocument() {
            if (!this.selectedMeeting || !this.newDocument.existing_id) return;
            try {
                const response = await fetch(`/meetings/${this.selectedMeeting.id}/documents`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        existing_id: this.newDocument.existing_id,
                        name: '',
                        document_type: 'other'
                    })
                });
                if (response.ok) {
                    const payload = await response.json();
                    const doc = payload.document || payload;
                    // Normalize keys for UI consistency
                    doc.type = doc.type || doc.document_type || 'other';
                    if (this.selectedMeeting && this.selectedMeeting.documents) {
                        this.selectedMeeting.documents.push(doc);
                    }
                    this.newDocument.existing_id = '';
                    this.showDocumentModal = false;
                }
            } catch (e) {
                console.error('Erreur attachement document:', e);
            }
                    },
 
         async addDocument() {
            if (!this.selectedMeeting) return;
            
            const formData = new FormData();
            formData.append('name', this.newDocument.name);
            formData.append('document_type', this.newDocument.document_type);
            formData.append('document', this.newDocument.file);
            
            try {
                const response = await fetch(`/meetings/${this.selectedMeeting.id}/documents`, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: formData
                });

                if (response.ok) {
                    const payload = await response.json();
                    const doc = payload.document || payload;
                    doc.type = doc.type || doc.document_type || 'other';
                    if (this.selectedMeeting && this.selectedMeeting.documents) {
                        this.selectedMeeting.documents.push(doc);
                    }
                    this.resetDocumentForm();
                    this.showDocumentModal = false;
                }
            } catch (error) {
                console.error('Erreur lors de l\'ajout du document:', error);
            }
        },

        async downloadDocument(documentId) {
            try {
                const response = await fetch(`/meetings/${this.selectedMeeting.id}/documents/${documentId}/download`);
                if (response.ok) {
                    const blob = await response.blob();
                    const url = window.URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = '';
                    document.body.appendChild(a);
                    a.click();
                    window.URL.revokeObjectURL(url);
                    document.body.removeChild(a);
                }
            } catch (error) {
                console.error('Erreur lors du téléchargement:', error);
            }
        },

        async deleteDocument(documentId) {
            if (!this.selectedMeeting) return;
            
            if (!confirm('Êtes-vous sûr de vouloir supprimer ce document ?')) return;
            
            try {
                const response = await fetch(`/meetings/${this.selectedMeeting.id}/documents/${documentId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                if (response.ok) {
                    if (this.selectedMeeting && this.selectedMeeting.documents) {
                        this.selectedMeeting.documents = this.selectedMeeting.documents.filter(d => d.id !== documentId);
                    }
                }
            } catch (error) {
                console.error('Erreur lors de la suppression du document:', error);
            }
        },

        async sendInvitations() {
            if (!this.selectedMeeting) return;
            
            if (!confirm('Envoyer les invitations pour cette réunion ?')) return;
            
            try {
                const response = await fetch(`/meetings/${this.selectedMeeting.id}/send-invitations`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                if (response.ok) {
                    alert('Invitations envoyées avec succès');
                }
            } catch (error) {
                console.error('Erreur lors de l\'envoi des invitations:', error);
            }
        },

        async duplicateMeeting() {
            if (!this.selectedMeeting) return;
            
            if (!confirm('Dupliquer cette réunion ?')) return;
            
            try {
                const response = await fetch(`/meetings/${this.selectedMeeting.id}/duplicate`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                if (response.ok) {
                    const newMeeting = await response.json();
                    this.meetings.push(newMeeting);
                    alert('Réunion dupliquée avec succès');
                }
            } catch (error) {
                console.error('Erreur lors de la duplication:', error);
            }
        },

        async deleteMeeting() {
            if (!this.selectedMeeting) return;
            
            if (!confirm('Êtes-vous sûr de vouloir supprimer cette réunion ?')) return;
            
            try {
                const response = await fetch(`/meetings/${this.selectedMeeting.id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                if (response.ok) {
                    this.meetings = this.meetings.filter(m => m.id !== this.selectedMeeting.id);
                    this.selectedMeeting = null;
                    alert('Réunion supprimée avec succès');
                }
            } catch (error) {
                console.error('Erreur lors de la suppression:', error);
            }
        },

        navigateMonth(direction) {
            this.currentDate.setMonth(this.currentDate.getMonth() + direction);
        },

        formatDate() {
            return this.currentDate.toLocaleDateString('fr-FR', { month: 'long', year: 'numeric' });
        },

        getDaysInMonth() {
            const days = [];
            const firstDayOfMonth = new Date(this.currentDate.getFullYear(), this.currentDate.getMonth(), 1);
            const lastDayOfMonth = new Date(this.currentDate.getFullYear(), this.currentDate.getMonth() + 1, 0);
            const startDayOfWeek = firstDayOfMonth.getDay();

            for (let i = 0; i < startDayOfWeek; i++) {
                days.push(null);
            }

            for (let i = 1; i <= lastDayOfMonth.getDate(); i++) {
                days.push(i);
            }

            return days;
        },

        getMeetingsForDate(day) {
            if (!day) return [];
            const meetingsForDay = this.meetings.filter(meeting => {
                const meetingDate = new Date(meeting.date);
                return meetingDate.getDate() === day && meetingDate.getMonth() === this.currentDate.getMonth();
            });
            console.log(`Réunions pour le jour ${day}:`, meetingsForDay);
            return meetingsForDay;
        },

        isToday(day) {
            if (!day) return false;
            const today = new Date();
            return today.getDate() === day && today.getMonth() === this.currentDate.getMonth() && today.getFullYear() === this.currentDate.getFullYear();
        },

        handleDateClick(day) {
            if (day) {
                this.selectedDate = day;
                const meetings = this.getMeetingsForDate(day);
                if (meetings.length > 0) {
                    this.selectMeeting(meetings[0]);
                }
            }
        },

        getCommitteeColor(committee) {
            const colors = {
                'audit': 'bg-blue-100 text-blue-800 border-blue-200',
                'governance': 'bg-green-100 text-green-800 border-green-200',
                'strategic': 'bg-purple-100 text-purple-800 border-purple-200',
                'board': 'bg-amber-100 text-amber-800 border-amber-200'
            };
            return colors[committee] || 'bg-gray-100 text-gray-800 border-gray-200';
        },

        getPreparationStatusColor(status) {
            const colors = {
                'complete': 'text-success',
                'in-progress': 'text-warning',
                'pending': 'text-error'
            };
            return colors[status] || 'text-text-secondary';
        },

        getPreparationStatusText(status) {
            const texts = {
                'complete': 'Prêt',
                'in-progress': 'En cours',
                'pending': 'En attente'
            };
            return texts[status] || '';
        },

        formatMeetingDate(date) {
            return new Date(date).toLocaleDateString('fr-FR');
        },

        getAssigneeName(action) {
            // Support both string and object formats for assignee
            if (!action) return '';
            const a = action.assignee;
            if (typeof a === 'string') return a;
            if (a && typeof a === 'object') return a.name || a.fullName || a.email || '';
            return '';
        },

        getCommitteeInfo(committee) {
            const committees = {
                'audit': { name: "Comité d'Audit", color: "text-blue-600", bg: "bg-blue-50" },
                'governance': { name: "Comité de Gouvernance", color: "text-green-600", bg: "bg-green-50" },
                'strategic': { name: "Comité des Orientations Stratégiques", color: "text-purple-600", bg: "bg-purple-50" },
                'board': { name: "Conseil d'Administration", color: "text-amber-600", bg: "bg-amber-50" }
            };
            return committees[committee] || committees.audit;
        },

        getStatusColor(status) {
            const colors = {
                'confirmed': 'text-success bg-success/10',
                'pending': 'text-warning bg-warning/10',
                'declined': 'text-error bg-error/10',
                'draft': 'text-text-secondary bg-muted',
                'final': 'text-accent bg-accent/10'
            };
            return colors[status] || 'text-text-secondary bg-muted';
        },

        formatDateTime(date, time) {
            if (!date) return '';
            const dateObj = new Date(date);
            const formattedDate = dateObj.toLocaleDateString('fr-FR', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
            return `${formattedDate} à ${time}`;
        },

        cancelEdit() {
            this.editMode = false;
            this.loadMeetingData(this.selectedMeeting.id);
        },

        resetDocumentForm() {
            this.newDocument = {
                name: '',
                file: null,
                document_type: 'agenda'
            };
        },

        testSelectMeeting() {
            // This function is for testing purposes only.
            // It will select the first meeting in the list if available.
            if (this.meetings.length > 0) {
                this.selectMeeting(this.meetings[0]);
            } else {
                alert('Aucune réunion trouvée pour le test.');
            }
        },

        openParticipantModal() {
            this.showParticipantModal = true;
            this.newParticipant = { name: '', email: '', role: '', is_required: false };
        },

        openDocumentModal() {
            this.showDocumentModal = true;
            this.newDocument = { name: '', file: null, document_type: 'agenda' };
        },

        getParticipantStatusColor(status) {
            const colors = {
                'confirmed': 'text-success bg-success/10',
                'pending': 'text-warning bg-warning/10',
                'declined': 'text-error bg-error/10'
            };
            return colors[status] || 'text-text-secondary bg-muted';
        },

        translateParticipantStatus(status) {
            const translations = {
                'confirmed': 'Confirmé',
                'pending': 'En attente',
                'declined': 'Décliné'
            };
            return translations[status] || status;
        },

        getDocumentTypeIcon(type) {
            const icons = {
                'agenda': { path: 'M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-7-3a4 4 0 11-8 0 4 4 0 018 0z', color: 'text-blue-600', bg: 'bg-blue-100' },
                'minutes': { path: 'M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', color: 'text-green-600', bg: 'bg-green-100' },
                'report': { path: 'M9 17v-2m3 2v2m-3-2h3M7 9V7a5 5 0 0110 0v2a2 2 0 01-2 2H9a2 2 0 01-2-2zm4-4a2 2 0 10-4 0v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2h-2z', color: 'text-purple-600', bg: 'bg-purple-100' },
                'presentation': { path: 'M11 19V5H6a2 2 0 00-2 2v10a2 2 0 002 2h5a2 2 0 002-2zm-4-5a1 1 0 10-2 0 1 1 0 002 0zm5 0a1 1 0 10-2 0 1 1 0 002 0z', color: 'text-amber-600', bg: 'bg-amber-100' },
                'other': { path: 'M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', color: 'text-gray-600', bg: 'bg-gray-100' }
            };
            return icons[type] || icons.other;
        },

        getDocumentStatusColor(status) {
            const map = {
                final: 'bg-green-100 text-green-700',
                draft: 'bg-yellow-100 text-yellow-700',
            };
            return map[status] || 'bg-gray-100 text-gray-600';
        },

        translateDocumentStatus(status) {
            const map = { final: 'Final', draft: 'Brouillon' };
            return map[status] || 'Brouillon';
        },

        loadDocumentPreview(document) {
            const url = document.file_url || (document.file_path ? `/storage/${document.file_path}` : null);
            if (url) {
                window.open(url, '_blank');
            } else {
                alert('Aucun fichier disponible pour la prévisualisation.');
            }
        },

        async deleteParticipant(participantId) {
            if (!this.selectedMeeting) return;
            
            if (confirm('Êtes-vous sûr de vouloir supprimer ce participant ?')) {
                try {
                    const response = await fetch(`/meetings/${this.selectedMeeting.id}/participants/${participantId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    });

                    if (response.ok) {
                        if (this.selectedMeeting && this.selectedMeeting.participants) {
                    this.selectedMeeting.participants = this.selectedMeeting.participants.filter(p => p.id !== participantId);
                }
                    }
                } catch (error) {
                    console.error('Erreur lors de la suppression du participant:', error);
                }
            }
        },

        async deleteDocument(documentId) {
            if (!this.selectedMeeting) return;
            
            if (confirm('Êtes-vous sûr de vouloir supprimer ce document ?')) {
                try {
                    const response = await fetch(`/meetings/${this.selectedMeeting.id}/documents/${documentId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    });

                    if (response.ok) {
                        if (this.selectedMeeting && this.selectedMeeting.documents) {
                            this.selectedMeeting.documents = this.selectedMeeting.documents.filter(d => d.id !== documentId);
                        }
                    }
                } catch (error) {
                    console.error('Erreur lors de la suppression du document:', error);
                }
            }
        },

        async sendInvitations() {
            if (!this.selectedMeeting) return;
            
            try {
                const response = await fetch(`/meetings/${this.selectedMeeting.id}/send-invitations`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                if (response.ok) {
                    alert('Invitations envoyées avec succès !');
                } else {
                    const error = await response.json();
                    alert('Erreur lors de l\'envoi des invitations: ' + error.message);
                }
            } catch (error) {
                console.error('Erreur lors de l\'envoi des invitations:', error);
                alert('Erreur lors de l\'envoi des invitations');
            }
        },

        async deleteMeeting() {
            if (!this.selectedMeeting) return;
            
            if (confirm('Êtes-vous sûr de vouloir supprimer cette réunion ?')) {
                try {
                    const response = await fetch(`/meetings/${this.selectedMeeting.id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    });

                    if (response.ok) {
                        this.meetings = this.meetings.filter(m => m.id !== this.selectedMeeting.id);
                        this.selectedMeeting = null;
                        alert('Réunion supprimée avec succès');
                    }
                } catch (error) {
                    console.error('Erreur lors de la suppression:', error);
                    alert('Erreur lors de la suppression');
                }
            }
        },

        // Agenda Builder functions
        getItemTypeIcon(type) {
            const icons = {
                opening: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1m4 0h1m-6 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>',
                approval: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>',
                presentation: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-7-3a4 4 0 11-8 0 4 4 0 018 0z"></path>',
                discussion: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>',
                decision: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>',
                closing: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>'
            };
            return icons[type] || icons.discussion;
        },

        getItemTypeColor(type) {
            const colors = {
                opening: 'text-green-600 bg-green-50',
                approval: 'text-blue-600 bg-blue-50',
                presentation: 'text-purple-600 bg-purple-50',
                discussion: 'text-orange-600 bg-orange-50',
                decision: 'text-red-600 bg-red-50',
                closing: 'text-gray-600 bg-gray-50'
            };
            return colors[type] || 'text-gray-600 bg-gray-50';
        },

        formatDuration(minutes) {
            const hours = Math.floor(minutes / 60);
            const mins = minutes % 60;
            return hours > 0 ? `${hours}h ${mins}min` : `${mins}min`;
        },

        getTotalDuration() {
            return this.agendaItems.reduce((total, item) => total + item.duration, 0);
        },

        addAgendaItem() {
            if (!this.newItem.title.trim()) return;

            const item = {
                id: Date.now(),
                ...this.newItem,
                documents: [],
                order: this.agendaItems.length + 1
            };

            this.agendaItems.push(item);
            this.newItem = {
                title: "",
                duration: 15,
                speaker: "",
                type: "discussion",
                notes: ""
            };
            this.isAddingItem = false;
        },

        deleteAgendaItem(itemId) {
            this.agendaItems = this.agendaItems
                .filter(item => item.id !== itemId)
                .map((item, index) => ({ ...item, order: index + 1 }));
        },
        openEditAgendaItem(itemId) {
            const it = this.agendaItems.find(i => i.id === itemId);
            if (!it) return;
            this.editItem = { id: it.id, title: it.title, speaker: it.speaker, duration: it.duration, type: it.type, notes: it.notes };
            this.showEditItemModal = true;
        },
        saveEditedAgendaItem() {
            const idx = this.agendaItems.findIndex(i => i.id === this.editItem.id);
            if (idx === -1) return;
            const updated = { ...this.agendaItems[idx], ...this.editItem };
            this.agendaItems.splice(idx, 1, updated);
            // Re-numéroter l'ordre au cas où
            this.agendaItems = this.agendaItems.map((it, i) => ({ ...it, order: i + 1 }));
            this.showEditItemModal = false;
        },

        handleFileUpload(itemId, files) {
            this.agendaItems = this.agendaItems.map(item => {
                if (item.id === itemId) {
                    const newDocuments = Array.from(files).map(file => ({
                        id: Date.now() + Math.random(),
                        name: file.name,
                        size: `${(file.size / 1024).toFixed(0)} KB`
                    }));
                    return {
                        ...item,
                        documents: [...item.documents, ...newDocuments]
                    };
                }
                return item;
            });
        },

        saveAgenda() {
            console.log('Saving agenda:', this.agendaItems);
            alert('Agenda sauvegardé avec succès !');
        },

        getFilteredActions() {
            console.log('=== getFilteredActions called ===');
            console.log('actionItems:', this.actionItems);
            console.log('actionSearchTerm:', this.actionSearchTerm);
            console.log('actionFilterStatus:', this.actionFilterStatus);
            console.log('actionFilterPriority:', this.actionFilterPriority);
            
            const filtered = this.actionItems.filter(action => {
                const titleMatch = action.title.toLowerCase().includes(this.actionSearchTerm.toLowerCase());
                const statusBasic = this.actionFilterStatus === 'all' || action.status === this.actionFilterStatus;
                const priorityBasic = this.actionFilterPriority === 'all' || action.priority === this.actionFilterPriority;
                const assigneeMatch = this.advFilters.assignee === 'all' || this.getAssigneeName(action) === this.advFilters.assignee;
                const statusAdvMatch = this.advFilters.statuses.length === 0 || this.advFilters.statuses.includes(action.status);
                const priorityAdvMatch = this.advFilters.priorities.length === 0 || this.advFilters.priorities.includes(action.priority);
                const dateFromOk = !this.advFilters.dateFrom || new Date(action.dueDate) >= new Date(this.advFilters.dateFrom);
                const dateToOk = !this.advFilters.dateTo || new Date(action.dueDate) <= new Date(this.advFilters.dateTo);
                const statusMatch = statusBasic && statusAdvMatch;
                const priorityMatch = priorityBasic && priorityAdvMatch;
                return titleMatch && statusMatch && priorityMatch && assigneeMatch && dateFromOk && dateToOk;
            });
            
            console.log('Filtered actions:', filtered);
            return filtered;
        },

        getInProgressActionsCount() {
            return this.actionItems.filter(action => action.status === 'in-progress').length;
        },

        getCompletedActionsCount() {
            return this.actionItems.filter(action => action.status === 'completed').length;
        },

        getOverdueActionsCount() {
            return this.actionItems.filter(action => {
                const dueDate = new Date(action.dueDate);
                const today = new Date();
                return dueDate < today && action.status !== 'completed';
            }).length;
        },

        getActionStatusColor(status) {
            const colors = {
                'pending': 'bg-gray-100 text-gray-800 border-gray-200',
                'in-progress': 'bg-blue-100 text-blue-800 border-blue-200',
                'completed': 'bg-green-100 text-green-800 border-green-200',
                'overdue': 'bg-red-100 text-red-800 border-red-200'
            };
            return colors[status] || 'bg-gray-100 text-gray-800 border-gray-200';
        },

        getActionStatusIcon(status) {
            const icons = {
                'pending': 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
                'in-progress': 'M14.828 14.828a4 4 0 01-5.656 0M9 10h1m4 0h1m-6 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
                'completed': 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
                'overdue': 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z'
            };
            return icons[status] || icons['pending'];
        },

        getActionPriorityColor(priority) {
            const colors = {
                'low': 'text-green-600',
                'medium': 'text-yellow-600',
                'high': 'text-red-600'
            };
            return colors[priority] || 'text-gray-600';
        },

        getActionPriorityLabel(priority) {
            const labels = {
                'high': 'Élevée',
                'medium': 'Moyenne',
                'low': 'Faible'
            };
            return labels[priority] || 'Inconnu';
        },

        formatActionDate(date) {
            return new Date(date).toLocaleDateString('fr-FR');
        },

        getDaysUntilDue(dueDate) {
            const today = new Date();
            const due = new Date(dueDate);
            return Math.floor((due - today) / (1000 * 60 * 60 * 24));
        },

        // Action management functions
        editAction(action) {
            console.log('=== editAction called for:', action);
            const modal = document.getElementById('editActionModal');
            const form = modal.querySelector('form');
            
            // Fill form with action data
            form.querySelector('[name="title"]').value = action.title;
            form.querySelector('[name=\"assignee\"]').value = this.getAssigneeName(action);
            form.querySelector('[name=\"dueDate\"]').value = (action.dueDate || '').slice(0,10);
            form.querySelector('[name="status"]').value = action.status;
            form.querySelector('[name="priority"]').value = action.priority;
            form.querySelector('[name="progress"]').value = action.progress;
            form.querySelector('[name="description"]').value = action.description;
            form.setAttribute('data-action-id', action.id);
            
            modal.style.display = 'flex';
        },

        async deleteAction(actionId) {
            if (confirm('Êtes-vous sûr de vouloir supprimer cette action ?')) {
                try {
                    console.log('Deleting action ID:', actionId);
                    
                    // Send to server
                    const response = await fetch(`/meetings/actions/${actionId}/delete-ajax`, {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                        }
                    });
                    
                    const result = await response.json();
                    console.log('Delete response:', result);
                    
                    if (result.success) {
                        // Remove from frontend list
                        this.actionItems = this.actionItems.filter(action => action.id !== actionId);
                        alert('Action supprimée avec succès de la base de données !');
                    } else {
                        console.error('Server error:', result.message);
                        alert('Erreur: ' + result.message);
                    }
                    
                } catch (error) {
                    console.error('Network error:', error);
                    alert('Erreur réseau: ' + error.message);
                }
            }
        },

        openActionComments(action) {
            const modal = document.getElementById('actionCommentsModal');
            const commentsList = document.getElementById('commentsList');
            modal.setAttribute('data-action-id', action.id);
            // increment fetch token to avoid race conditions
            const nextToken = (parseInt(modal.getAttribute('data-fetch-token') || '0', 10) + 1);
            modal.setAttribute('data-fetch-token', String(nextToken));
            commentsList.innerHTML = '<div class="text-center text-gray-500 py-6">Chargement des commentaires...</div>';
            modal.style.display = 'flex';
            // Charger le panneau de détail (inclut la liste des commentaires réels)
            fetch(`/action-items/${action.id}/detail-panel`, { headers: { 'X-Requested-With': 'XMLHttpRequest' }})
                .then(r => r.text())
                .then(html => {
                    // ignore if a newer fetch started
                    if (modal.getAttribute('data-fetch-token') !== String(nextToken)) return;
                    // Extraire uniquement la liste des commentaires du HTML retourné
                    const temp = document.createElement('div');
                    temp.innerHTML = html;
                    const realList = temp.querySelector('#commentsList');
                    if (realList) {
                        commentsList.innerHTML = realList.innerHTML;
                    } else {
                        commentsList.innerHTML = '<div class="text-center text-gray-500 py-6">Aucun commentaire</div>';
                    }
                })
                .catch(() => {
                    // ignore if a newer fetch started
                    if (modal.getAttribute('data-fetch-token') !== String(nextToken)) return;
                    commentsList.innerHTML = '<div class="text-center text-red-600 py-6">Erreur de chargement</div>';
                });
        },

        openNewActionModal() {
            console.log('=== openNewActionModal called ===');
            this.showNewActionModal = true;
            console.log('showNewActionModal set to:', this.showNewActionModal);
            
            // Populate meeting select after modal is shown
            this.$nextTick(() => {
                const modal = document.getElementById('newActionModal');
                const meetingSelect = modal.querySelector('[name="meetingId"]');
                
                if (meetingSelect) {
                    meetingSelect.innerHTML = '<option value="">Sélectionner une réunion (optionnel)</option>';
                    this.meetings.forEach(meeting => {
                        const option = document.createElement('option');
                        option.value = meeting.id;
                        option.textContent = meeting.title;
                        meetingSelect.appendChild(option);
                    });
                }
            });
        },

        exportActions() {
            const actions = this.getFilteredActions();
            
            // Create CSV content
            let csvContent = "data:text/csv;charset=utf-8,";
            csvContent += "Titre,Assigné,Échéance,Statut,Priorité,Progression,Description\n";
            
            actions.forEach(action => {
                const row = [
                    action.title,
                    this.getAssigneeName(action),
                    action.dueDate,
                    action.status,
                    action.priority,
                    action.progress + '%',
                    action.description
                ].map(field => `"${field}"`).join(',');
                csvContent += row + '\n';
            });
            
            // Download file
            const encodedUri = encodeURI(csvContent);
            const link = document.createElement("a");
            link.setAttribute("href", encodedUri);
            link.setAttribute("download", "actions_export.csv");
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            
            alert('Actions exportées avec succès !');
        },

        showAdvancedFilters() {
            this.showAdvancedFiltersPanel = true;
        },

        // Test function to verify Alpine.js context
        testAlpineContext() {
            console.log('=== testAlpineContext called ===');
            console.log('this.actionItems:', this.actionItems);
            console.log('this.meetings:', this.meetings);
            console.log('this.submitNewActionForm:', typeof this.submitNewActionForm);
            console.log('this.closeModal:', typeof this.closeModal);
            alert('Contexte Alpine.js fonctionne !');
        },

        // Simple action management
        addNewAction() {
            console.log('=== addNewAction called ===');
            
            // Create a simple test action
            const newAction = {
                id: Date.now(),
                title: 'Action de test ' + Date.now(),
                description: 'Description de test',
                assignee: 'Marie Dubois',
                assigneeAvatar: 'https://images.unsplash.com/photo-1494790108755-2616b612b786?w=150',
                dueDate: '2025-08-20',
                status: 'pending',
                priority: 'medium',
                meetingId: null,
                meetingTitle: 'Action générale',
                createdDate: new Date().toISOString().split('T')[0],
                progress: 0,
                comments: 0,
                attachments: 0
            };
            
            console.log('Adding action:', newAction);
            this.actionItems.push(newAction);
            console.log('ActionItems after push:', this.actionItems);
            
            alert('Action ajoutée ! Nombre total: ' + this.actionItems.length);
        },

        closeModal(modalId) {
            console.log('=== closeModal called for:', modalId);
            if (modalId === 'newActionModal') {
                this.showNewActionModal = false;
                console.log('showNewActionModal set to:', this.showNewActionModal);
            } else {
                const modal = document.getElementById(modalId);
                if (modal) {
                    modal.style.display = 'none';
                    console.log('Modal closed:', modalId);
                } else {
                    console.log('Modal not found:', modalId);
                }
            }
        },

        // Simple form handling
        submitNewActionForm(event) {
            console.log('=== submitNewActionForm called ===');
            console.log('Event:', event);
            event.preventDefault();
            
            const form = event.target;
            console.log('Form:', form);
            const formData = new FormData(form);
            
            console.log('Form data:', {
                title: formData.get('title'),
                assignee: formData.get('assignee'),
                dueDate: formData.get('dueDate'),
                priority: formData.get('priority'),
                description: formData.get('description'),
                meetingId: formData.get('meetingId')
            });
            
            const action = {
                id: Date.now(),
                title: formData.get('title'),
                description: formData.get('description'),
                assignee: formData.get('assignee'),
                assigneeAvatar: `https://images.unsplash.com/photo-${Math.floor(Math.random() * 1000000)}?w=150`,
                dueDate: formData.get('dueDate'),
                status: 'pending',
                priority: formData.get('priority'),
                meetingId: formData.get('meetingId') || null,
                meetingTitle: formData.get('meetingId') ? 'Réunion associée' : 'Action générale',
                createdDate: new Date().toISOString().split('T')[0],
                progress: 0,
                comments: 0,
                attachments: 0
            };
            
            console.log('Adding action:', action);
            this.actionItems.push(action);
            console.log('ActionItems after push:', this.actionItems.length);
            
            // Reset form and close modal
            form.reset();
            this.closeModal('newActionModal');
            
            alert('Action créée avec succès !');
        },

        async submitEditActionForm(event) { if (event) event.preventDefault();
            console.log('=== submitEditActionForm called ===');
            
            const modal = document.getElementById('editActionModal');
            const form = modal.querySelector('form');
            const formData = new FormData(form);
            const actionId = parseInt(form.getAttribute('data-action-id'));
            
            console.log('Editing action ID:', actionId);
            console.log('Form data values:', {
                title: formData.get('title'),
                description: formData.get('description'),
                assignee: formData.get('assignee'),
                dueDate: formData.get('dueDate'),
                status: formData.get('status'),
                priority: formData.get('priority'),
                progress: formData.get('progress')
            });
            
            try {
                // Normalize due date to YYYY-MM-DD
                const rawEditDue = formData.get('dueDate');
                let editDue = '';
                if (rawEditDue) {
                    if (rawEditDue.includes('/')) {
                        const [d,m,y] = rawEditDue.split('/');
                        editDue = `${y}-${m.padStart(2,'0')}-${d.padStart(2,'0')}`;
                    } else {
                        editDue = new Date(rawEditDue).toISOString().slice(0,10);
                    }
                }
                const updateData = {
                    title: formData.get('title'),
                    description: formData.get('description'),
                    assignee: formData.get('assignee'),
                    assignee_id: (function(){
                        const sel = form.querySelector('select[name="assignee"]');
                        const opt = sel ? sel.selectedOptions[0] : null;
                        const id = opt ? (opt.getAttribute('data-user-id') || opt.dataset.userId) : null;
                        return id ? parseInt(id, 10) : null;
                    })(),
                    due_date: editDue,
                    status: formData.get('status'),
                    priority: formData.get('priority'),
                    progress: parseInt(formData.get('progress'))
                };
                
                const url = `/meetings/actions/${actionId}/update-ajax`;
                const response = await fetch(url, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(updateData)
                });
                const result = await response.json();
                if (result.success) {
                    const actionIndex = this.actionItems.findIndex(action => action.id === actionId);
                    if (actionIndex !== -1) {
                        const fallback = {
                            comments: 0,
                            attachments: 0,
                            meetingTitle: this.actionItems[actionIndex].meetingTitle || 'Action générale'
                        };
                        this.actionItems[actionIndex] = { ...fallback, ...result.action };
                    }
                    this.closeModal('editActionModal');
                } else {
                    alert('Erreur: ' + (result.message || 'Mise à jour échouée'));
                }
            } catch (error) {
                alert('Erreur réseau: ' + error.message);
            }
        },

        async submitActionComment(event) {
            event.preventDefault();
            const input = document.getElementById('newComment');
            if (!input) { alert("Zone de saisie introuvable"); return; }
            const comment = (input?.value || '').trim();
            if (!comment) return;
            const modal = document.getElementById('actionCommentsModal');
            const actionId = parseInt(modal.getAttribute('data-action-id'));
            try {
                const res = await fetch(`/action-items/${actionId}/add-comment`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ content: comment })
                });
                const data = await res.json();
                if (!data.success) throw new Error(data.message || 'Erreur');
                // Insertion optimiste dans la liste visible
                const commentsList = document.getElementById('commentsList');
                const wrapper = document.createElement('div');
                wrapper.className = 'flex space-x-3';
                wrapper.innerHTML = `
                    <div class=\"w-8 h-8 bg-blue-800 rounded-full flex items-center justify-center flex-shrink-0\">
                        <span class=\"text-white font-medium text-xs\">${(data.comment?.user?.name || 'U').charAt(0).toUpperCase()}</span>
                    </div>
                    <div class=\"flex-1\">
                        <div class=\"flex items-center justify-between mb-1\">
                            <div class=\"flex items-center space-x-2\">
                                <span class=\"font-medium text-gray-900\">${data.comment?.user?.name || 'Vous'}</span>
                                <span class=\"text-sm text-gray-600\">${new Date().toLocaleDateString('fr-FR')} ${new Date().toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' })}</span>
                            </div>
                        </div>
                        <div class=\"comment-content\">
                            <p class=\"text-gray-600\"></p>
                        </div>
                    </div>`;
                wrapper.querySelector('p').textContent = data.comment?.content || comment;
                commentsList.appendChild(wrapper);
                input.value = '';
                // Synchroniser le compteur sur la carte si présent
                const idx = this.actionItems.findIndex(a => a.id === actionId);
                if (idx !== -1) {
                    this.actionItems[idx].comments = data.comments_count ?? ((this.actionItems[idx].comments || 0) + 1);
                }
                // Fermer le modal après envoi
                this.closeModal('actionCommentsModal');
            } catch (e) {
                alert("Erreur lors de l'envoi du commentaire");
            }
        },

        // Test form submission
        testFormSubmission() {
            console.log('=== testFormSubmission called ===');
            alert('Test de soumission de formulaire !');
        },

        async testUpdateAction() {
            console.log('=== testUpdateAction called ===');
            
            // Test avec la première action de la liste
            if (this.actionItems.length === 0) {
                alert('Aucune action disponible pour tester !');
                return;
            }
            
            const firstAction = this.actionItems[0];
            console.log('Testing update with action:', firstAction);
            
            try {
                const updateData = {
                    title: firstAction.title + ' [UPDATED]',
                    description: firstAction.description + ' [UPDATED]',
                    assignee: firstAction.assignee,
                    due_date: firstAction.dueDate,
                    status: firstAction.status,
                    priority: firstAction.priority,
                    progress: Math.min(100, firstAction.progress + 10)
                };
                
                console.log('Sending test update:', updateData);
                
                const url = `/meetings/actions/${firstAction.id}/update-ajax`;
                console.log('URL:', url);
                
                const response = await fetch(url, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    body: JSON.stringify(updateData)
                });
                
                console.log('Response status:', response.status);
                console.log('Response ok:', response.ok);
                
                const result = await response.json();
                console.log('Test update response:', result);
                
                if (result.success) {
                    // Update the action in the list
                    const actionIndex = this.actionItems.findIndex(action => action.id === firstAction.id);
                    if (actionIndex !== -1) {
                        this.actionItems[actionIndex] = result.action;
                    }
                    alert('Test de mise à jour réussi !');
                } else {
                    alert('Erreur test: ' + result.message);
                }
                
            } catch (error) {
                console.error('Test update error:', error);
                alert('Erreur test: ' + error.message);
            }
        },



        async createActionFromForm() {
            console.log('=== createActionFromForm called ===');
            
            const modal = document.getElementById('newActionModal');
            const form = modal.querySelector('form');
            
            console.log('Form found:', !!form);
            
            const formData = new FormData(form);
            
            console.log('Form data:', {
                title: formData.get('title'),
                assignee: formData.get('assignee'),
                dueDate: formData.get('dueDate'),
                priority: formData.get('priority'),
                description: formData.get('description'),
                meetingId: formData.get('meetingId')
            });
            
            // Validate required fields
            const title = formData.get('title');
            const assignee = formData.get('assignee');
            const rawDue = formData.get('dueDate');
            const dueDate = rawDue ? new Date(rawDue).toISOString().slice(0,10) : '';
            const priority = formData.get('priority');
            
            if (!title || !assignee || !dueDate || !priority) {
                alert('Veuillez remplir tous les champs obligatoires !');
                return;
            }
            
            try {
                // Prepare data for server
                const actionData = {
                    title: title,
                    description: formData.get('description') || '',
                    assignee_id: (Array.from(document.querySelectorAll('#newActionModal select[name=assignee] option')).find(o => o.selected)?.dataset?.userId) || null,
                    due_date: dueDate,
                    priority: priority,
                    meeting_id: formData.get('meetingId') || null
                };
                
                console.log('Sending to server:', actionData);
                
                // Send to server
                const response = await fetch('/meetings/actions/store-ajax', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    body: JSON.stringify(actionData)
                });
                
                const result = await response.json();
                console.log('Server response:', result);
                
                if (result.success) {
                    // Add to frontend list
                    this.actionItems.push(result.action);
                    
                    // Reset form and close modal
                    form.reset();
                    this.showNewActionModal = false;
                    
                } else {
                    console.error('Server error:', result.message);
                    alert('Erreur: ' + result.message);
                }
                
            } catch (error) {
                console.error('Network error:', error);
                alert('Erreur réseau: ' + error.message);
            }
        },

        translateDocumentType(type) {
            const map = { agenda: "Ordre du jour", minutes: "Procès-verbal", report: "Rapport", presentation: "Présentation", other: "Autre" };
            return map[type] || 'Autre';
        },

        pushCreateParticipant() {
          if (!this.participantDraft.role) { alert('Rôle requis'); return; }
          // Préremplir nom/email depuis user
          if (this.participantDraft.user_id && (!this.participantDraft.name || !this.participantDraft.email)) {
            const opt = Array.from(document.querySelectorAll('select[x-model="participantDraft.user_id"] option')).find(o => o.value == this.participantDraft.user_id);
            if (opt) {
              const m = opt.textContent.match(/^(.*?) \((.*?)\)$/);
              if (m) { if (!this.participantDraft.name) this.participantDraft.name = m[1]; if (!this.participantDraft.email) this.participantDraft.email = m[2]; }
            }
          }
          this.createForm.participants.push({ ...this.participantDraft });
          this.participantDraft = { user_id: '', name: '', email: '', role: '' };
        },

        async pushCreateDocument() {
          if (!this.documentDraft.file || !this.documentDraft.name) { alert('Nom et fichier requis'); return; }
          // Empiler en mémoire pour affichage; upload se fera à la création
          this.createForm.documents.push({ name: this.documentDraft.name, document_type: this.documentDraft.document_type, file: this.documentDraft.file });
          this.documentDraft = { name: '', document_type: 'agenda', file: null };
        },

        async submitCreateMeeting() {
          try {
            // 1) Créer la réunion
            const res = await fetch('/meetings', {
              method: 'POST',
              headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') },
              body: JSON.stringify({
                title: this.createForm.title,
                committee_id: this.createForm.committee_id,
                date: this.createForm.date,
                time: this.createForm.time,
                duration: this.createForm.duration,
                location: this.createForm.location,
                agenda: this.createForm.agenda,
                status: 'draft',
                preparation_status: 'pending',
                participants_count: this.createForm.participants.length
              })
            });
            if (!res.ok) { alert('Erreur création réunion'); return; }
            // Laravel renvoie redirect; on recharge la liste depuis serveur si besoin
            // 2) Uploader documents et ajouter participants si selectedMeeting pointe vers la nouvelle réunion (option: recharger page)
            this.showCreateMeetingModal = false;
            window.location.reload();
          } catch (e) {
            alert('Erreur: ' + e.message);
          }
        },

        moveAgendaItem(direction) {
            if (!this.selectedAgendaItemId) { alert('Sélectionnez un point en cliquant dessus.'); return; }
            const idx = this.agendaItems.findIndex(i => i.id === this.selectedAgendaItemId);
            if (idx === -1) return;
            if (direction === 'up' && idx > 0) {
                [this.agendaItems[idx-1], this.agendaItems[idx]] = [this.agendaItems[idx], this.agendaItems[idx-1]];
            } else if (direction === 'down' && idx < this.agendaItems.length - 1) {
                [this.agendaItems[idx+1], this.agendaItems[idx]] = [this.agendaItems[idx], this.agendaItems[idx+1]];
            }
            // Re-numérotation
            this.agendaItems = this.agendaItems.map((it, i) => ({ ...it, order: i + 1 }));
        },
        reindexAgendaOrders() {
            // Lire le DOM et réordonner this.agendaItems
            const nodes = Array.from(document.querySelectorAll('[data-agenda-item]'));
            const idOrder = nodes.map(n => n.getAttribute('data-id'));
            this.agendaItems.sort((a, b) => idOrder.indexOf(String(a.id)) - idOrder.indexOf(String(b.id)));
            this.agendaItems = this.agendaItems.map((it, idx) => ({ ...it, order: idx + 1 }));
        },
        async saveAgenda() {
            if (!this.selectedMeeting || this.agendaItems.length === 0) {
                alert('Sélectionnez une réunion et ajoutez des points.');
                return;
            }
            try {
                const response = await fetch(`/meetings/${this.selectedMeeting.id}/agenda-items`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ items: this.agendaItems })
                });
                if (!response.ok) throw new Error(await response.text());
                const data = await response.json();
                this.agendaItems = data.items;
                alert('Agenda sauvegardé avec succès');
            } catch (e) {
                console.error(e);
                alert('Erreur lors de la sauvegarde de l\'agenda');
            }
        },
        exportAgenda() {
            if (!this.selectedMeeting) return;
            window.location.href = `/meetings/${this.selectedMeeting.id}/agenda/export`;
        },
        async shareAgenda() {
            if (!this.selectedMeeting) return;
            try {
                const res = await fetch(`/meetings/${this.selectedMeeting.id}/agenda/share`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').getAttribute('content')
                    }
                });
                const data = await res.json();
                alert(data.message || (data.success ? 'Agenda partagé' : 'Erreur partage'));
            } catch (e) {
                alert('Erreur partage agenda');
            }
        },
    }
}

// Helper function to get Alpine component safely
function getAlpineComponent() {
    // Try to find the specific Alpine component with calendarData
    const element = document.querySelector('[x-data*="calendarData"]');
    if (element && element.__x && element.__x.$data) {
        return element.__x.$data;
    }
    
    // Fallback: try any x-data element
    const fallbackElement = document.querySelector('[x-data]');
    if (fallbackElement && fallbackElement.__x && fallbackElement.__x.$data) {
        return fallbackElement.__x.$data;
    }
    
    console.warn('Alpine component not found');
    return null;
}

// Alternative function using Alpine.js global
function getAlpineComponentGlobal() {
    if (window.Alpine) {
        // Try to get the component from Alpine's global store
        const components = window.Alpine.$data;
        if (components) {
            // Find the component that has calendarData
            for (const [key, component] of Object.entries(components)) {
                if (component && typeof component === 'object' && component.meetings) {
                    return component;
                }
            }
        }
    }
    return null;
}

// Debug function to see what's available
function debugAlpineComponents() {
    console.log('=== Alpine Debug Info ===');
    
    // Check if Alpine is loaded
    console.log('window.Alpine exists:', !!window.Alpine);
    
    // Check all x-data elements
    const xDataElements = document.querySelectorAll('[x-data]');
    console.log('x-data elements found:', xDataElements.length);
    
    xDataElements.forEach((el, index) => {
        console.log(`Element ${index}:`, {
            tagName: el.tagName,
            className: el.className,
            xData: el.getAttribute('x-data'),
            hasAlpine: !!(el.__x && el.__x.$data)
        });
    });
    
    // Check Alpine global data
    if (window.Alpine) {
        console.log('Alpine global data:', window.Alpine.$data);
    }
    
    console.log('=== End Debug Info ===');
}

// Enhanced function that waits for Alpine to be ready
function getAlpineComponentWithRetry(maxRetries = 10, delay = 200) {
    return new Promise((resolve, reject) => {
        // First, wait for Alpine to be ready
        if (window.Alpine && window.Alpine.ready) {
            window.Alpine.ready(() => {
                console.log('Alpine is ready, now trying to find component...');
                // Add a small delay after Alpine is ready
                setTimeout(() => tryFindComponent(), 100);
            });
        } else {
            // Fallback: wait a bit longer for Alpine to initialize
            setTimeout(() => tryFindComponent(), 500);
        }
        
        let attempts = 0;
        
        function tryFindComponent() {
            // Debug on first attempt
            if (attempts === 0) {
                debugAlpineComponents();
            }
            
            // Try the direct method first
            let component = getAlpineComponent();
            
            // If not found, try the global method
            if (!component) {
                component = getAlpineComponentGlobal();
            }
            
            if (component) {
                console.log('Alpine component found successfully');
                resolve(component);
                return;
            }
            
            attempts++;
            console.log(`Attempt ${attempts}/${maxRetries} to find Alpine component...`);
            
            if (attempts >= maxRetries) {
                console.error('Alpine component not found after multiple attempts');
                reject(new Error('Alpine component not found after multiple attempts'));
                return;
            }
            
            setTimeout(tryFindComponent, delay);
        }
    });
}

// Action Tracker Modal Functions
async function openNewActionModal() {
    const modal = document.getElementById('newActionModal');
    const meetingSelect = modal.querySelector('[name="meetingId"]');
    
    try {
        // Get Alpine component with retry
        const alpineComponent = await getAlpineComponentWithRetry();
        
        // Populate meeting select
        meetingSelect.innerHTML = '<option value="">Sélectionner une réunion (optionnel)</option>';
        alpineComponent.meetings.forEach(meeting => {
            const option = document.createElement('option');
            option.value = meeting.id;
            option.textContent = meeting.title;
            meetingSelect.appendChild(option);
        });
        
        modal.style.display = 'flex';
    } catch (error) {
        console.error('Failed to open new action modal:', error);
        alert('Erreur lors de l\'ouverture de la modale. Veuillez réessayer.');
    }
}

function closeNewActionModal() {
    const modal = document.getElementById('newActionModal');
    modal.style.display = 'none';
    modal.querySelector('form').reset();
}

function closeEditActionModal() {
    const modal = document.getElementById('editActionModal');
    modal.style.display = 'none';
}

function closeActionCommentsModal() {
    const modal = document.getElementById('actionCommentsModal');
    modal.style.display = 'none';
}

async function submitNewActionForm(event) {
    event.preventDefault();
    const form = event.target;
    const formData = new FormData(form);
    
    try {
        // Get Alpine component with retry
        const alpineComponent = await getAlpineComponentWithRetry();
        
        const action = {
            id: Date.now(),
            title: formData.get('title'),
            description: formData.get('description'),
            assignee: formData.get('assignee'),
            assigneeAvatar: `https://images.unsplash.com/photo-${Math.floor(Math.random() * 1000000)}?w=150`,
            dueDate: formData.get('dueDate'),
            status: 'pending',
            priority: formData.get('priority'),
            meetingId: formData.get('meetingId') || null,
            meetingTitle: formData.get('meetingId') ? 'Réunion associée' : 'Action générale',
            createdDate: new Date().toISOString().split('T')[0],
            progress: 0,
            comments: 0,
            attachments: 0
        };
        
        alpineComponent.actionItems.push(action);
        
        closeNewActionModal();
        alert('Action créée avec succès !');
    } catch (error) {
        console.error('Failed to submit new action form:', error);
        alert('Erreur lors de la création de l\'action. Veuillez réessayer.');
    }
}

async function submitEditActionForm(event) {
    event.preventDefault();
    const form = event.target;
    const formData = new FormData(form);
    const actionId = parseInt(form.getAttribute('data-action-id'));
    
    try {
        // Get Alpine component with retry
        const alpineComponent = await getAlpineComponentWithRetry();
        
        const actionIndex = alpineComponent.actionItems.findIndex(action => action.id === actionId);
        
        if (actionIndex !== -1) {
            alpineComponent.actionItems[actionIndex] = {
                ...alpineComponent.actionItems[actionIndex],
                title: formData.get('title'),
                description: formData.get('description'),
                assignee: formData.get('assignee'),
                dueDate: formData.get('dueDate'),
                status: formData.get('status'),
                priority: formData.get('priority'),
                progress: parseInt(formData.get('progress'))
            };
        }
        
        closeEditActionModal();
        alert('Action mise à jour avec succès !');
    } catch (error) {
        console.error('Failed to submit edit action form:', error);
        alert('Erreur lors de la mise à jour de l\'action. Veuillez réessayer.');
    }
}

async function submitActionComment(event) {
    event.preventDefault();
    const input = document.getElementById('newComment');
    const comment = input.value.trim();
    
    if (comment) {
        const commentsList = document.getElementById('commentsList');
        const newComment = document.createElement('div');
        newComment.className = 'bg-blue-50 p-3 rounded-lg';
        newComment.innerHTML = `
            <div class="flex items-start space-x-3">
                <div class="w-8 h-8 bg-blue-500 text-white rounded-full flex items-center justify-center text-sm">
                    U
                </div>
                <div class="flex-1">
                    <div class="flex items-center space-x-2 mb-1">
                        <span class="font-medium text-sm">Utilisateur</span>
                        <span class="text-xs text-gray-500">${new Date().toLocaleDateString('fr-FR')}</span>
                    </div>
                    <p class="text-sm text-gray-700">${comment}</p>
                </div>
            </div>
        `;
        
        commentsList.appendChild(newComment);
        input.value = '';
        
        // Update comment count in the action
        const modal = document.getElementById('actionCommentsModal');
        const actionId = parseInt(modal.getAttribute('data-action-id'));
        
        try {
            // Get Alpine component with retry
            const alpineComponent = await getAlpineComponentWithRetry();
            const action = alpineComponent.actionItems.find(a => a.id === actionId);
            if (action) {
                action.comments++;
            }
        } catch (error) {
            console.error('Failed to update comment count:', error);
        }
    }
}

async function exportActions() {
    try {
        // Get Alpine component with retry
        const alpineComponent = await getAlpineComponentWithRetry();
        
        const actions = alpineComponent.getFilteredActions();
        
        // Create CSV content
        let csvContent = "data:text/csv;charset=utf-8,";
        csvContent += "Titre,Assigné,Échéance,Statut,Priorité,Progression,Description\n";
        
        actions.forEach(action => {
            const row = [
                action.title,
                action.assignee,
                action.dueDate,
                action.status,
                action.priority,
                action.progress + '%',
                action.description
            ].map(field => `"${field}"`).join(',');
            csvContent += row + '\n';
        });
        
        // Download file
        const encodedUri = encodeURI(csvContent);
        const link = document.createElement("a");
        link.setAttribute("href", encodedUri);
        link.setAttribute("download", "actions_export.csv");
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        
        alert('Actions exportées avec succès !');
    } catch (error) {
        console.error('Failed to export actions:', error);
        alert('Erreur lors de l\'export des actions. Veuillez réessayer.');
    }
}

function showAdvancedFilters() {
    alert('Fonctionnalité de filtres avancés à implémenter');
}
</script>

<style>
[x-cloak] { display: none !important; }
</style>

<script src="{{ asset('js/action-items.js') }}"></script>

@endsection 