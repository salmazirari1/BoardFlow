// Variables globales
window.selectedCommittee = 'audit';
window.activeTab = 'overview';
window.activeStage = 0;
window.documentsViewMode = 'grid';
window.documentsSortBy = 'modified';
window.membersViewMode = 'grid';

// Variables globales pour le calendrier
window.currentCalendarMonth = new Date().getMonth();
window.currentCalendarYear = new Date().getFullYear();

// Données de calendrier par comité
window.calendarData = {};

// Données de membres par comité (modifiables)
window.membersData = {
    audit: [
        {
            id: 1,
            name: 'Marie Dubois',
            role: 'Présidente du Comité',
            email: 'marie.dubois@anep.fr',
            avatar: 'https://images.unsplash.com/photo-1494790108755-2616b612b786?w=150',
            status: 'active',
            permissions: 'full',
            lastActive: '2025-07-20T20:30:00Z',
            expertise: ['Audit Financier', 'Conformité', 'Risques']
        },
        {
            id: 2,
            name: 'Jean Martin',
            role: 'Auditeur Senior',
            email: 'jean.martin@anep.fr',
            avatar: 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=150',
            status: 'active',
            permissions: 'member',
            lastActive: '2025-07-20T19:15:00Z',
            expertise: ['Audit Interne', 'Contrôle Qualité']
        },
        {
            id: 3,
            name: 'Sophie Laurent',
            role: 'Conseillère Externe',
            email: 'sophie.laurent@consultant.fr',
            avatar: 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=150',
            status: 'active',
            permissions: 'observer',
            lastActive: '2025-07-20T18:45:00Z',
            expertise: ['Réglementation', 'Compliance']
        },
        {
            id: 4,
            name: 'Pierre Moreau',
            role: 'Analyste Risques',
            email: 'pierre.moreau@anep.fr',
            avatar: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=150',
            status: 'inactive',
            permissions: 'member',
            lastActive: '2025-07-19T16:20:00Z',
            expertise: ['Gestion Risques', 'Analyse Financière']
        }
    ],
    governance: [
        {
            id: 5,
            name: 'Catherine Rousseau',
            role: 'Directrice Gouvernance',
            email: 'catherine.rousseau@anep.fr',
            avatar: 'https://images.unsplash.com/photo-1580489944761-15a19d654956?w=150',
            status: 'active',
            permissions: 'full',
            lastActive: '2025-07-20T20:45:00Z',
            expertise: ['Gouvernance', 'Politiques', 'Stratégie']
        },
        {
            id: 6,
            name: 'Michel Durand',
            role: 'Responsable Conformité',
            email: 'michel.durand@anep.fr',
            avatar: 'https://images.unsplash.com/photo-1560250097-0b93528c311a?w=150',
            status: 'active',
            permissions: 'member',
            lastActive: '2025-07-20T19:30:00Z',
            expertise: ['Conformité', 'Procédures']
        }
    ],
    strategic: [
        {
            id: 7,
            name: 'Isabelle Petit',
            role: 'Directrice Stratégie',
            email: 'isabelle.petit@anep.fr',
            avatar: 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=150',
            status: 'active',
            permissions: 'full',
            lastActive: '2025-07-20T21:00:00Z',
            expertise: ['Stratégie', 'Innovation', 'Transformation']
        }
    ],
    board: [
        {
            id: 8,
            name: 'François Leroy',
            role: 'Président du Conseil',
            email: 'francois.leroy@anep.fr',
            avatar: 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?w=150',
            status: 'active',
            permissions: 'full',
            lastActive: '2025-07-20T21:15:00Z',
            expertise: ['Direction', 'Gouvernance', 'Stratégie']
        }
    ]
};

// Configuration des données de workflow pour chaque comité (modifiable)
window.workflowData = {
    audit: {
        title: 'Processus d\'Audit',
        stages: [
            {
                name: 'Planification',
                description: 'Définition du périmètre et des objectifs',
                status: 'completed',
                items: 8,
                icon: 'Target'
            },
            {
                name: 'Collecte',
                description: 'Rassemblement des preuves et documents',
                status: 'active',
                items: 12,
                icon: 'FolderOpen'
            },
            {
                name: 'Analyse',
                description: 'Évaluation des risques et conformité',
                status: 'pending',
                items: 5,
                icon: 'Search'
            },
            {
                name: 'Rapport',
                description: 'Rédaction et validation des conclusions',
                status: 'pending',
                items: 0,
                icon: 'FileText'
            }
        ]
    },
    governance: {
        title: 'Workflow de Gouvernance',
        stages: [
            {
                name: 'Proposition',
                description: 'Soumission de nouvelles politiques',
                status: 'completed',
                items: 15,
                icon: 'Edit'
            },
            {
                name: 'Révision',
                description: 'Examen par les parties prenantes',
                status: 'active',
                items: 8,
                icon: 'Eye'
            },
            {
                name: 'Approbation',
                description: 'Validation par les autorités compétentes',
                status: 'active',
                items: 6,
                icon: 'CheckCircle'
            },
            {
                name: 'Publication',
                description: 'Diffusion et mise en application',
                status: 'pending',
                items: 2,
                icon: 'Send'
            }
        ]
    },
    strategic: {
        title: 'Planification Stratégique',
        stages: [
            {
                name: 'Vision',
                description: 'Définition des orientations long terme',
                status: 'completed',
                items: 4,
                icon: 'Eye'
            },
            {
                name: 'Objectifs',
                description: 'Établissement des cibles mesurables',
                status: 'completed',
                items: 12,
                icon: 'Target'
            },
            {
                name: 'Exécution',
                description: 'Mise en œuvre des initiatives',
                status: 'active',
                items: 18,
                icon: 'Play'
            },
            {
                name: 'Suivi',
                description: 'Monitoring et ajustements',
                status: 'active',
                items: 9,
                icon: 'BarChart3'
            }
        ]
    },
    board: {
        title: 'Processus Décisionnel',
        stages: [
            {
                name: 'Préparation',
                description: 'Collecte d\'informations et analyses',
                status: 'completed',
                items: 22,
                icon: 'FileSearch'
            },
            {
                name: 'Délibération',
                description: 'Discussion et débat en conseil',
                status: 'active',
                items: 8,
                icon: 'MessageSquare'
            },
            {
                name: 'Décision',
                description: 'Vote et résolution officielle',
                status: 'pending',
                items: 3,
                icon: 'Gavel'
            },
            {
                name: 'Suivi',
                description: 'Implémentation et contrôle',
                status: 'pending',
                items: 1,
                icon: 'CheckSquare'
            }
        ]
    }
};

// Configuration des données de documents (modifiable)
window.documentData = [];

// Fonction pour charger les documents depuis localStorage
function loadDocumentsFromStorage() {
    const stored = localStorage.getItem('committeeDocuments');
    if (stored) {
        documentData = JSON.parse(stored);
        console.log('Documents chargés depuis localStorage:', documentData.length);
    } else {
        // Données par défaut si rien n'est stocké - avec catégories pour tester les vraies statistiques
        documentData = [
            {
                id: 1,
                name: 'Rapport Audit Q4 2024.pdf',
                type: 'PDF',
                size: '2.4 MB',
                modified: '2025-01-20T18:30:00Z',
                author: 'Marie Dubois',
                status: 'Approuvé',
                category: 'audit'
            },
            {
                id: 2,
                name: 'Politique Sécurité v3.2.docx',
                type: 'DOCX',
                size: '856 KB',
                modified: '2025-01-20T16:45:00Z',
                author: 'Jean Martin',
                status: 'En révision',
                category: 'governance'
            },
            {
                id: 3,
                name: 'Plan Stratégique 2025-2027.pptx',
                type: 'PPTX',
                size: '4.1 MB',
                modified: '2025-01-20T14:20:00Z',
                author: 'Sophie Laurent',
                status: 'Brouillon',
                category: 'strategic'
            },
            {
                id: 4,
                name: 'Matrice Risques Opérationnels.xlsx',
                type: 'XLSX',
                size: '1.2 MB',
                modified: '2025-01-20T12:15:00Z',
                author: 'Pierre Moreau',
                status: 'Approuvé',
                category: 'audit'
            },
            {
                id: 5,
                name: 'Résolution Conseil Administration.pdf',
                type: 'PDF',
                size: '3.2 MB',
                modified: '2025-01-19T10:30:00Z',
                author: 'Claire Dubois',
                status: 'Approuvé',
                category: 'board'
            },
            {
                id: 6,
                name: 'Procédure Contrôle Interne.docx',
                type: 'DOCX',
                size: '1.8 MB',
                modified: '2025-01-18T15:20:00Z',
                author: 'Marc Bernard',
                status: 'En révision',
                category: 'governance'
            },
            {
                id: 7,
                name: 'Objectifs Stratégiques 2025.xlsx',
                type: 'XLSX',
                size: '2.1 MB',
                modified: '2025-01-17T11:45:00Z',
                author: 'Anne Moreau',
                status: 'Brouillon',
                category: 'strategic'
            }
        ];
        console.log('Données par défaut chargées avec catégories:', documentData.length);
    }
}

// Fonction pour sauvegarder les documents dans localStorage
function saveDocumentsToStorage() {
    localStorage.setItem('committeeDocuments', JSON.stringify(documentData));
    console.log('Documents sauvegardés dans localStorage:', documentData.length);
}

// Fonction pour charger les données de workflow depuis localStorage
function loadWorkflowFromStorage() {
    const savedWorkflow = localStorage.getItem('workflowData');
    if (savedWorkflow) {
        try {
            const parsedWorkflow = JSON.parse(savedWorkflow);
            // Fusionner avec les données par défaut pour s'assurer que tous les comités existent
            workflowData = { ...workflowData, ...parsedWorkflow };
            console.log('Données de workflow chargées depuis localStorage:', workflowData);
        } catch (error) {
            console.error('Erreur lors du chargement des données de workflow:', error);
        }
    }
}

// Fonction pour sauvegarder les données de workflow dans localStorage
function saveWorkflowToStorage() {
    try {
        localStorage.setItem('workflowData', JSON.stringify(workflowData));
        console.log('Données de workflow sauvegardées dans localStorage');
    } catch (error) {
        console.error('Erreur lors de la sauvegarde des données de workflow:', error);
    }
}

// Fonction pour charger les données de membres depuis localStorage
function loadMembersFromStorage() {
    const savedMembers = localStorage.getItem('membersData');
    if (savedMembers) {
        try {
            const parsedMembers = JSON.parse(savedMembers);
            // Fusionner avec les données par défaut pour s'assurer que tous les comités existent
            membersData = { ...membersData, ...parsedMembers };
            console.log('Données de membres chargées depuis localStorage:', membersData);
        } catch (error) {
            console.error('Erreur lors du chargement des données de membres:', error);
        }
    }
}

// Fonction pour sauvegarder les données de membres dans localStorage
function saveMembersToStorage() {
    try {
        localStorage.setItem('membersData', JSON.stringify(membersData));
        console.log('Données de membres sauvegardées dans localStorage');
    } catch (error) {
        console.error('Erreur lors de la sauvegarde des données de membres:', error);
    }
}

// Données de membres par comité (modifiables)
let membersData = {
    audit: [
        {
            id: 1,
            name: 'Marie Dubois',
            role: 'Présidente du Comité',
            email: 'marie.dubois@anep.fr',
            avatar: 'https://images.unsplash.com/photo-1494790108755-2616b612b786?w=150',
            status: 'active',
            permissions: 'full',
            lastActive: '2025-07-20T20:30:00Z',
            expertise: ['Audit Financier', 'Conformité', 'Risques']
        },
        {
            id: 2,
            name: 'Jean Martin',
            role: 'Auditeur Senior',
            email: 'jean.martin@anep.fr',
            avatar: 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=150',
            status: 'active',
            permissions: 'member',
            lastActive: '2025-07-20T19:15:00Z',
            expertise: ['Audit Interne', 'Contrôle Qualité']
        },
        {
            id: 3,
            name: 'Sophie Laurent',
            role: 'Conseillère Externe',
            email: 'sophie.laurent@consultant.fr',
            avatar: 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=150',
            status: 'active',
            permissions: 'observer',
            lastActive: '2025-07-20T18:45:00Z',
            expertise: ['Réglementation', 'Compliance']
        },
        {
            id: 4,
            name: 'Pierre Moreau',
            role: 'Analyste Risques',
            email: 'pierre.moreau@anep.fr',
            avatar: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=150',
            status: 'inactive',
            permissions: 'member',
            lastActive: '2025-07-19T16:20:00Z',
            expertise: ['Gestion Risques', 'Analyse Financière']
        }
    ],
    governance: [
        {
            id: 5,
            name: 'Catherine Rousseau',
            role: 'Directrice Gouvernance',
            email: 'catherine.rousseau@anep.fr',
            avatar: 'https://images.unsplash.com/photo-1580489944761-15a19d654956?w=150',
            status: 'active',
            permissions: 'full',
            lastActive: '2025-07-20T20:45:00Z',
            expertise: ['Gouvernance', 'Politiques', 'Stratégie']
        },
        {
            id: 6,
            name: 'Michel Durand',
            role: 'Responsable Conformité',
            email: 'michel.durand@anep.fr',
            avatar: 'https://images.unsplash.com/photo-1560250097-0b93528c311a?w=150',
            status: 'active',
            permissions: 'member',
            lastActive: '2025-07-20T19:30:00Z',
            expertise: ['Conformité', 'Procédures']
        }
    ],
    strategic: [
        {
            id: 7,
            name: 'Isabelle Petit',
            role: 'Directrice Stratégie',
            email: 'isabelle.petit@anep.fr',
            avatar: 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=150',
            status: 'active',
            permissions: 'full',
            lastActive: '2025-07-20T21:00:00Z',
            expertise: ['Stratégie', 'Innovation', 'Transformation']
        }
    ],
    board: [
        {
            id: 8,
            name: 'François Leroy',
            role: 'Président du Conseil',
            email: 'francois.leroy@anep.fr',
            avatar: 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?w=150',
            status: 'active',
            permissions: 'full',
            lastActive: '2025-07-20T21:15:00Z',
            expertise: ['Direction', 'Gouvernance', 'Stratégie']
        }
    ]
};

// Configuration des données de workflow pour chaque comité (modifiable)
let workflowData = {
    audit: {
        title: 'Processus d\'Audit',
        stages: [
            {
                name: 'Planification',
                description: 'Définition du périmètre et des objectifs',
                status: 'completed',
                items: 8,
                icon: 'Target'
            },
            {
                name: 'Collecte',
                description: 'Rassemblement des preuves et documents',
                status: 'active',
                items: 12,
                icon: 'FolderOpen'
            },
            {
                name: 'Analyse',
                description: 'Évaluation des risques et conformité',
                status: 'pending',
                items: 5,
                icon: 'Search'
            },
            {
                name: 'Rapport',
                description: 'Rédaction et validation des conclusions',
                status: 'pending',
                items: 0,
                icon: 'FileText'
            }
        ]
    },
    governance: {
        title: 'Workflow de Gouvernance',
        stages: [
            {
                name: 'Proposition',
                description: 'Soumission de nouvelles politiques',
                status: 'completed',
                items: 15,
                icon: 'Edit'
            },
            {
                name: 'Révision',
                description: 'Examen par les parties prenantes',
                status: 'active',
                items: 8,
                icon: 'Eye'
            },
            {
                name: 'Approbation',
                description: 'Validation par les autorités compétentes',
                status: 'active',
                items: 6,
                icon: 'CheckCircle'
            },
            {
                name: 'Publication',
                description: 'Diffusion et mise en application',
                status: 'pending',
                items: 2,
                icon: 'Send'
            }
        ]
    },
    strategic: {
        title: 'Planification Stratégique',
        stages: [
            {
                name: 'Vision',
                description: 'Définition des orientations long terme',
                status: 'completed',
                items: 4,
                icon: 'Eye'
            },
            {
                name: 'Objectifs',
                description: 'Établissement des cibles mesurables',
                status: 'completed',
                items: 12,
                icon: 'Target'
            },
            {
                name: 'Exécution',
                description: 'Mise en œuvre des initiatives',
                status: 'active',
                items: 18,
                icon: 'Play'
            },
            {
                name: 'Suivi',
                description: 'Monitoring et ajustements',
                status: 'active',
                items: 9,
                icon: 'BarChart3'
            }
        ]
    },
    board: {
        title: 'Processus Décisionnel',
        stages: [
            {
                name: 'Préparation',
                description: 'Collecte d\'informations et analyses',
                status: 'completed',
                items: 22,
                icon: 'FileSearch'
            },
            {
                name: 'Délibération',
                description: 'Discussion et débat en conseil',
                status: 'active',
                items: 8,
                icon: 'MessageSquare'
            },
            {
                name: 'Décision',
                description: 'Vote et résolution officielle',
                status: 'pending',
                items: 3,
                icon: 'Gavel'
            },
            {
                name: 'Suivi',
                description: 'Implémentation et contrôle',
                status: 'pending',
                items: 1,
                icon: 'CheckSquare'
            }
        ]
    }
};



// Configuration des données pour chaque comité
const committeeData = {
    audit: {
        title: 'Comité d\'Audit',
        subtitle: 'Contrôle et supervision financière',
        color: 'bg-blue-600',
        icon: 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
        actions: ['Nouveau Rapport', 'Analyse Risques', 'Conformité'],
        metrics: [
            {
                label: 'Rapports en cours',
                value: '8',
                change: '+2',
                trend: 'up',
                icon: 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
                color: 'text-blue-600',
                bg: 'bg-blue-100'
            },
            {
                label: 'Risques identifiés',
                value: '23',
                change: '-5',
                trend: 'down',
                icon: 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z',
                color: 'text-red-600',
                bg: 'bg-red-100'
            },
            {
                label: 'Conformité',
                value: '94%',
                change: '+3%',
                trend: 'up',
                icon: 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
                color: 'text-green-600',
                bg: 'bg-green-100'
            },
            {
                label: 'Actions correctives',
                value: '12',
                change: '0',
                trend: 'stable',
                icon: 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
                color: 'text-amber-600',
                bg: 'bg-amber-100'
            }
        ]
    },
    governance: {
        title: 'Comité de Gouvernance',
        subtitle: 'Politiques et procédures',
        color: 'bg-green-600',
        icon: 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z',
        actions: ['Nouvelle Politique', 'Workflow', 'Approbation'],
        metrics: [
            {
                label: 'Politiques actives',
                value: '156',
                change: '+8',
                trend: 'up',
                icon: 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
                color: 'text-green-600',
                bg: 'bg-green-100'
            },
            {
                label: 'En révision',
                value: '24',
                change: '-3',
                trend: 'down',
                icon: 'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z',
                color: 'text-blue-600',
                bg: 'bg-blue-100'
            },
            {
                label: 'Approbations',
                value: '18',
                change: '+6',
                trend: 'up',
                icon: 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
                color: 'text-purple-600',
                bg: 'bg-purple-100'
            },
            {
                label: 'Workflows actifs',
                value: '7',
                change: '+1',
                trend: 'up',
                icon: 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z',
                color: 'text-amber-600',
                bg: 'bg-amber-100'
            }
        ]
    },
    strategic: {
        title: 'Orientations Stratégiques',
        subtitle: 'Vision et stratégie long terme',
        color: 'bg-purple-600',
        icon: 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
        actions: ['Nouveau Plan', 'Analyse Marché', 'Objectifs'],
        metrics: [
            {
                label: 'Plans stratégiques',
                value: '12',
                change: '+2',
                trend: 'up',
                icon: 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
                color: 'text-purple-600',
                bg: 'bg-purple-100'
            },
            {
                label: 'Objectifs KPI',
                value: '45',
                change: '+5',
                trend: 'up',
                icon: 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6',
                color: 'text-green-600',
                bg: 'bg-green-100'
            },
            {
                label: 'Analyses marché',
                value: '8',
                change: '-1',
                trend: 'down',
                icon: 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
                color: 'text-blue-600',
                bg: 'bg-blue-100'
            },
            {
                label: 'Initiatives',
                value: '23',
                change: '+3',
                trend: 'up',
                icon: 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
                color: 'text-amber-600',
                bg: 'bg-amber-100'
            }
        ]
    },
    board: {
        title: 'Conseil d\'Administration',
        subtitle: 'Direction exécutive',
        color: 'bg-amber-600',
        icon: 'M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4',
        actions: ['Nouvelle Décision', 'Rapport Exécutif', 'Approbation'],
        metrics: [
            {
                label: 'Décisions prises',
                value: '34',
                change: '+7',
                trend: 'up',
                icon: 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
                color: 'text-green-600',
                bg: 'bg-green-100'
            },
            {
                label: 'En attente',
                value: '12',
                change: '-2',
                trend: 'down',
                icon: 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
                color: 'text-amber-600',
                bg: 'bg-amber-100'
            },
            {
                label: 'Rapports exécutifs',
                value: '18',
                change: '+4',
                trend: 'up',
                icon: 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
                color: 'text-blue-600',
                bg: 'bg-blue-100'
            },
            {
                label: 'Sessions',
                value: '6',
                change: '+1',
                trend: 'up',
                icon: 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
                color: 'text-purple-600',
                bg: 'bg-purple-100'
            }
        ]
    }
};

// Variable globale pour le comité sélectionné (avec valeur par défaut)
let selectedCommittee = 'audit';
let activeTab = 'overview';
let activeStage = 0;

// Variables pour l'affichage des documents
window.documentsViewMode = 'grid'; // Mode d'affichage par défaut
window.documentsSortBy = 'recent'; // Tri par défaut

// Charger les documents au démarrage
loadDocumentsFromStorage();

// Fonction pour les actions rapides
function quickAction(action) {
    console.log(`Action rapide: ${action} pour le comité ${selectedCommittee}`);
    alert(`Action: ${action}`);
}

// Fonctions utilitaires
function getTrendIcon(trend) {
    switch (trend) {
        case 'up': return 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6';
        case 'down': return 'M13 17h8m0 0v-8m0 8l-8-8-4 4-6-6';
        default: return 'M5 12h14';
    }
}

function getTrendColor(trend) {
    switch (trend) {
        case 'up': return 'text-green-600';
        case 'down': return 'text-red-600';
        default: return 'text-gray-600';
    }
}

// Fonctions pour la gestion du sélecteur de comité
function toggleCommitteeDropdown() {
    const dropdown = document.getElementById('committee-dropdown');
    const arrow = document.getElementById('selector-arrow');
    const notificationPanel = document.getElementById('notification-panel');
    const userMenu = document.getElementById('user-menu');
    
    // Close other dropdowns
    if (notificationPanel) notificationPanel.classList.add('hidden');
    if (userMenu) userMenu.classList.add('hidden');
    
    // Toggle committee dropdown
    if (dropdown) {
        dropdown.classList.toggle('hidden');
        
        // Rotate arrow
        if (arrow) {
            if (dropdown.classList.contains('hidden')) {
                arrow.style.transform = 'rotate(0deg)';
            } else {
                arrow.style.transform = 'rotate(180deg)';
            }
        }
    }
}

function selectCommittee(committee) {
    console.log('Selecting committee:', committee);
    
    // Update global state
    selectedCommittee = committee;
    activeStage = 0; // Reset active stage when committee changes
    
    // Update committee header
    updateCommitteeHeader();
    
    // Update dropdown selection
    updateDropdownSelection(committee);
    
    // Close dropdown
    const dropdown = document.getElementById('committee-dropdown');
    const arrow = document.getElementById('selector-arrow');
    if (dropdown) {
        dropdown.classList.add('hidden');
        if (arrow) arrow.style.transform = 'rotate(0deg)';
    }
    
    // Reload current tab content
    loadTabContent();
}

function updateCommitteeHeader() {
    const committee = committeeData[selectedCommittee];
    if (!committee) return;
    
    // Update main header
    const title = document.getElementById('committee-title');
    const subtitle = document.getElementById('committee-subtitle');
    const icon = document.getElementById('committee-icon');
    
    if (title) title.textContent = committee.title;
    if (subtitle) subtitle.textContent = committee.subtitle;
    
    if (icon) {
        // Update icon background color
        icon.className = `w-12 h-12 ${committee.color} rounded-xl flex items-center justify-center`;
        
        // Update icon SVG
        const svg = icon.querySelector('svg');
        if (svg) {
            const path = svg.querySelector('path');
            if (path) path.setAttribute('d', committee.icon);
        }
    }
    
    // Update selector
    updateSelectorDisplay(committee);
    
    // Update quick actions
    updateQuickActions(committee.actions);
}

function updateSelectorDisplay(committee) {
    const selectorTitle = document.getElementById('selector-title');
    const selectorSubtitle = document.getElementById('selector-subtitle');
    const selectorIcon = document.getElementById('selector-icon');
    
    if (selectorTitle) selectorTitle.textContent = committee.title;
    if (selectorSubtitle) selectorSubtitle.textContent = committee.subtitle;
    
    if (selectorIcon) {
        // Update icon color based on committee
        const colorMap = {
            'audit': 'text-blue-600',
            'governance': 'text-green-600',
            'strategic': 'text-purple-600',
            'board': 'text-amber-600'
        };
        
        // Remove all color classes
        selectorIcon.classList.remove('text-blue-600', 'text-green-600', 'text-purple-600', 'text-amber-600');
        
        // Add new color class
        if (colorMap[selectedCommittee]) {
            selectorIcon.classList.add(colorMap[selectedCommittee]);
        }
        
        // Update icon SVG
        const svg = selectorIcon.querySelector('svg');
        if (svg) {
            const path = svg.querySelector('path');
            if (path) path.setAttribute('d', committee.icon);
        }
    }
    
    // Update dropdown icons after selector update
    updateDropdownIcons();
}

function updateDropdownIcons() {
    // Update each committee button in the dropdown
    const committees = ['audit', 'governance', 'strategic', 'board'];
    
    committees.forEach(committeeKey => {
        const button = document.querySelector(`[onclick="selectCommittee('${committeeKey}')"]`);
        if (button) {
            const committee = committeeData[committeeKey];
            if (committee) {
                // Update icon SVG path
                const svg = button.querySelector('svg');
                if (svg) {
                    const path = svg.querySelector('path');
                    if (path) {
                        path.setAttribute('d', committee.icon);
                    }
                }
                
                // Update icon color and background
                const iconDiv = button.querySelector('.w-8.h-8');
                if (iconDiv) {
                    const iconSvg = iconDiv.querySelector('svg');
                    if (iconSvg) {
                        // Remove all color classes
                        iconSvg.classList.remove('text-blue-600', 'text-green-600', 'text-purple-600', 'text-amber-600', 'text-white');
                        
                        // Add appropriate color class
                        const colorMap = {
                            'audit': 'text-blue-600',
                            'governance': 'text-green-600',
                            'strategic': 'text-purple-600',
                            'board': 'text-amber-600'
                        };
                        
                        if (committeeKey === selectedCommittee) {
                            iconSvg.classList.add('text-white');
                        } else if (colorMap[committeeKey]) {
                            iconSvg.classList.add(colorMap[committeeKey]);
                        }
                    }
                }
            }
        }
    });
}

function updateDropdownSelection(selectedCommittee) {
    // Remove active state from all buttons
    const buttons = document.querySelectorAll('#committee-dropdown button');
    buttons.forEach(button => {
        button.classList.remove('bg-blue-600', 'text-white');
        button.classList.add('hover:bg-gray-50', 'text-gray-900');
        
        // Remove checkmark
        const checkmark = button.querySelector('svg:last-child');
        if (checkmark) checkmark.remove();
        
        // Update icon background
        const iconDiv = button.querySelector('.w-8.h-8');
        if (iconDiv) {
            iconDiv.classList.remove('bg-white/20');
            iconDiv.classList.add('bg-gray-100');
        }
        
        // Update text colors
        const title = button.querySelector('p.font-medium');
        const subtitle = button.querySelector('p.text-xs');
        if (title) {
            title.classList.remove('text-white');
            title.classList.add('text-gray-900');
        }
        if (subtitle) {
            subtitle.classList.remove('text-white/80');
            subtitle.classList.add('text-gray-500');
        }
    });
    
    // Add active state to selected button
    const selectedButton = document.querySelector(`[onclick="selectCommittee('${selectedCommittee}')"]`);
    if (selectedButton) {
        selectedButton.classList.remove('hover:bg-gray-50', 'text-gray-900');
        selectedButton.classList.add('bg-blue-600', 'text-white');
        
        // Add checkmark
        const checkmark = document.createElement('svg');
        checkmark.className = 'w-4 h-4 text-white';
        checkmark.setAttribute('fill', 'none');
        checkmark.setAttribute('stroke', 'currentColor');
        checkmark.setAttribute('viewBox', '0 0 24 24');
        checkmark.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>';
        selectedButton.appendChild(checkmark);
        
        // Update icon background
        const iconDiv = selectedButton.querySelector('.w-8.h-8');
        if (iconDiv) {
            iconDiv.classList.remove('bg-gray-100');
            iconDiv.classList.add('bg-white/20');
        }
        
        // Update text colors
        const title = selectedButton.querySelector('p.font-medium');
        const subtitle = selectedButton.querySelector('p.text-xs');
        if (title) {
            title.classList.remove('text-gray-900');
            title.classList.add('text-white');
        }
        if (subtitle) {
            subtitle.classList.remove('text-gray-500');
            subtitle.classList.add('text-white/80');
        }
    }
    
    // Update all icons after state changes
    updateDropdownIcons();
}

function updateQuickActions(actions) {
    const container = document.getElementById('quick-actions');
    if (!container) return;
    
    container.innerHTML = `
        ${actions.map(action => `
            <button onclick="quickAction('${action}')" class="inline-flex items-center px-3 py-1.5 text-sm font-medium rounded-lg border border-border bg-background text-text-primary hover:bg-primary hover:text-primary-foreground transition-smooth">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                ${action}
            </button>
        `).join('')}
        <button onclick="quickAction('Plus d\'actions')" class="inline-flex items-center px-3 py-1.5 text-sm font-medium rounded-lg bg-transparent text-text-secondary hover:text-text-primary transition-smooth">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
            </svg>
            Plus d'actions
        </button>
    `;
}

// Notification Center Functions
function toggleNotificationPanel() {
    const panel = document.getElementById('notification-panel');
    const userMenu = document.getElementById('user-menu');
    
    // Close user menu if open
    if (userMenu) userMenu.classList.add('hidden');
    
    // Toggle notification panel
    if (panel) {
        panel.classList.toggle('hidden');
    }
}

function markAllAsRead() {
    console.log('Mark all notifications as read');
    
    // Mark all as read visually
    const items = document.querySelectorAll('.notification-item');
    items.forEach(item => {
        if (item.getAttribute('data-read') === 'false') {
            item.classList.remove('bg-blue-50', 'hover:bg-blue-100', 'border-blue-200', 'border-l-4', 'border-l-blue-600');
            item.classList.add('bg-white', 'hover:bg-slate-50', 'border-slate-200');
            item.setAttribute('data-read', 'true');
            
            const icon = item.querySelector('.w-10.h-10 svg');
            if (icon) {
                icon.classList.remove('text-blue-700', 'text-blue-800');
                icon.classList.add('text-slate-500');
            }
            
            const iconBg = item.querySelector('.w-10.h-10');
            if (iconBg) {
                iconBg.classList.remove('bg-blue-100');
                iconBg.classList.add('bg-slate-100');
            }
            
            const title = item.querySelector('p.font-medium');
            if (title) {
                title.classList.remove('text-slate-800');
                title.classList.add('text-slate-500');
            }
            
            const unreadDot = item.querySelector('.w-2.h-2.bg-blue-800');
            if (unreadDot) {
                unreadDot.remove();
            }
        }
    });
    
    // Update unread count
    updateUnreadCount();
    
    // Close panel after action
    const panel = document.getElementById('notification-panel');
    if (panel) panel.classList.add('hidden');
}

function markNotificationAsRead(notificationId) {
    console.log('Mark notification as read:', notificationId);
    
    // Mark as read visually
    const item = document.querySelector(`[data-id="${notificationId}"]`);
    if (item && item.getAttribute('data-read') === 'false') {
        item.classList.remove('bg-blue-50', 'hover:bg-blue-100', 'border-blue-200', 'border-l-4', 'border-l-blue-600');
        item.classList.add('bg-white', 'hover:bg-slate-50', 'border-slate-200');
        item.setAttribute('data-read', 'true');
        
        const icon = item.querySelector('.w-10.h-10 svg');
        if (icon) {
            icon.classList.remove('text-blue-700', 'text-blue-800');
            icon.classList.add('text-slate-500');
        }
        
        const iconBg = item.querySelector('.w-10.h-10');
        if (iconBg) {
            iconBg.classList.remove('bg-blue-100');
            iconBg.classList.add('bg-slate-100');
        }
        
        const title = item.querySelector('p.font-medium');
        if (title) {
            title.classList.remove('text-slate-800');
            title.classList.add('text-slate-500');
        }
        
        const unreadDot = item.querySelector('.w-2.h-2.bg-blue-800');
        if (unreadDot) {
            unreadDot.remove();
        }
        
        // Update unread count
        updateUnreadCount();
    }
}

function setNotificationFilter(filter) {
    console.log('Set notification filter:', filter);
    
    // Update filter buttons
    const buttons = ['filter-all', 'filter-unread', 'filter-high'];
    buttons.forEach(btnId => {
        const btn = document.getElementById(btnId);
        if (btnId === `filter-${filter}`) {
            btn.className = 'flex-1 px-4 py-3 text-sm font-medium transition-all duration-200 text-blue-800 border-b-2 border-blue-800 bg-blue-800/5';
        } else {
            btn.className = 'flex-1 px-4 py-3 text-sm font-medium transition-all duration-200 text-slate-500 hover:text-slate-800';
        }
    });
    
    // Filter notifications
    const items = document.querySelectorAll('.notification-item');
    items.forEach(item => {
        const isRead = item.getAttribute('data-read') === 'true';
        const priority = item.getAttribute('data-priority');
        
        let show = false;
        if (filter === 'all') {
            show = true;
        } else if (filter === 'unread' && !isRead) {
            show = true;
        } else if (filter === 'high' && priority === 'high') {
            show = true;
        }
        
        item.style.display = show ? 'block' : 'none';
    });
}

function updateUnreadCount() {
    const unreadItems = document.querySelectorAll('.notification-item[data-read="false"]');
    const count = unreadItems.length;
    
    let badge = document.querySelector('#notification-center .absolute');
    if (count > 0) {
        if (!badge) {
            badge = document.createElement('span');
            badge.className = 'absolute -top-1 -right-1 bg-red-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-medium';
            document.querySelector('#notification-center button').appendChild(badge);
        }
        badge.textContent = count > 9 ? '9+' : count;
    } else if (badge) {
        badge.remove();
    }
}

function viewAllNotifications() {
    console.log('View all notifications');
    // Close panel and navigate to notifications page
    const panel = document.getElementById('notification-panel');
    if (panel) panel.classList.add('hidden');
    // window.location.href = '/notifications'; // Uncomment when notifications page exists
}

// User Role Indicator Functions
function toggleUserMenu() {
    const menu = document.getElementById('user-menu');
    const notificationPanel = document.getElementById('notification-panel');
    
    // Close notification panel if open
    if (notificationPanel) notificationPanel.classList.add('hidden');
    
    // Toggle user menu
    if (menu) {
        menu.classList.toggle('hidden');
    }
}

function changeUserRole(role) {
    console.log('Change user role to:', role);
    // Close menu after action
    const menu = document.getElementById('user-menu');
    if (menu) menu.classList.add('hidden');
}

function openProfile() {
    console.log('Open profile');
    // Close menu after action
    const menu = document.getElementById('user-menu');
    if (menu) menu.classList.add('hidden');
    // Redirect to profile page
    window.location.href = '/profile';
}

function logout() {
    console.log('Logout');
    // Close menu after action
    const menu = document.getElementById('user-menu');
    if (menu) menu.classList.add('hidden');
    // Redirect to logout
    window.location.href = '/logout';
}

// Variables globales
window.selectedCommittee = 'audit';
window.activeTab = 'overview';
window.activeStage = 0;
window.documentsViewMode = 'grid';
window.documentsSortBy = 'modified';
window.membersViewMode = 'grid';

// Variables globales pour le calendrier
window.currentCalendarMonth = new Date().getMonth();
window.currentCalendarYear = new Date().getFullYear();

// Fonction pour changer d'onglet
window.switchTab = function(tabName) {
    activeTab = tabName;
    
    // Mettre à jour les onglets actifs
    document.querySelectorAll('.tab-button').forEach(btn => {
        btn.classList.remove('border-primary', 'text-primary');
        btn.classList.add('border-transparent', 'text-text-secondary', 'hover:text-text-primary');
    });
    
    const activeButton = document.querySelector(`[data-tab="${tabName}"]`);
    if (activeButton) {
        activeButton.classList.remove('border-transparent', 'text-text-secondary', 'hover:text-text-primary');
        activeButton.classList.add('border-primary', 'text-primary');
    }
    
    // Afficher le contenu correspondant
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.add('hidden');
    });
    document.getElementById(`tab-${tabName}`).classList.remove('hidden');
    
    // Charger le contenu de l'onglet
    loadTabContent();
}

// Fonction pour charger le contenu des onglets
function loadTabContent() {
    const committee = committeeData[selectedCommittee];
    if (!committee) return;
    
    switch (activeTab) {
        case 'overview':
            loadOverviewContent(selectedCommittee);
            break;
        case 'documents':
            loadDocumentsContent(selectedCommittee);
            break;
        case 'workflow':
            loadWorkflowContent(selectedCommittee);
            break;
        case 'members':
            loadMembersContent(selectedCommittee);
            break;
        case 'calendar':
            loadCalendarContent(selectedCommittee);
            break;
    }
}

// Fonctions pour charger le contenu de chaque onglet
function loadOverviewContent(committee) {
    console.log('=== DÉBUT loadOverviewContent ===');
    console.log('Committee:', committee);
    
    const container = document.getElementById('committee-metrics');
    if (!container) {
        console.error('Container committee-metrics non trouvé');
        return;
    }
    
    console.log('Container trouvé:', container);
    
    // Métriques principales (CommitteeMetrics) - Données exactes de React
    const metricsData = getMetricsData(committee);
    console.log('Métriques récupérées:', metricsData);
    
    const metricsHTML = metricsData.map(metric => `
        <div class="bg-white p-6 rounded-xl border border-gray-200 hover:shadow-lg transition-shadow duration-200">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 ${metric.color}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${getMetricIcon(metric.icon)}"></path>
                    </svg>
                </div>
                <div class="flex items-center space-x-1">
                    <svg class="w-3.5 h-3.5 ${getTrendColor(metric.trend)}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${getTrendIcon(metric.trend)}"></path>
                    </svg>
                    <span class="text-xs font-medium ${getTrendColor(metric.trend)}">${metric.change}</span>
                </div>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-1">${metric.value}</h3>
            <p class="text-sm text-gray-500">${metric.label}</p>
        </div>
    `).join('');
    
    const finalHTML = `
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            ${metricsHTML}
        </div>
    `;
    
    console.log('HTML généré:', finalHTML);
    container.innerHTML = finalHTML;
    console.log('HTML injecté dans le container');
    
    // Charger les documents (CommitteeDocuments)
    loadCommitteeDocumentsOverview(committee);
    
    // Charger le workflow (WorkflowStages)
    loadCommitteeWorkflowOverview(committee);
    
    console.log('=== FIN loadOverviewContent ===');
}

// Fonction pour charger le contenu de l'onglet Documents
function loadDocumentsContent(committee) {
    const container = document.getElementById('committee-documents');
    if (!container) return;
    
    // Variables d'état pour l'onglet Documents
    if (typeof window.documentsViewMode === 'undefined') {
        window.documentsViewMode = 'grid';
        window.documentsSortBy = 'recent';
    }
    
    const documentCategories = getDocumentCategoriesExact(committee);
    const recentDocuments = getRecentDocumentsExact();
    
    // Filtrer les documents par comité
    const committeeDocuments = documentData.filter(doc => doc.category === committee);
    
    // Trier les documents selon le critère sélectionné
    const sortedDocuments = [...committeeDocuments].sort((a, b) => {
        switch (window.documentsSortBy) {
            case 'name':
                return a.name.localeCompare(b.name);
            case 'size':
                return parseFloat(a.size) - parseFloat(b.size);
            case 'author':
                return a.author.localeCompare(b.author);
            case 'recent':
            default:
                return new Date(b.modified) - new Date(a.modified);
        }
    });
    
    container.innerHTML = `
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
                <div>
                    <h2 class="font-semibold text-xl text-gray-900">
                        Documents du Comité
                    </h2>
                    <p class="text-sm text-gray-500">
                        Gestion centralisée des documents de gouvernance
                    </p>
                </div>
                
                <div class="flex items-center space-x-3">
                    <div class="flex items-center bg-gray-100 rounded-lg p-1">
                        <button onclick="setDocumentsViewMode('grid')" 
                                class="px-3 py-1.5 rounded-md text-sm font-medium transition-colors ${window.documentsViewMode === 'grid' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-600 hover:text-gray-900'}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                            </svg>
                        </button>
                        <button onclick="setDocumentsViewMode('list')" 
                                class="px-3 py-1.5 rounded-md text-sm font-medium transition-colors ${window.documentsViewMode === 'list' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-600 hover:text-gray-900'}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                            </svg>
                        </button>
                    </div>
                    
                    <select onchange="setDocumentsSortBy(this.value)" 
                            class="bg-white border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="recent" ${window.documentsSortBy === 'recent' ? 'selected' : ''}>Plus récents</option>
                        <option value="name" ${window.documentsSortBy === 'name' ? 'selected' : ''}>Nom</option>
                        <option value="size" ${window.documentsSortBy === 'size' ? 'selected' : ''}>Taille</option>
                        <option value="author" ${window.documentsSortBy === 'author' ? 'selected' : ''}>Auteur</option>
                    </select>
                </div>
            </div>

            <!-- Document Categories -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                ${documentCategories.map(category => `
                    <div onclick="viewDocumentCategory('${category.name}')" class="bg-white p-6 rounded-xl border border-gray-200 hover:shadow-lg transition-all duration-200 cursor-pointer group">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center group-hover:bg-blue-50 transition-colors">
                                <svg class="w-6 h-6 ${category.color}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${getDocumentIcon(category.icon)}"></path>
                                </svg>
                            </div>
                            <span class="text-2xl font-bold text-gray-900">${category.count}</span>
                        </div>
                        <h3 class="font-semibold text-gray-900 mb-2">${category.name}</h3>
                    </div>
                `).join('')}
            </div>

            <!-- Documents List/Grid -->
            <div class="bg-white border border-gray-200 rounded-lg">
                <div class="p-6 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="font-semibold text-lg text-gray-900">
                            ${window.documentsViewMode === 'grid' ? 'Documents en Grille' : 'Documents en Liste'} (${sortedDocuments.length})
                        </h3>
                        <button onclick="openAddDocumentModal()" class="inline-flex items-center px-3 py-2 text-sm font-medium text-blue-600 bg-blue-50 border border-blue-200 rounded-lg hover:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            Ajouter Document
                        </button>
                    </div>
                </div>
                
                ${window.documentsViewMode === 'grid' ? `
                    <!-- Grid View -->
                    <div class="p-6">
                        ${sortedDocuments.length === 0 ? `
                            <div class="text-center py-12">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900">Aucun document</h3>
                                <p class="mt-1 text-sm text-gray-500">Commencez par ajouter un document.</p>
                            </div>
                        ` : `
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                                ${sortedDocuments.map(doc => `
                                    <div class="bg-gray-50 rounded-lg p-4 hover:bg-gray-100 transition-colors cursor-pointer" onclick="previewDocument(${doc.id})">
                                        <div class="flex items-center justify-between mb-3">
                                            <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center shadow-sm">
                                                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${getFileIcon(doc.type)}"></path>
                                                </svg>
                                            </div>
                                            <span class="px-2 py-1 rounded-full text-xs font-medium ${getStatusColorExact(doc.status)}">
                                                ${doc.status}
                                            </span>
                                        </div>
                                        <h4 class="font-medium text-sm text-gray-900 mb-1 truncate" title="${doc.name}">
                                            ${doc.name}
                                        </h4>
                                        <p class="text-xs text-gray-500 mb-2">${doc.size} • ${doc.author}</p>
                                        <p class="text-xs text-gray-400">${formatDateExact(doc.modified)}</p>
                                    </div>
                                `).join('')}
                            </div>
                        `}
                    </div>
                ` : `
                    <!-- List View -->
                    <div class="divide-y divide-gray-200">
                        ${sortedDocuments.length === 0 ? `
                            <div class="text-center py-12">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900">Aucun document</h3>
                                <p class="mt-1 text-sm text-gray-500">Commencez par ajouter un document.</p>
                            </div>
                        ` : `
                            ${sortedDocuments.map(doc => `
                                <div class="p-4 hover:bg-gray-50 transition-colors">
                                    <div class="flex items-center space-x-4">
                                        <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${getFileIcon(doc.type)}"></path>
                                            </svg>
                                        </div>
                                        
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center space-x-2 mb-1">
                                                <p class="font-medium text-sm text-gray-900 truncate">
                                                    ${doc.name}
                                                </p>
                                                <span class="px-2 py-1 rounded-full text-xs font-medium ${getStatusColorExact(doc.status)}">
                                                    ${doc.status}
                                                </span>
                                            </div>
                                            <div class="flex items-center space-x-4 text-xs text-gray-500">
                                                <span class="font-mono">${doc.size}</span>
                                                <span>par ${doc.author}</span>
                                                <span class="font-mono">${formatDateExact(doc.modified)}</span>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center space-x-2">
                                            <button onclick="downloadDocument(${doc.id}, event)" class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-md transition-colors" title="Télécharger">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                </svg>
                                            </button>
                                            <button onclick="previewDocument(${doc.id})" class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-md transition-colors" title="Aperçu">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                            </button>
                                            <button onclick="showDocumentMenu(${doc.id})" class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-md transition-colors" title="Plus d'options">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            `).join('')}
                        `}
                    </div>
                `}
                
                <div class="p-4 border-t border-gray-200">
                    <button onclick="viewAllDocuments()" class="w-full px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors">
                        Voir tous les documents
                    </button>
                </div>
            </div>
        </div>
    `;
}

// Fonction pour charger le contenu de l'onglet Workflow
function loadWorkflowContent(committee) {
    console.log('=== DÉBUT loadWorkflowContent ===');
    console.log('Committee:', committee);
    
    const container = document.getElementById('tab-workflow');
    if (!container) {
        console.error('Container tab-workflow non trouvé');
        return;
    }
    
    // Obtenir les données de workflow pour ce comité
    const workflowData = getWorkflowDataExact(committee);
    const stages = workflowData.stages || [];
    
    console.log('Workflow data:', workflowData);
    console.log('Stages:', stages);
    
    // Debug des couleurs
    console.log('=== DEBUG COULEURS ===');
    console.log('completed color:', getStageStatusColorExact('completed'));
    console.log('active color:', getStageStatusColorExact('active'));
    console.log('pending color:', getStageStatusColorExact('pending'));
    
    // Données des éléments de travail dynamiques (basées sur l'étape active)
    const activeStageName = stages[activeStage]?.name || 'Planification';
    const stageItems = getStageItemsForStage(activeStageName, committee);
    
    // Initialiser l'étape active si pas définie
    if (typeof activeStage === 'undefined') {
        activeStage = 0;
    }
    
    container.innerHTML = `
        <div class="space-y-6">
            <!-- Workflow Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-semibold text-xl text-gray-900">
                        ${workflowData.title || 'Workflow du Comité'}
                    </h2>
                    <p class="text-sm text-gray-500">
                        Suivi des étapes et processus du comité
                    </p>
                </div>
                <button onclick="configureWorkflow()" class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    Configurer
                </button>
            </div>

            <!-- Workflow Stages -->
            <div class="bg-white border border-gray-200 rounded-lg p-6">
                <div class="flex items-center justify-between mb-6">
                    ${stages.map((stage, index) => `
                        <div class="flex flex-col items-center space-y-2 flex-1">
                            <div class="flex items-center w-full">
                                <div
                                    class="w-10 h-10 rounded-full flex items-center justify-center cursor-pointer hover:opacity-80 transition-opacity"
                                    style="${stage.status === 'completed' ? 'background-color: #059669; color: white;' : stage.status === 'active' ? 'background-color: #1E3A8A; color: white;' : 'background-color: #F1F5F9; color: #64748B;'}"
                                    onclick="setActiveStage(${index})"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${getStageStatusIconExact(stage.status)}"></path>
                                    </svg>
                                </div>
                                ${index < stages.length - 1 ? `
                                    <div class="flex-1 h-1 mx-2 transition-colors duration-300" style="background-color: ${stage.status === 'completed' ? '#059669' : '#E2E8F0'};"></div>
                                ` : ''}
                            </div>
                            <div class="text-center">
                                <p class="font-medium text-sm text-gray-900">
                                    ${stage.name}
                                </p>
                                <p class="text-xs text-gray-500">
                                    ${stage.items} éléments
                                </p>
                            </div>
                        </div>
                    `).join('')}
                </div>

                <!-- Active Stage Details -->
                <div class="border-t border-gray-200 pt-6">
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="${(stages[activeStage]?.status || 'pending') === 'completed' ? 'background-color: #059669; color: white;' : (stages[activeStage]?.status || 'pending') === 'active' ? 'background-color: #1E3A8A; color: white;' : 'background-color: #F1F5F9; color: #64748B;'}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${getWorkflowStageIcon(stages[activeStage]?.icon || 'Circle')}"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-lg text-gray-900">
                                ${stages[activeStage]?.name || 'Aucune étape'}
                            </h3>
                            <p class="text-sm text-gray-500">
                                ${stages[activeStage]?.description || 'Aucune description'}
                            </p>
                        </div>
                    </div>

                    <!-- Stage Items -->
                    <div class="space-y-3">
                        ${stageItems.map((item) => `
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="flex items-center space-x-3">
                                    <div class="w-2 h-2 rounded-full bg-blue-500"></div>
                                    <div>
                                        <p class="font-medium text-sm text-gray-900">
                                            ${item.title}
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            Assigné à ${item.assignee}
                                        </p>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-3">
                                    <span class="px-2 py-1 rounded text-xs font-medium ${getPriorityColorExact(item.priority)}">
                                        ${item.priority}
                                    </span>
                                    <span class="text-xs text-gray-500">
                                        ${new Date(item.dueDate).toLocaleDateString('fr-FR')}
                                    </span>
                                    <button class="p-1 text-gray-400 hover:text-gray-600 rounded transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        `).join('')}
                    </div>

                    <div class="mt-4 flex justify-end">
                        <button onclick="openAddWorkflowItemModal()" class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            Ajouter Élément
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    console.log('=== FIN loadWorkflowContent ===');
}

// Fonction pour charger le contenu de l'onglet Membres
function loadMembersContent(committee) {
    console.log('=== DÉBUT loadMembersContent ===');
    console.log('Committee:', committee);
    
    const container = document.getElementById('committee-members');
    if (!container) {
        console.error('Container committee-members non trouvé');
        return;
    }
    
    // Variables d'état pour l'onglet Membres
    if (typeof window.membersViewMode === 'undefined') {
        window.membersViewMode = 'grid';
    }
    
    // Récupérer les membres du comité
    const members = membersData[committee] || [];
    console.log('Membres récupérés:', members);
    
    // Générer le HTML pour l'onglet Membres
    const membersHTML = generateMembersHTML(members);
    container.innerHTML = membersHTML;
    
    console.log('=== FIN loadMembersContent ===');
}

// Fonction pour charger le contenu de l'onglet Calendrier
function loadCalendarContent(committee) {
    console.log('=== DÉBUT loadCalendarContent ===');
    console.log('Committee:', committee);
    
    const container = document.getElementById('committee-calendar');
    if (!container) {
        console.error('Container committee-calendar non trouvé');
        return;
    }
    
    console.log('Container trouvé:', container);
    
    // Récupérer les événements du comité
    const events = calendarData[committee] || [];
    console.log('Événements récupérés:', events);
    
    // Générer le HTML du calendrier
    const calendarHTML = generateCalendarHTML(events, committee);
    console.log('HTML généré:', calendarHTML);
    
    container.innerHTML = calendarHTML;
    console.log('HTML injecté dans le container');
    
    console.log('=== FIN loadCalendarContent ===');
}

// Fonction pour générer le HTML du calendrier
function generateCalendarHTML(events, committee) {
    // Utiliser les variables globales du calendrier
    const currentMonth = currentCalendarMonth;
    const currentYear = currentCalendarYear;
    
    // Générer le calendrier mensuel
    const calendarHTML = generateMonthlyCalendar(currentMonth, currentYear, events);
    
    // Générer la liste des événements à venir
    const upcomingEventsHTML = generateUpcomingEvents(events);
    
    return `
        <div class="space-y-8">
            <!-- En-tête du calendrier -->
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Calendrier du Comité</h2>
                    <p class="text-gray-600">Gérez les événements et réunions de votre comité</p>
                </div>
                <div class="flex items-center space-x-3">
                    <button onclick="openAddEventModal()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors flex items-center space-x-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        <span>Ajouter un événement</span>
                    </button>
                </div>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Calendrier mensuel -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-lg border border-gray-200 p-6">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-lg font-semibold text-gray-900">Vue mensuelle</h3>
                            <div class="flex items-center space-x-2">
                                <button onclick="previousMonth()" class="p-2 text-gray-400 hover:text-gray-600 rounded-lg hover:bg-gray-100">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                    </svg>
                                </button>
                                <span class="text-sm font-medium text-gray-900" id="current-month-year">${getMonthName(currentMonth)} ${currentYear}</span>
                                <button onclick="nextMonth()" class="p-2 text-gray-400 hover:text-gray-600 rounded-lg hover:bg-gray-100">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        ${calendarHTML}
                    </div>
                </div>
                
                <!-- Événements à venir -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-lg border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Événements à venir</h3>
                        ${upcomingEventsHTML}
                    </div>
                </div>
            </div>
        </div>
    `;
}

// Fonction pour générer le calendrier mensuel
function generateMonthlyCalendar(month, year, events) {
    const firstDay = new Date(year, month, 1);
    const lastDay = new Date(year, month + 1, 0);
    const startDate = new Date(firstDay);
    startDate.setDate(startDate.getDate() - firstDay.getDay());
    
    const daysInMonth = lastDay.getDate();
    const weeks = Math.ceil((firstDay.getDay() + daysInMonth) / 7);
    
    let calendarHTML = `
        <div class="grid grid-cols-7 gap-1">
            <!-- En-têtes des jours -->
            <div class="p-2 text-center text-sm font-medium text-gray-500">Dim</div>
            <div class="p-2 text-center text-sm font-medium text-gray-500">Lun</div>
            <div class="p-2 text-center text-sm font-medium text-gray-500">Mar</div>
            <div class="p-2 text-center text-sm font-medium text-gray-500">Mer</div>
            <div class="p-2 text-center text-sm font-medium text-gray-500">Jeu</div>
            <div class="p-2 text-center text-sm font-medium text-gray-500">Ven</div>
            <div class="p-2 text-center text-sm font-medium text-gray-500">Sam</div>
    `;
    
    let currentDate = new Date(startDate);
    
    for (let week = 0; week < weeks; week++) {
        for (let day = 0; day < 7; day++) {
            const isCurrentMonth = currentDate.getMonth() === month;
            const isToday = currentDate.toDateString() === new Date().toDateString();
            const dayEvents = getEventsForDate(currentDate, events);
            
            let dayClass = 'p-2 min-h-[80px] border border-gray-100';
            if (!isCurrentMonth) {
                dayClass += ' bg-gray-50 text-gray-400';
            } else if (isToday) {
                dayClass += ' bg-blue-50 border-blue-200';
            } else {
                dayClass += ' bg-white hover:bg-gray-50';
            }
            
            calendarHTML += `
                <div class="${dayClass} cursor-pointer" onclick="selectDate('${currentDate.toISOString()}')">
                    <div class="text-sm font-medium ${isToday ? 'text-blue-600' : 'text-gray-900'}">${currentDate.getDate()}</div>
                    <div class="mt-1 space-y-1">
                        ${dayEvents.map(event => `
                            <div class="text-xs p-1 rounded ${getEventTypeColor(event.type)} text-white truncate" title="${event.title}">
                                ${event.title}
                            </div>
                        `).join('')}
                    </div>
                </div>
            `;
            
            currentDate.setDate(currentDate.getDate() + 1);
        }
    }
    
    calendarHTML += '</div>';
    return calendarHTML;
}

// Fonction pour générer la liste des événements à venir
function generateUpcomingEvents(events) {
    const now = new Date();
    const upcomingEvents = events
        .filter(event => new Date(event.start) > now)
        .sort((a, b) => new Date(a.start) - new Date(b.start))
        .slice(0, 5);
    
    if (upcomingEvents.length === 0) {
        return `
            <div class="text-center py-8">
                <svg class="w-12 h-12 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <p class="text-gray-500">Aucun événement à venir</p>
            </div>
        `;
    }
    
    return `
        <div class="space-y-3">
            ${upcomingEvents.map(event => `
                <div class="p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer" onclick="viewEvent(${event.id})">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <h4 class="text-sm font-medium text-gray-900">${event.title}</h4>
                            <p class="text-xs text-gray-500 mt-1">${formatEventDate(event.start)}</p>
                            <p class="text-xs text-gray-500">${event.location}</p>
                        </div>
                        <div class="flex items-center space-x-1">
                            <span class="w-2 h-2 rounded-full ${getEventTypeColor(event.type)}"></span>
                            <span class="text-xs text-gray-500">${getEventTypeLabel(event.type)}</span>
                        </div>
                    </div>
                </div>
            `).join('')}
        </div>
    `;
}

// Fonctions auxiliaires pour le calendrier
function getEventsForDate(date, events) {
    // Utiliser le fuseau horaire local pour éviter les décalages
    const dateStr = date.toLocaleDateString('en-CA'); // Format YYYY-MM-DD
    return events.filter(event => {
        const eventDate = new Date(event.start).toLocaleDateString('en-CA');
        return eventDate === dateStr;
    });
}

function getEventTypeColor(type) {
    const colors = {
        'meeting': 'bg-blue-500',
        'presentation': 'bg-purple-500',
        'training': 'bg-green-500',
        'review': 'bg-yellow-500',
        'planning': 'bg-indigo-500',
        'approval': 'bg-red-500'
    };
    return colors[type] || 'bg-gray-500';
}

function getEventTypeLabel(type) {
    const labels = {
        'meeting': 'Réunion',
        'presentation': 'Présentation',
        'training': 'Formation',
        'review': 'Révision',
        'planning': 'Planification',
        'approval': 'Approbation'
    };
    return labels[type] || 'Autre';
}

function getMonthName(month) {
    const months = [
        'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin',
        'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'
    ];
    return months[month];
}

function formatEventDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('fr-FR', {
        weekday: 'short',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

// Variables globales pour le calendrier
let currentCalendarMonth = new Date().getMonth();
let currentCalendarYear = new Date().getFullYear();

// Fonctions de navigation du calendrier
function previousMonth() {
    currentCalendarMonth--;
    if (currentCalendarMonth < 0) {
        currentCalendarMonth = 11;
        currentCalendarYear--;
    }
    updateCalendarDisplay();
}

function nextMonth() {
    currentCalendarMonth++;
    if (currentCalendarMonth > 11) {
        currentCalendarMonth = 0;
        currentCalendarYear++;
    }
    updateCalendarDisplay();
}

function updateCalendarDisplay() {
    const monthYearElement = document.getElementById('current-month-year');
    if (monthYearElement) {
        monthYearElement.textContent = `${getMonthName(currentCalendarMonth)} ${currentCalendarYear}`;
    }
    
    // Recharger le contenu du calendrier
    loadCalendarContent(selectedCommittee);
}

function selectDate(dateString) {
    console.log('Date sélectionnée:', dateString);
    // Ici on pourrait ouvrir un modal pour ajouter un événement à cette date
    openAddEventModal(dateString);
}

function viewEvent(eventId) {
    console.log('Voir événement:', eventId);
    console.log('calendarData disponible:', window.calendarData);
    console.log('Type de eventId:', typeof eventId);
    
    // Trouver l'événement dans les données du calendrier
    let event = null;
    for (const committee in window.calendarData) {
        console.log('Recherche dans comité:', committee);
        console.log('Événements du comité:', window.calendarData[committee]);
        const foundEvent = window.calendarData[committee].find(e => {
            console.log('Comparaison:', e.id, eventId, e.id === parseInt(eventId));
            return e.id === parseInt(eventId);
        });
        if (foundEvent) {
            event = foundEvent;
            console.log('Événement trouvé:', event);
            break;
        }
    }
    
    if (!event) {
        console.log('Aucun événement trouvé pour ID:', eventId);
        alert('Événement non trouvé');
        return;
    }
    
    console.log('Ouverture du modal avec l\'événement:', event);
    // Ouvrir le modal d'ajout avec les données pré-remplies
    openAddEventModal(null, event);
}

function openAddEventModal(dateString = null, existingEvent = null) {
    console.log('Ouvrir modal d\'ajout d\'événement', existingEvent ? 'avec données existantes' : 'nouvel événement');
    console.log('existingEvent reçu:', existingEvent);
    console.log('existingEvent.title:', existingEvent ? existingEvent.title : 'null');
    console.log('existingEvent.description:', existingEvent ? existingEvent.description : 'null');
    
    const isEditing = existingEvent !== null;
    const eventTitle = isEditing ? 'Modifier l\'événement' : 'Ajouter un nouvel événement';
    const buttonText = isEditing ? 'Modifier l\'événement' : 'Créer l\'événement';
    
    // Créer le modal dynamiquement
    const modalHTML = `
        <div id="add-event-modal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
            <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl mx-4 max-h-[90vh] overflow-y-auto">
                <!-- Header -->
                <div class="flex items-center justify-between p-6 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-800">${eventTitle}</h2>
                    <button onclick="closeAddEventModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <!-- Form -->
                <form id="add-event-form" class="p-6 space-y-6">
                    <!-- Titre -->
                    <div>
                        <label for="event-title" class="block text-sm font-medium text-gray-700 mb-2">Titre de l'événement *</label>
                        <input type="text" id="event-title" name="title" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="Ex: Réunion d'audit Q4"
                               value="${existingEvent ? existingEvent.title : ''}">
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="event-description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea id="event-description" name="description" rows="3"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                  placeholder="Description détaillée de l'événement">${existingEvent ? existingEvent.description : ''}</textarea>
                    </div>

                    <!-- Date et heure de début -->
                    <div>
                        <label for="event-start" class="block text-sm font-medium text-gray-700 mb-2">Date et heure de début *</label>
                        <input type="datetime-local" id="event-start" name="start" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               value="${existingEvent ? new Date(existingEvent.start).toISOString().slice(0, 16) : (dateString ? new Date(dateString).toISOString().slice(0, 16) : '')}">
                    </div>

                    <!-- Date et heure de fin -->
                    <div>
                        <label for="event-end" class="block text-sm font-medium text-gray-700 mb-2">Date et heure de fin *</label>
                        <input type="datetime-local" id="event-end" name="end" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               value="${existingEvent ? new Date(existingEvent.end).toISOString().slice(0, 16) : ''}">
                    </div>

                    <!-- Type d'événement -->
                    <div>
                        <label for="event-type" class="block text-sm font-medium text-gray-700 mb-2">Type d'événement *</label>
                        <select id="event-type" name="type" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">Sélectionner le type</option>
                            <option value="meeting" ${existingEvent && existingEvent.type === 'meeting' ? 'selected' : ''}>Réunion</option>
                            <option value="presentation" ${existingEvent && existingEvent.type === 'presentation' ? 'selected' : ''}>Présentation</option>
                            <option value="training" ${existingEvent && existingEvent.type === 'training' ? 'selected' : ''}>Formation</option>
                            <option value="review" ${existingEvent && existingEvent.type === 'review' ? 'selected' : ''}>Révision</option>
                            <option value="planning" ${existingEvent && existingEvent.type === 'planning' ? 'selected' : ''}>Planification</option>
                            <option value="approval" ${existingEvent && existingEvent.type === 'approval' ? 'selected' : ''}>Approbation</option>
                        </select>
                    </div>

                    <!-- Priorité -->
                    <div>
                        <label for="event-priority" class="block text-sm font-medium text-gray-700 mb-2">Priorité</label>
                        <select id="event-priority" name="priority"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="low" ${existingEvent && existingEvent.priority === 'low' ? 'selected' : ''}>Faible</option>
                            <option value="medium" ${existingEvent && existingEvent.priority === 'medium' ? 'selected' : ''} ${!existingEvent ? 'selected' : ''}>Moyenne</option>
                            <option value="high" ${existingEvent && existingEvent.priority === 'high' ? 'selected' : ''}>Élevée</option>
                        </select>
                    </div>

                    <!-- Lieu -->
                    <div>
                        <label for="event-location" class="block text-sm font-medium text-gray-700 mb-2">Lieu</label>
                        <input type="text" id="event-location" name="location" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="Ex: Salle de conférence A"
                               value="${existingEvent ? existingEvent.location : ''}">
                    </div>

                    <!-- Participants -->
                    <div>
                        <label for="event-attendees" class="block text-sm font-medium text-gray-700 mb-2">Participants</label>
                        <select id="event-attendees" name="attendees" multiple
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            ${loadMembersForEventSelect(existingEvent ? existingEvent.attendees : [])}
                        </select>
                        <p class="text-xs text-gray-500 mt-1">Maintenez Ctrl (ou Cmd) pour sélectionner plusieurs participants</p>
                    </div>
                </form>

                <!-- Footer -->
                <div class="flex items-center justify-end space-x-3 p-6 border-t border-gray-200">
                    <button onclick="closeAddEventModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Annuler
                    </button>
                    <button onclick="${isEditing ? 'submitEditEvent(' + existingEvent.id + ')' : 'submitAddEvent()'}" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        ${buttonText}
                    </button>
                </div>
            </div>
        </div>
    `;
    
    // Supprimer les modals existants
    document.querySelectorAll('#add-event-modal').forEach(modal => modal.remove());
    
    // Ajouter le nouveau modal
    document.body.insertAdjacentHTML('beforeend', modalHTML);
    
    // Focus sur le premier champ
    setTimeout(() => {
        const titleInput = document.getElementById('event-title');
        if (titleInput) {
            titleInput.focus();
        }
    }, 100);
}

function closeAddEventModal() {
    const modal = document.getElementById('add-event-modal');
    if (modal) {
        modal.remove();
    }
}

function loadMembersForEventSelect(existingAttendees = []) {
    const members = membersData[selectedCommittee] || [];
    return members.map(member => {
        const isSelected = existingAttendees.includes(member.id) ? 'selected' : '';
        return `<option value="${member.id}" ${isSelected}>${member.name} - ${member.role}</option>`;
    }).join('');
}

function submitAddEvent() {
    const form = document.getElementById('add-event-form');
    const formData = new FormData(form);
    
    // Validation basique
    if (!formData.get('title') || !formData.get('start') || !formData.get('end') || !formData.get('type')) {
        alert('Veuillez remplir tous les champs obligatoires');
        return;
    }
    
    // Validation des dates
    const startDate = new Date(formData.get('start'));
    const endDate = new Date(formData.get('end'));
    
    if (endDate <= startDate) {
        alert('La date de fin doit être postérieure à la date de début');
        return;
    }
    
    // Créer le nouvel événement
    const newEvent = {
        id: generateEventId(),
        title: formData.get('title'),
        description: formData.get('description') || '',
        start: startDate.toISOString(), // Garder en ISO pour la compatibilité
        end: endDate.toISOString(), // Garder en ISO pour la compatibilité
        type: formData.get('type'),
        priority: formData.get('priority') || 'medium',
        attendees: Array.from(formData.getAll('attendees')).map(id => parseInt(id)),
        location: formData.get('location') || '',
        status: 'pending'
    };
    
    // Ajouter l'événement au comité actuel
    if (!calendarData[selectedCommittee]) {
        calendarData[selectedCommittee] = [];
    }
    calendarData[selectedCommittee].push(newEvent);
    
    // Sauvegarder les données
    saveCalendarToStorage();
    
    console.log('Nouvel événement ajouté:', newEvent);
    console.log('Date de début (locale):', startDate.toLocaleDateString('fr-FR'));
    console.log('Date de début (ISO):', startDate.toISOString());
    console.log('Date de fin (locale):', endDate.toLocaleDateString('fr-FR'));
    console.log('Date de fin (ISO):', endDate.toISOString());
    alert('Événement créé avec succès !');
    
    // Fermer la modal
    closeAddEventModal();
    
    // Recharger l'affichage du calendrier
    loadCalendarContent(selectedCommittee);
}

function submitEditEvent(eventId) {
    const form = document.getElementById('add-event-form');
    const formData = new FormData(form);
    
    // Validation basique
    if (!formData.get('title') || !formData.get('start') || !formData.get('end') || !formData.get('type')) {
        alert('Veuillez remplir tous les champs obligatoires');
        return;
    }
    
    // Validation des dates
    const startDate = new Date(formData.get('start'));
    const endDate = new Date(formData.get('end'));
    
    if (endDate <= startDate) {
        alert('La date de fin doit être postérieure à la date de début');
        return;
    }
    
    // Trouver l'événement existant
    let eventToUpdate = null;
    let eventCommittee = null;
    
    for (const committee in calendarData) {
        const eventIndex = calendarData[committee].findIndex(e => e.id === eventId);
        if (eventIndex !== -1) {
            eventToUpdate = calendarData[committee][eventIndex];
            eventCommittee = committee;
            break;
        }
    }
    
    if (!eventToUpdate) {
        alert('Événement non trouvé');
        return;
    }
    
    // Mettre à jour l'événement
    const updatedEvent = {
        ...eventToUpdate,
        title: formData.get('title'),
        description: formData.get('description') || '',
        start: startDate.toISOString(),
        end: endDate.toISOString(),
        type: formData.get('type'),
        priority: formData.get('priority') || 'medium',
        attendees: Array.from(formData.getAll('attendees')).map(id => parseInt(id)),
        location: formData.get('location') || ''
    };
    
    // Remplacer l'événement dans les données
    const eventIndex = calendarData[eventCommittee].findIndex(e => e.id === eventId);
    calendarData[eventCommittee][eventIndex] = updatedEvent;
    
    // Sauvegarder les données
    saveCalendarToStorage();
    
    console.log('Événement modifié:', updatedEvent);
    alert('Événement modifié avec succès !');
    
    // Fermer la modal
    closeAddEventModal();
    
    // Recharger l'affichage du calendrier
    loadCalendarContent(selectedCommittee);
}

function generateEventId() {
    const allEvents = Object.values(calendarData).flat();
    const maxId = allEvents.length > 0 ? Math.max(...allEvents.map(e => e.id)) : 0;
    return maxId + 1;
}

function saveCalendarToStorage() {
    try {
        localStorage.setItem('calendarData', JSON.stringify(window.calendarData));
        console.log('Données de calendrier sauvegardées dans localStorage');
    } catch (error) {
        console.error('Erreur lors de la sauvegarde des données de calendrier:', error);
    }
}

function loadCalendarFromStorage() {
    const savedCalendar = localStorage.getItem('calendarData');
    if (savedCalendar) {
        try {
            const parsedCalendar = JSON.parse(savedCalendar);
            // Fusionner avec les données par défaut pour s'assurer que tous les comités existent
            window.calendarData = { ...window.calendarData, ...parsedCalendar };
            console.log('Données de calendrier chargées depuis localStorage:', window.calendarData);
        } catch (error) {
            console.error('Erreur lors du chargement des données de calendrier:', error);
        }
    }
}

// Fonction pour générer le HTML des membres
function generateMembersHTML(members) {
    if (members.length === 0) {
        return `
            <div class="text-center py-12 text-gray-500">
                <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                </svg>
                <p>Aucun membre trouvé</p>
                <p class="text-sm">Commencez par ajouter votre premier membre</p>
            </div>
        `;
    }
    
    const headerHTML = `
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
                <div>
                    <h2 class="font-heading font-semibold text-xl text-text-primary">
                        Membres du Comité
                    </h2>
                    <p class="font-body text-sm text-text-secondary">
                        ${members.length} membres actifs avec différents niveaux d'accès
                    </p>
                </div>
                
                <div class="flex items-center space-x-3">
                    <div class="flex items-center bg-gray-100 rounded-lg p-1">
                        <button onclick="setMembersViewMode('grid')" class="px-3 py-1.5 rounded-md text-sm font-medium transition-colors ${window.membersViewMode === 'grid' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-600 hover:text-gray-900'}">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                            </svg>
                            Grille
                        </button>
                        <button onclick="setMembersViewMode('list')" class="px-3 py-1.5 rounded-md text-sm font-medium transition-colors ${window.membersViewMode === 'list' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-600 hover:text-gray-900'}">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                            </svg>
                            Liste
                        </button>
                    </div>
                    
                    <button onclick="openAddMemberModal()" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Inviter Membre
                    </button>
                </div>
            </div>

            <!-- Members Grid/List -->
            ${window.membersViewMode === 'grid' ? generateMembersGrid(members) : generateMembersList(members)}
        </div>
    `;
    
    return headerHTML;
}

// Fonction pour générer la vue grille des membres
function generateMembersGrid(members) {
    const membersCards = members.map(member => {
        // Créer un avatar avec initiales comme fallback
        const avatarData = createInitialsAvatar(member.name);
        
        return `
        <div class="bg-white border border-gray-200 rounded-lg p-6 hover:shadow-lg transition-shadow duration-200">
            <div class="flex items-center space-x-4 mb-4">
                <div class="relative">
                    ${member.avatar ? `
                        <img src="${member.avatar}" alt="${member.name}" class="w-12 h-12 rounded-full object-cover" 
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <div class="w-12 h-12 rounded-full ${avatarData.color} flex items-center justify-center text-white font-semibold text-lg" style="display: none;">
                            ${avatarData.initials}
                        </div>
                    ` : `
                        <div class="w-12 h-12 rounded-full ${avatarData.color} flex items-center justify-center text-white font-semibold text-lg">
                            ${avatarData.initials}
                        </div>
                    `}
                    <div class="absolute -bottom-1 -right-1 w-4 h-4 ${getMemberStatusColor(member.status)} rounded-full border-2 border-white"></div>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="font-semibold text-sm text-gray-900 truncate">
                        ${member.name}
                    </h3>
                    <p class="text-xs text-gray-500 truncate">
                        ${member.role}
                    </p>
                </div>
                <div class="w-6 h-6 flex items-center justify-center ${getMemberPermissionColor(member.permissions)}">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${getMemberPermissionIcon(member.permissions)}"></path>
                    </svg>
                </div>
            </div>
            
            <div class="space-y-3">
                <div class="flex items-center space-x-2 text-xs text-gray-500">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    <span class="truncate">${member.email}</span>
                </div>
                
                <div class="flex items-center space-x-2 text-xs text-gray-500">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>${formatLastActive(member.lastActive)}</span>
                </div>
                
                <div class="flex flex-wrap gap-1">
                    ${member.expertise.slice(0, 2).map(skill => `
                        <span class="px-2 py-1 bg-gray-100 rounded text-xs text-gray-600">
                            ${skill}
                        </span>
                    `).join('')}
                    ${member.expertise.length > 2 ? `
                        <span class="px-2 py-1 bg-gray-100 rounded text-xs text-gray-600">
                            +${member.expertise.length - 2}
                        </span>
                    ` : ''}
                </div>
            </div>
            
            <div class="mt-4 flex space-x-2">
                <button onclick="sendMessageToMember(${member.id})" class="flex-1 px-3 py-1.5 text-xs font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-md transition-colors">
                    <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                    </svg>
                    Message
                </button>
                <button onclick="showMemberMenu(${member.id})" class="px-2 py-1.5 text-xs font-medium text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-md transition-colors">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                    </svg>
                </button>
            </div>
        </div>
    `;
    }).join('');
    
    return `<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">${membersCards}</div>`;
}

// Fonction pour générer la vue liste des membres
function generateMembersList(members) {
    const membersRows = members.map(member => {
        // Créer un avatar avec initiales comme fallback
        const avatarData = createInitialsAvatar(member.name);
        
        return `
        <div class="p-4 hover:bg-gray-50 transition-colors duration-200 border-b border-gray-100 last:border-b-0">
            <div class="flex items-center space-x-4">
                <div class="relative">
                    ${member.avatar ? `
                        <img src="${member.avatar}" alt="${member.name}" class="w-10 h-10 rounded-full object-cover" 
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <div class="w-10 h-10 rounded-full ${avatarData.color} flex items-center justify-center text-white font-semibold text-sm" style="display: none;">
                            ${avatarData.initials}
                        </div>
                    ` : `
                        <div class="w-10 h-10 rounded-full ${avatarData.color} flex items-center justify-center text-white font-semibold text-sm">
                            ${avatarData.initials}
                        </div>
                    `}
                    <div class="absolute -bottom-1 -right-1 w-3 h-3 ${getMemberStatusColor(member.status)} rounded-full border-2 border-white"></div>
                </div>
                
                <div class="flex-1 min-w-0">
                    <div class="flex items-center space-x-2 mb-1">
                        <h3 class="font-semibold text-sm text-gray-900">
                            ${member.name}
                        </h3>
                        <div class="w-4 h-4 flex items-center justify-center ${getMemberPermissionColor(member.permissions)}">
                            <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${getMemberPermissionIcon(member.permissions)}"></path>
                            </svg>
                        </div>
                    </div>
                    <p class="text-xs text-gray-500 mb-2">
                        ${member.role}
                    </p>
                    <div class="flex flex-wrap gap-1">
                        ${member.expertise.map(skill => `
                            <span class="px-2 py-1 bg-gray-100 rounded text-xs text-gray-600">
                                ${skill}
                            </span>
                        `).join('')}
                    </div>
                </div>
                
                <div class="text-right">
                    <p class="text-xs text-gray-500 mb-1">
                        ${formatLastActive(member.lastActive)}
                    </p>
                    <div class="flex items-center space-x-2">
                        <button onclick="sendMessageToMember(${member.id})" class="p-1 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded transition-colors">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                            </svg>
                        </button>
                        <button onclick="showMemberMenu(${member.id})" class="p-1 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded transition-colors">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
    }).join('');
    
    return `<div class="bg-white border border-gray-200 rounded-lg divide-y divide-gray-200">${membersRows}</div>`;
}

// Fonctions auxiliaires pour les membres
function getMemberStatusColor(status) {
    switch (status) {
        case 'active':
            return 'bg-green-500';
        case 'inactive':
            return 'bg-gray-400';
        default:
            return 'bg-gray-400';
    }
}

function getMemberPermissionIcon(permission) {
    switch (permission) {
        case 'full':
            return 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z';
        case 'member':
            return 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z';
        case 'observer':
            return 'M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z';
        default:
            return 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z';
    }
}

function getMemberPermissionColor(permission) {
    switch (permission) {
        case 'full':
            return 'bg-blue-600';
        case 'member':
            return 'bg-green-600';
        case 'observer':
            return 'bg-gray-600';
        default:
            return 'bg-gray-600';
    }
}

function formatLastActive(dateString) {
    const date = new Date(dateString);
    const now = new Date();
    const diffInMinutes = Math.floor((now - date) / (1000 * 60));
    
    if (diffInMinutes < 60) {
        return `Il y a ${diffInMinutes} min`;
    } else if (diffInMinutes < 1440) {
        return `Il y a ${Math.floor(diffInMinutes / 60)}h`;
    } else {
        return date.toLocaleDateString('fr-FR', { 
            day: 'numeric', 
            month: 'short'
        });
    }
}

// Fonctions pour les actions des membres
function setMembersViewMode(mode) {
    window.membersViewMode = mode;
    loadMembersContent(selectedCommittee);
}

function sendMessageToMember(memberId) {
    console.log('Envoyer message au membre:', memberId);
    alert('Fonctionnalité de messagerie à implémenter');
}



// Fonctions pour le modal d'ajout de membre
function openAddMemberModal() {
    console.log('Ouvrir modal d\'ajout de membre');
    
    const modal = document.getElementById('add-member-modal');
    if (!modal) {
        alert('Modal non trouvée');
        return;
    }
    
    // Afficher la modal
    modal.classList.remove('hidden');
    
    // S'assurer que le formulaire est réinitialisé
    const form = document.getElementById('add-member-form');
    if (form) {
        form.reset();
    }
    
    // Focus sur le premier champ
    setTimeout(() => {
        const nameInput = document.getElementById('member-name');
        if (nameInput) {
            nameInput.focus();
        }
    }, 100);
}

function closeAddMemberModal() {
    const modal = document.getElementById('add-member-modal');
    if (modal) {
        modal.classList.add('hidden');
    }
}

function submitAddMember() {
    const form = document.getElementById('add-member-form');
    const formData = new FormData(form);
    
    // Validation basique
    if (!formData.get('name') || !formData.get('email') || !formData.get('role') || !formData.get('permissions')) {
        alert('Veuillez remplir tous les champs obligatoires');
        return;
    }
    
    // Validation email
    const email = formData.get('email');
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        alert('Veuillez entrer une adresse email valide');
        return;
    }
    
    // Créer le nouveau membre
    const newMember = {
        id: generateMemberId(),
        name: formData.get('name'),
        email: email,
        role: formData.get('role'),
        permissions: formData.get('permissions'),
        status: 'active',
        lastActive: new Date().toISOString(),
        expertise: formData.get('expertise') ? formData.get('expertise').split(',').map(skill => skill.trim()).filter(skill => skill) : [],
        avatar: formData.get('avatar') || getDefaultAvatar()
    };
    
    // Ajouter le membre au comité actuel
    if (!membersData[selectedCommittee]) {
        membersData[selectedCommittee] = [];
    }
    membersData[selectedCommittee].push(newMember);
    
    // Sauvegarder les données
    saveMembersToStorage();
    
    console.log('Nouveau membre ajouté:', newMember);
    alert('Membre ajouté avec succès !');
    
    // Fermer la modal
    closeAddMemberModal();
    
    // Recharger l'affichage des membres
    loadMembersContent(selectedCommittee);
}

// Fonction pour générer un ID unique pour un membre
function generateMemberId() {
    const allMembers = Object.values(membersData).flat();
    const maxId = allMembers.length > 0 ? Math.max(...allMembers.map(m => m.id)) : 0;
    return maxId + 1;
}

// Fonction pour obtenir un avatar par défaut
function getDefaultAvatar() {
    // Utiliser des avatars générés par des services plus fiables
    const defaultAvatars = [
        'https://ui-avatars.com/api/?size=150&background=random&color=fff&name=User',
        'https://api.dicebear.com/7.x/avataaars/svg?seed=user1',
        'https://api.dicebear.com/7.x/avataaars/svg?seed=user2',
        'https://api.dicebear.com/7.x/avataaars/svg?seed=user3',
        'https://api.dicebear.com/7.x/avataaars/svg?seed=user4',
        'https://api.dicebear.com/7.x/avataaars/svg?seed=user5',
        'https://api.dicebear.com/7.x/avataaars/svg?seed=user6',
        'https://api.dicebear.com/7.x/avataaars/svg?seed=user7'
    ];
    
    return defaultAvatars[Math.floor(Math.random() * defaultAvatars.length)];
}

// Fonction alternative pour créer un avatar avec les initiales du nom
function createInitialsAvatar(name) {
    const initials = name
        .split(' ')
        .map(word => word.charAt(0))
        .join('')
        .toUpperCase()
        .substring(0, 2);
    
    const colors = [
        'bg-blue-500', 'bg-green-500', 'bg-purple-500', 'bg-pink-500',
        'bg-indigo-500', 'bg-yellow-500', 'bg-red-500', 'bg-teal-500'
    ];
    
    const randomColor = colors[Math.floor(Math.random() * colors.length)];
    
    return {
        type: 'initials',
        initials: initials,
        color: randomColor
    };
}

// Fonction pour obtenir les vraies métriques basées sur les données réelles
function getMetricsData(committee) {
    console.log('=== CALCUL DES VRAIES MÉTRIQUES ===');
    console.log('Comité:', committee);
    console.log('documentData:', documentData);
    console.log('workflowData:', workflowData);
    
    // Filtrer les documents par comité
    const committeeDocuments = documentData.filter(doc => doc.category === committee);
    console.log('Documents du comité:', committeeDocuments);
    
    // Calculer les statistiques des documents
    const totalDocuments = committeeDocuments.length;
    const documentsEnRevision = committeeDocuments.filter(doc => doc.status === 'En révision').length;
    const documentsApprouves = committeeDocuments.filter(doc => doc.status === 'Approuvé').length;
    const documentsBrouillon = committeeDocuments.filter(doc => doc.status === 'Brouillon').length;
    const documentsRejetes = committeeDocuments.filter(doc => doc.status === 'Rejeté').length;
    
    // Calculer le taux d'approbation
    const tauxApprobation = totalDocuments > 0 ? Math.round((documentsApprouves / totalDocuments) * 100) : 0;
    
    // Obtenir les données du workflow pour ce comité
    const committeeWorkflow = workflowData[committee];
    const workflowStages = committeeWorkflow ? committeeWorkflow.stages : [];
    
    // Calculer les statistiques du workflow (basé sur la structure actuelle)
    const totalWorkflowItems = workflowStages.reduce((total, stage) => {
        return total + (stage.items || 0);
    }, 0);
    
    // Simuler les éléments terminés/actifs/en attente basé sur le statut des étapes
    const completedWorkflowItems = workflowStages.reduce((total, stage) => {
        if (stage.status === 'completed') {
            return total + (stage.items || 0);
        }
        return total;
    }, 0);
    
    const activeWorkflowItems = workflowStages.reduce((total, stage) => {
        if (stage.status === 'active') {
            return total + (stage.items || 0);
        }
        return total;
    }, 0);
    
    const pendingWorkflowItems = workflowStages.reduce((total, stage) => {
        if (stage.status === 'pending') {
            return total + (stage.items || 0);
        }
        return total;
    }, 0);
    
    // Calculer le taux de progression du workflow
    const tauxProgressionWorkflow = totalWorkflowItems > 0 ? Math.round((completedWorkflowItems / totalWorkflowItems) * 100) : 0;
    
    // Définir les métriques selon le comité
    let metrics = [];
    
    switch (committee) {
        case 'audit':
            metrics = [
                {
                    label: 'Documents en révision',
                    value: documentsEnRevision.toString(),
                    change: documentsEnRevision > 0 ? `+${documentsEnRevision}` : '0',
                    trend: documentsEnRevision > 0 ? 'up' : 'stable',
                    icon: 'FileText',
                    color: 'text-blue-600'
                },
                {
                    label: 'Taux d\'approbation',
                    value: `${tauxApprobation}%`,
                    change: tauxApprobation > 50 ? `+${tauxApprobation - 50}%` : `${tauxApprobation - 50}%`,
                    trend: tauxApprobation > 50 ? 'up' : 'down',
                    icon: 'Shield',
                    color: 'text-green-600'
                },
                {
                    label: 'Actions workflow',
                    value: totalWorkflowItems.toString(),
                    change: totalWorkflowItems > 0 ? `+${totalWorkflowItems}` : '0',
                    trend: totalWorkflowItems > 0 ? 'up' : 'stable',
                    icon: 'CheckSquare',
                    color: 'text-amber-600'
                },
                {
                    label: 'Progression workflow',
                    value: `${tauxProgressionWorkflow}%`,
                    change: tauxProgressionWorkflow > 50 ? `+${tauxProgressionWorkflow - 50}%` : `${tauxProgressionWorkflow - 50}%`,
                    trend: tauxProgressionWorkflow > 50 ? 'up' : 'down',
                    icon: 'TrendingUp',
                    color: 'text-purple-600'
                }
            ];
            break;
            
        case 'governance':
            metrics = [
                {
                    label: 'Documents actifs',
                    value: documentsApprouves.toString(),
                    change: documentsApprouves > 0 ? `+${documentsApprouves}` : '0',
                    trend: documentsApprouves > 0 ? 'up' : 'stable',
                    icon: 'BookOpen',
                    color: 'text-green-600'
                },
                {
                    label: 'En révision',
                    value: documentsEnRevision.toString(),
                    change: documentsEnRevision > 0 ? `+${documentsEnRevision}` : '0',
                    trend: documentsEnRevision > 0 ? 'up' : 'stable',
                    icon: 'Edit',
                    color: 'text-blue-600'
                },
                {
                    label: 'Workflows actifs',
                    value: activeWorkflowItems.toString(),
                    change: activeWorkflowItems > 0 ? `+${activeWorkflowItems}` : '0',
                    trend: activeWorkflowItems > 0 ? 'up' : 'stable',
                    icon: 'GitBranch',
                    color: 'text-amber-600'
                },
                {
                    label: 'Taux de conformité',
                    value: `${tauxApprobation}%`,
                    change: tauxApprobation > 50 ? `+${tauxApprobation - 50}%` : `${tauxApprobation - 50}%`,
                    trend: tauxApprobation > 50 ? 'up' : 'down',
                    icon: 'CheckCircle',
                    color: 'text-purple-600'
                }
            ];
            break;
            
        case 'strategic':
            metrics = [
                {
                    label: 'Documents stratégiques',
                    value: totalDocuments.toString(),
                    change: totalDocuments > 0 ? `+${totalDocuments}` : '0',
                    trend: totalDocuments > 0 ? 'up' : 'stable',
                    icon: 'Target',
                    color: 'text-purple-600'
                },
                {
                    label: 'Progression',
                    value: `${tauxProgressionWorkflow}%`,
                    change: tauxProgressionWorkflow > 50 ? `+${tauxProgressionWorkflow - 50}%` : `${tauxProgressionWorkflow - 50}%`,
                    trend: tauxProgressionWorkflow > 50 ? 'up' : 'down',
                    icon: 'TrendingUp',
                    color: 'text-green-600'
                },
                {
                    label: 'Actions en cours',
                    value: activeWorkflowItems.toString(),
                    change: activeWorkflowItems > 0 ? `+${activeWorkflowItems}` : '0',
                    trend: activeWorkflowItems > 0 ? 'up' : 'stable',
                    icon: 'Briefcase',
                    color: 'text-blue-600'
                },
                {
                    label: 'Taux d\'approbation',
                    value: `${tauxApprobation}%`,
                    change: tauxApprobation > 50 ? `+${tauxApprobation - 50}%` : `${tauxApprobation - 50}%`,
                    trend: tauxApprobation > 50 ? 'up' : 'down',
                    icon: 'Flag',
                    color: 'text-amber-600'
                }
            ];
            break;
            
        case 'board':
            metrics = [
                {
                    label: 'Décisions prises',
                    value: documentsApprouves.toString(),
                    change: documentsApprouves > 0 ? `+${documentsApprouves}` : '0',
                    trend: documentsApprouves > 0 ? 'up' : 'stable',
                    icon: 'Gavel',
                    color: 'text-amber-600'
                },
                {
                    label: 'En attente',
                    value: pendingWorkflowItems.toString(),
                    change: pendingWorkflowItems > 0 ? `+${pendingWorkflowItems}` : '0',
                    trend: pendingWorkflowItems > 0 ? 'up' : 'stable',
                    icon: 'Clock',
                    color: 'text-blue-600'
                },
                {
                    label: 'Résolutions',
                    value: completedWorkflowItems.toString(),
                    change: completedWorkflowItems > 0 ? `+${completedWorkflowItems}` : '0',
                    trend: completedWorkflowItems > 0 ? 'up' : 'stable',
                    icon: 'FileCheck',
                    color: 'text-green-600'
                },
                {
                    label: 'Taux de participation',
                    value: `${tauxProgressionWorkflow}%`,
                    change: tauxProgressionWorkflow > 50 ? `+${tauxProgressionWorkflow - 50}%` : `${tauxProgressionWorkflow - 50}%`,
                    trend: tauxProgressionWorkflow > 50 ? 'up' : 'down',
                    icon: 'Users',
                    color: 'text-purple-600'
                }
            ];
            break;
            
        default:
            // Métriques par défaut (audit)
            metrics = [
                {
                    label: 'Documents en révision',
                    value: documentsEnRevision.toString(),
                    change: documentsEnRevision > 0 ? `+${documentsEnRevision}` : '0',
                    trend: documentsEnRevision > 0 ? 'up' : 'stable',
                    icon: 'FileText',
                    color: 'text-blue-600'
                },
                {
                    label: 'Taux d\'approbation',
                    value: `${tauxApprobation}%`,
                    change: tauxApprobation > 50 ? `+${tauxApprobation - 50}%` : `${tauxApprobation - 50}%`,
                    trend: tauxApprobation > 50 ? 'up' : 'down',
                    icon: 'Shield',
                    color: 'text-green-600'
                },
                {
                    label: 'Actions workflow',
                    value: totalWorkflowItems.toString(),
                    change: totalWorkflowItems > 0 ? `+${totalWorkflowItems}` : '0',
                    trend: totalWorkflowItems > 0 ? 'up' : 'stable',
                    icon: 'CheckSquare',
                    color: 'text-amber-600'
                },
                {
                    label: 'Progression workflow',
                    value: `${tauxProgressionWorkflow}%`,
                    change: tauxProgressionWorkflow > 50 ? `+${tauxProgressionWorkflow - 50}%` : `${tauxProgressionWorkflow - 50}%`,
                    trend: tauxProgressionWorkflow > 50 ? 'up' : 'down',
                    icon: 'TrendingUp',
                    color: 'text-purple-600'
                }
            ];
    }
    
    console.log('Métriques calculées:', metrics);
    console.log('=== FIN CALCUL DES MÉTRIQUES ===');
    
    return metrics;
}

// Fonction pour rafraîchir les statistiques quand les données changent
function refreshMetrics() {
    console.log('=== RAFRAÎCHISSEMENT DES MÉTRIQUES ===');
    if (typeof selectedCommittee !== 'undefined') {
        loadOverviewContent(selectedCommittee);
    }
}

// Fonction pour rafraîchir les données de workflow
function refreshWorkflowData() {
    console.log('=== REFRESH WORKFLOW DATA ===');
    if (activeTab === 'workflow') {
        loadWorkflowContent(selectedCommittee);
    }
    loadCommitteeWorkflowOverview(selectedCommittee);
}

// Fonction pour obtenir les icônes des métriques
function getMetricIcon(iconName) {
    const icons = {
        'FileText': 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
        'AlertTriangle': 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z',
        'Shield': 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
        'CheckSquare': 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
        'BookOpen': 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
        'Edit': 'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z',
        'CheckCircle': 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
        'GitBranch': 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z',
        'Target': 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
        'TrendingUp': 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6',
        'Briefcase': 'M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H8a2 2 0 01-2-2V8a2 2 0 012-2V6',
        'Flag': 'M3 21l18 0M9 21V9M15 21V15M3 7l6 0M15 7l6 0',
        'BarChart3': 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
        'FileCheck': 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
        'Gavel': 'M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4',
        'CheckCircle': 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
        'Crown': 'M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z'
    };
    
    return icons[iconName] || icons['FileText'];
}

// Fonction pour charger les documents dans la vue d'ensemble (exactement comme React)
function loadCommitteeDocumentsOverview(committee) {
    console.log('=== DÉBUT loadCommitteeDocumentsOverview ===');
    console.log('Committee:', committee);
    
    const container = document.getElementById('committee-documents-overview');
    if (!container) {
        console.error('Container committee-documents-overview non trouvé');
        return;
    }
    
    const documentCategories = getDocumentCategoriesExact(committee);
    const recentDocuments = getRecentDocumentsExact(committee);
    
    console.log('documentCategories:', documentCategories);
    console.log('recentDocuments:', recentDocuments);
    console.log('Nombre de documents récents:', recentDocuments.length);
    
    const categoriesHTML = documentCategories.map(category => `
        <div class="bg-white p-4 rounded-lg border border-gray-200 hover:shadow-md transition-shadow duration-200 cursor-pointer" onclick="viewDocumentCategory('${category.name}')">
            <div class="flex items-center justify-between mb-3">
                <div class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 ${category.color}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${getDocumentIcon(category.icon)}"></path>
                    </svg>
                </div>
                <span class="text-lg font-bold text-gray-900">${category.count}</span>
            </div>
            <p class="font-medium text-sm text-gray-900">${category.name}</p>
        </div>
    `).join('');
    
    const documentsHTML = recentDocuments.map(doc => `
        <div class="flex items-center space-x-4 p-4 hover:bg-gray-50 transition-colors duration-200">
            <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${getFileIcon(doc.type)}"></path>
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center space-x-2 mb-1">
                    <p class="font-medium text-sm text-gray-900 truncate">${doc.name}</p>
                    <span class="px-2 py-1 rounded-full text-xs font-medium ${getStatusColorExact(doc.status)}">${doc.status}</span>
                </div>
                <div class="flex items-center space-x-4 text-xs text-gray-500">
                    <span>${doc.size}</span>
                    <span>par ${doc.author}</span>
                    <span>${formatDateExact(doc.modified)}</span>
                </div>
            </div>
            <div class="flex items-center space-x-2">
                <button class="p-1 text-gray-400 hover:text-gray-600" onclick="downloadDocument(${doc.id})" title="Télécharger">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </button>
                <button class="p-1 text-gray-400 hover:text-gray-600" onclick="previewDocument(${doc.id})" title="Aperçu">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                </button>
                <button class="p-1 text-gray-400 hover:text-gray-600" onclick="showDocumentMenu(${doc.id})" title="Plus d'options">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                    </svg>
                </button>
            </div>
        </div>
    `).join('');
    
    console.log('documentsHTML généré:', documentsHTML.length, 'caractères');
    
    container.innerHTML = `
        <div class="space-y-6">
            <div>
                <h2 class="text-xl font-semibold text-gray-900 mb-2">Documents du Comité</h2>
                <p class="text-sm text-gray-500">Gestion centralisée des documents de gouvernance</p>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                ${categoriesHTML}
            </div>
            
            <div class="bg-white rounded-xl border border-gray-200">
                <div class="p-6 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900">Documents Récents</h3>
                        <button class="text-sm text-blue-600 hover:text-blue-700 font-medium" onclick="addNewDocument()">Ajouter Document</button>
                    </div>
                </div>
                <div class="divide-y divide-gray-200">
                    ${documentsHTML}
                </div>
                <div class="p-4 border-t border-gray-200">
                    <button class="w-full text-sm text-gray-600 hover:text-gray-800 font-medium" onclick="viewAllDocuments()">Voir tous les documents</button>
                </div>
            </div>
        </div>
    `;
    
    console.log('=== FIN loadCommitteeDocumentsOverview ===');
}

// Fonction pour obtenir les vraies catégories de documents basées sur les données réelles
function getDocumentCategoriesExact(committee) {
    console.log('=== CALCUL DES VRAIES CATÉGORIES DE DOCUMENTS ===');
    console.log('Comité:', committee);
    console.log('documentData:', documentData);
    
    // Filtrer les documents par comité
    const committeeDocuments = documentData.filter(doc => doc.category === committee);
    console.log('Documents du comité:', committeeDocuments);
    
    // Définir les catégories selon le comité
    let categories = [];
    
    switch (committee) {
        case 'audit':
            // Compter les vrais documents par type
            const auditRapports = committeeDocuments.filter(doc => 
                doc.name.toLowerCase().includes('rapport') || 
                doc.name.toLowerCase().includes('audit')
            ).length;
            const auditRisques = committeeDocuments.filter(doc => 
                doc.name.toLowerCase().includes('risque') || 
                doc.name.toLowerCase().includes('matrice')
            ).length;
            const auditReglementaires = committeeDocuments.filter(doc => 
                doc.name.toLowerCase().includes('réglementaire') || 
                doc.name.toLowerCase().includes('conformité')
            ).length;
            const auditCorrectives = committeeDocuments.filter(doc => 
                doc.name.toLowerCase().includes('corrective') || 
                doc.name.toLowerCase().includes('action')
            ).length;
            
            categories = [
                { name: 'Rapports d\'audit', count: auditRapports, icon: 'FileText', color: 'text-blue-600' },
                { name: 'Matrices de risques', count: auditRisques, icon: 'AlertTriangle', color: 'text-red-600' },
                { name: 'Documents réglementaires', count: auditReglementaires, icon: 'Shield', color: 'text-green-600' },
                { name: 'Actions correctives', count: auditCorrectives, icon: 'CheckSquare', color: 'text-amber-600' }
            ];
            break;
            
        case 'governance':
            // Compter les vrais documents par type
            const governancePolitiques = committeeDocuments.filter(doc => 
                doc.name.toLowerCase().includes('politique') || 
                doc.name.toLowerCase().includes('sécurité')
            ).length;
            const governanceProcedures = committeeDocuments.filter(doc => 
                doc.name.toLowerCase().includes('procédure') || 
                doc.name.toLowerCase().includes('contrôle')
            ).length;
            const governanceWorkflows = committeeDocuments.filter(doc => 
                doc.name.toLowerCase().includes('workflow') || 
                doc.name.toLowerCase().includes('processus')
            ).length;
            const governanceCommunications = committeeDocuments.filter(doc => 
                doc.name.toLowerCase().includes('communication') || 
                doc.name.toLowerCase().includes('diffusion')
            ).length;
            
            categories = [
                { name: 'Politiques', count: governancePolitiques, icon: 'BookOpen', color: 'text-green-600' },
                { name: 'Procédures', count: governanceProcedures, icon: 'List', color: 'text-blue-600' },
                { name: 'Workflows', count: governanceWorkflows, icon: 'GitBranch', color: 'text-purple-600' },
                { name: 'Communications', count: governanceCommunications, icon: 'MessageSquare', color: 'text-amber-600' }
            ];
            break;
            
        case 'strategic':
            // Compter les vrais documents par type
            const strategicPlans = committeeDocuments.filter(doc => 
                doc.name.toLowerCase().includes('plan') || 
                doc.name.toLowerCase().includes('stratégique')
            ).length;
            const strategicTimelines = committeeDocuments.filter(doc => 
                doc.name.toLowerCase().includes('timeline') || 
                doc.name.toLowerCase().includes('calendrier')
            ).length;
            const strategicObjectifs = committeeDocuments.filter(doc => 
                doc.name.toLowerCase().includes('objectif') || 
                doc.name.toLowerCase().includes('cible')
            ).length;
            const strategicAnalyses = committeeDocuments.filter(doc => 
                doc.name.toLowerCase().includes('analyse') || 
                doc.name.toLowerCase().includes('étude')
            ).length;
            
            categories = [
                { name: 'Plans stratégiques', count: strategicPlans, icon: 'Target', color: 'text-purple-600' },
                { name: 'Timelines', count: strategicTimelines, icon: 'Calendar', color: 'text-blue-600' },
                { name: 'Objectifs', count: strategicObjectifs, icon: 'Flag', color: 'text-green-600' },
                { name: 'Analyses', count: strategicAnalyses, icon: 'BarChart3', color: 'text-amber-600' }
            ];
            break;
            
        case 'board':
            // Compter les vrais documents par type
            const boardResumes = committeeDocuments.filter(doc => 
                doc.name.toLowerCase().includes('résumé') || 
                doc.name.toLowerCase().includes('exécutif')
            ).length;
            const boardDecisions = committeeDocuments.filter(doc => 
                doc.name.toLowerCase().includes('décision') || 
                doc.name.toLowerCase().includes('conseil')
            ).length;
            const boardResolutions = committeeDocuments.filter(doc => 
                doc.name.toLowerCase().includes('résolution') || 
                doc.name.toLowerCase().includes('administration')
            ).length;
            const boardGouvernance = committeeDocuments.filter(doc => 
                doc.name.toLowerCase().includes('gouvernance') || 
                doc.name.toLowerCase().includes('directive')
            ).length;
            
            categories = [
                { name: 'Résumés exécutifs', count: boardResumes, icon: 'FileCheck', color: 'text-amber-600' },
                { name: 'Décisions', count: boardDecisions, icon: 'Gavel', color: 'text-blue-600' },
                { name: 'Résolutions', count: boardResolutions, icon: 'CheckCircle', color: 'text-green-600' },
                { name: 'Gouvernance', count: boardGouvernance, icon: 'Crown', color: 'text-purple-600' }
            ];
            break;
            
        default:
            // Catégories par défaut pour audit
            const defaultRapports = committeeDocuments.filter(doc => 
                doc.name.toLowerCase().includes('rapport') || 
                doc.name.toLowerCase().includes('audit')
            ).length;
            const defaultRisques = committeeDocuments.filter(doc => 
                doc.name.toLowerCase().includes('risque') || 
                doc.name.toLowerCase().includes('matrice')
            ).length;
            const defaultReglementaires = committeeDocuments.filter(doc => 
                doc.name.toLowerCase().includes('réglementaire') || 
                doc.name.toLowerCase().includes('conformité')
            ).length;
            const defaultCorrectives = committeeDocuments.filter(doc => 
                doc.name.toLowerCase().includes('corrective') || 
                doc.name.toLowerCase().includes('action')
            ).length;
            
            categories = [
                { name: 'Rapports d\'audit', count: defaultRapports, icon: 'FileText', color: 'text-blue-600' },
                { name: 'Matrices de risques', count: defaultRisques, icon: 'AlertTriangle', color: 'text-red-600' },
                { name: 'Documents réglementaires', count: defaultReglementaires, icon: 'Shield', color: 'text-green-600' },
                { name: 'Actions correctives', count: defaultCorrectives, icon: 'CheckSquare', color: 'text-amber-600' }
            ];
    }
    
    console.log('Catégories calculées:', categories);
    console.log('=== FIN CALCUL DES CATÉGORIES ===');
    
    return categories;
}

// Fonction pour obtenir les documents récents exacts du comité sélectionné
function getRecentDocumentsExact(committee) {
    console.log('=== OBTENTION DES DOCUMENTS RÉCENTS ===');
    console.log('Comité:', committee);
    console.log('documentData:', documentData);
    
    // Filtrer les documents par comité et trier par date de modification
    const committeeDocuments = documentData
        .filter(doc => doc.category === committee)
        .sort((a, b) => new Date(b.modified) - new Date(a.modified))
        .slice(0, 5); // Limiter à 5 documents les plus récents
    
    console.log('Documents récents du comité:', committeeDocuments);
    console.log('=== FIN OBTENTION DES DOCUMENTS RÉCENTS ===');
    
    return committeeDocuments;
}

// Fonction pour formater la date exactement comme React
function formatDateExact(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('fr-FR', {
        day: 'numeric',
        month: 'short',
        hour: '2-digit',
        minute: '2-digit'
    });
}

// Fonction pour obtenir les couleurs de statut exactes de React
function getStatusColorExact(status) {
    switch (status) {
        case 'Approuvé': return 'bg-green-100 text-green-800';
        case 'En révision': return 'bg-yellow-100 text-yellow-800';
        case 'Brouillon': return 'bg-gray-100 text-gray-800';
        default: return 'bg-gray-100 text-gray-800';
    }
}

// Fonction pour obtenir les icônes de fichiers
function getFileIcon(type) {
    switch (type) {
        case 'PDF': return 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z';
        case 'DOCX': return 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z';
        case 'PPTX': return 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z';
        case 'XLSX': return 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z';
        default: return 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z';
    }
}

// Fonction pour obtenir les icônes de documents
function getDocumentIcon(iconName) {
    const icons = {
        'FileText': 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
        'AlertTriangle': 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z',
        'Shield': 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
        'CheckSquare': 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
        'BookOpen': 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
        'List': 'M4 6h16M4 10h16M4 14h16M4 18h16',
        'GitBranch': 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z',
        'MessageSquare': 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z',
        'Target': 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
        'Calendar': 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
        'Flag': 'M3 21l18 0M9 21V9M15 21V15M3 7l6 0M15 7l6 0',
        'BarChart3': 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
        'FileCheck': 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
        'Gavel': 'M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4',
        'CheckCircle': 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
        'Crown': 'M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z'
    };
    
    return icons[iconName] || icons['FileText'];
}

// Fonction pour charger le workflow dans la vue d'ensemble (exactement comme React)
function loadCommitteeWorkflowOverview(committee) {
    console.log('Loading workflow overview for committee:', committee);
    const container = document.getElementById('committee-workflow-overview');
    if (!container) {
        console.error('Container committee-workflow-overview not found');
        return;
    }
    
    const workflowData = getWorkflowDataExact(committee);
    console.log('Workflow data:', workflowData);
    console.log('Active stage:', activeStage);
    
    // Données des éléments de travail dynamiques (comme dans l'onglet workflow)
    const stageItems = [
        {
            id: 1,
            title: 'Révision Politique Sécurité',
            assignee: 'Marie Dubois',
            priority: 'high',
            dueDate: '2025-07-25'
        },
        {
            id: 2,
            title: 'Analyse Impact Réglementaire',
            assignee: 'Jean Martin',
            priority: 'medium',
            dueDate: '2025-07-28'
        },
        {
            id: 3,
            title: 'Validation Procédures',
            assignee: 'Sophie Laurent',
            priority: 'low',
            dueDate: '2025-07-30'
        }
    ]; 
    
    const stagesHTML = workflowData.stages.map((stage, index) => `
        <div class="flex flex-col items-center space-y-2 flex-1">
            <div class="flex items-center w-full">
                <div class="w-10 h-10 rounded-full flex items-center justify-center cursor-pointer transition-all duration-200 hover:scale-105 shadow-sm workflow-stage ${index === activeStage ? 'workflow-stage-active' : ''}" style="${stage.status === 'completed' ? 'background-color: #059669; color: white;' : stage.status === 'active' ? 'background-color: #1E3A8A; color: white;' : 'background-color: #F1F5F9; color: #64748B;'}" onclick="setActiveStage(${index})">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${getStageStatusIconExact(stage.status)}"></path>
                    </svg>
                </div>
                                 ${index < workflowData.stages.length - 1 ? `<div class="flex-1 h-1 mx-2 transition-colors duration-300" style="background-color: ${stage.status === 'completed' ? '#059669' : '#E2E8F0'};"></div>` : ''}
            </div>
            <div class="text-center">
                <p class="font-medium text-sm text-gray-900">${stage.name}</p>
                <p class="text-xs text-gray-500">${stage.items} éléments</p>
            </div>
        </div>
    `).join('');
    
    // Obtenir les éléments de l'étape active
    const activeStageName = workflowData.stages[activeStage]?.name || 'Planification';
    const activeStageItems = getStageItemsForStage(activeStageName, committee);
    
    const itemsHTML = activeStageItems.map(item => `
        <div class="flex items-center justify-between p-3 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors duration-200 shadow-sm workflow-item">
            <div class="flex items-center space-x-3">
                <div class="w-2 h-2 rounded-full bg-blue-500 shadow-sm"></div>
                <div>
                    <p class="font-medium text-sm text-gray-900">${item.title}</p>
                    <p class="text-xs text-gray-500">Assigné à ${item.assignee}</p>
                </div>
            </div>
            <div class="flex items-center space-x-3">
                <span class="px-2 py-1 rounded text-xs font-medium priority-badge ${getPriorityColorExact(item.priority)}">${item.priority}</span>
                <span class="text-xs text-gray-500 font-mono">${new Date(item.dueDate).toLocaleDateString('fr-FR')}</span>
                <button class="p-1 text-gray-400 hover:text-gray-600 transition-colors duration-200" onclick="showWorkflowItemMenu(${item.id})" title="Plus d'options">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                    </svg>
                </button>
            </div>
        </div>
    `).join('');
    
    container.innerHTML = `
        <div class="space-y-6">
            <!-- Workflow Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-semibold text-xl text-gray-900">
                        ${workflowData.title}
                    </h2>
                    <p class="text-sm text-gray-500">
                        Suivi des étapes et processus du comité
                    </p>
                </div>
                <button class="px-3 py-1.5 text-sm border border-gray-300 rounded-lg hover:bg-gray-50 transition flex items-center space-x-2 shadow-sm" onclick="configureWorkflow()">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <span>Configurer</span>
                </button>
            </div>

            <!-- Workflow Stages -->
            <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">
                <div class="flex items-center justify-between mb-6">
                    ${stagesHTML}
                </div>
                
                <!-- Active Stage Details -->
                <div class="border-t border-gray-200 pt-6">
                    <div class="flex items-center space-x-3 mb-4">
                        ${workflowData.stages[activeStage] ? `
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center shadow-sm" style="${workflowData.stages[activeStage].status === 'completed' ? 'background-color: #059669; color: white;' : workflowData.stages[activeStage].status === 'active' ? 'background-color: #1E3A8A; color: white;' : 'background-color: #F1F5F9; color: #64748B;'}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${getWorkflowStageIcon(workflowData.stages[activeStage].icon)}"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-lg text-gray-900">${workflowData.stages[activeStage].name}</h3>
                            <p class="text-sm text-gray-500">${workflowData.stages[activeStage].description}</p>
                        </div>
                        ` : `<p class="text-red-500">Erreur: Étape de workflow non trouvée.</p>`}
                    </div>
                    
                    <!-- Stage Items -->
                    <div class="space-y-3">
                        ${itemsHTML}
                    </div>
                    
                    <div class="mt-4 flex justify-end">
                        <button class="px-3 py-1.5 text-sm border border-gray-300 rounded-lg hover:bg-gray-50 transition flex items-center space-x-2 shadow-sm" onclick="addWorkflowItem()">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            <span>Ajouter Élément</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
}

// Fonction pour obtenir les données de workflow exactes de React avec données dynamiques
function getWorkflowDataExact(committee) {
    const baseWorkflow = workflowData[selectedCommittee] || workflowData.audit;
    
    // Calculer les vraies données pour chaque étape
    const dynamicStages = baseWorkflow.stages.map(stage => {
        const stageItems = getStageItemsForStage(stage.name, committee);
        const completedItems = stageItems.filter(item => item.status === 'completed').length;
        const totalItems = stageItems.length;
        
        // Respecter TOUS les statuts manuels définis dans la configuration
        // Ne recalculer automatiquement que si le statut n'a jamais été modifié
        let status = stage.status; // Garder le statut manuel par défaut
        
        // Vérifier si le statut a été modifié manuellement
        // Si c'est le statut par défaut initial, on peut le recalculer
        const isDefaultStatus = !stage.hasBeenModified; // Nouvelle propriété pour tracker les modifications
        
        if (isDefaultStatus && totalItems > 0) {
            if (completedItems === totalItems) {
                status = 'completed';
            } else if (completedItems > 0) {
                status = 'active';
            }
            // Sinon reste 'pending'
        }
        // Sinon respecter le statut manuel
        
        return {
            ...stage,
            items: totalItems,
            completedItems: completedItems,
            status: status
        };
    });
    
    return {
        ...baseWorkflow,
        stages: dynamicStages
    };
}

// Fonction pour obtenir les éléments d'étape exacts de React avec données dynamiques
function getStageItemsExact() {
    return getStageItemsForStage('all', selectedCommittee);
}

// Fonction pour obtenir les éléments d'une étape spécifique avec données dynamiques
function getStageItemsForStage(stageName, committee) {
    const committeeDocuments = documentData.filter(doc => doc.category === committee);
    const baseItems = [];
    
    // Générer des éléments basés sur les documents du comité
    committeeDocuments.forEach((doc, index) => {
        const stageMapping = {
            'Planification': ['planification', 'plan', 'objectif', 'périmètre'],
            'Collecte': ['collecte', 'document', 'preuve', 'évidence'],
            'Analyse': ['analyse', 'évaluation', 'risque', 'conformité'],
            'Rapport': ['rapport', 'conclusion', 'validation', 'final'],
            'Proposition': ['proposition', 'nouveau', 'politique'],
            'Révision': ['révision', 'examen', 'review'],
            'Approbation': ['approbation', 'validation', 'approval'],
            'Publication': ['publication', 'diffusion', 'application'],
            'Vision': ['vision', 'orientation', 'long terme'],
            'Objectifs': ['objectif', 'cible', 'mesurable'],
            'Exécution': ['exécution', 'mise en œuvre', 'initiative'],
            'Suivi': ['suivi', 'monitoring', 'ajustement']
        };
        
        // Déterminer l'étape basée sur le nom du document ou sa catégorie
        let assignedStage = 'Planification'; // étape par défaut
        for (const [stage, keywords] of Object.entries(stageMapping)) {
            if (keywords.some(keyword => 
                doc.name.toLowerCase().includes(keyword) || 
                doc.category.toLowerCase().includes(keyword) ||
                doc.status.toLowerCase().includes(keyword)
            )) {
                assignedStage = stage;
                break;
            }
        }
        
        // Si on demande une étape spécifique ou toutes les étapes
        if (stageName === 'all' || stageName === assignedStage) {
            const priorities = ['high', 'medium', 'low'];
            const assignees = ['Marie Dubois', 'Jean Martin', 'Sophie Laurent', 'Pierre Durand', 'Claire Moreau'];
            const statuses = ['pending', 'in_progress', 'completed'];
            
            baseItems.push({
                id: doc.id || index + 1,
                title: doc.name,
                assignee: assignees[index % assignees.length],
                priority: priorities[index % priorities.length],
                dueDate: doc.uploadDate || new Date(Date.now() + (index * 24 * 60 * 60 * 1000)).toISOString().split('T')[0],
                status: statuses[index % statuses.length],
                documentId: doc.id,
                stage: assignedStage
            });
        }
    });
    
    // Ajouter des éléments génériques si pas assez d'éléments
    if (baseItems.length < 3) {
        const genericItems = [
            {
                id: baseItems.length + 1,
                title: 'Révision Politique Sécurité',
                assignee: 'Marie Dubois',
                priority: 'high',
                dueDate: '2025-07-25',
                status: 'in_progress',
                stage: stageName === 'all' ? 'Planification' : stageName
            },
            {
                id: baseItems.length + 2,
                title: 'Analyse Impact Réglementaire',
                assignee: 'Jean Martin',
                priority: 'medium',
                dueDate: '2025-07-28',
                status: 'pending',
                stage: stageName === 'all' ? 'Analyse' : stageName
            },
            {
                id: baseItems.length + 3,
                title: 'Validation Procédures',
                assignee: 'Sophie Laurent',
                priority: 'low',
                dueDate: '2025-07-30',
                status: 'completed',
                stage: stageName === 'all' ? 'Rapport' : stageName
            }
        ];
        
        baseItems.push(...genericItems.slice(0, 3 - baseItems.length));
    }
    
    return baseItems;
}

// Fonction pour obtenir les couleurs de statut d'étape exactes de React
function getStageStatusColorExact(status) {
    switch (status) {
        case 'completed': return 'bg-emerald-600 text-white'; // #059669 - success
        case 'active': return 'bg-blue-800 text-white'; // #1E3A8A - primary
        case 'pending': return 'bg-slate-100 text-slate-500'; // #F1F5F9 - muted
        default: return 'bg-slate-100 text-slate-500';
    }
}

// Fonction pour obtenir les icônes de statut d'étape exactes de React
function getStageStatusIconExact(status) {
    switch (status) {
        case 'completed': return 'M5 13l4 4L19 7';
        case 'active': return 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z';
        case 'pending': return 'M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8z';
        default: return 'M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8z';
    }
}

// Fonction pour obtenir les couleurs de priorité exactes de React
function getPriorityColorExact(priority) {
    switch (priority) {
        case 'high': return 'text-red-600';
        case 'medium': return 'text-yellow-600';
        case 'low': return 'text-green-600';
        default: return 'text-gray-600';
    }
}

// Fonction pour obtenir les icônes des étapes de workflow
function getWorkflowStageIcon(iconName) {
    const icons = {
        'Target': 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
        'FolderOpen': 'M20 6h-8l-2-2H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zm0 12H4V8h16v10z',
        'Search': 'M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z',
        'FileText': 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
        'Edit': 'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z',
        'Eye': 'M15 12a3 3 0 11-6 0 3 3 0 016 0z',
        'Send': 'M12 19l9 2-9-18-9 18 9-2zm0 0v-8',
        'Play': 'M14.828 14.828a4 4 0 01-5.656 0M9 10h1m4 0h1m-6 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        'BarChart3': 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
        'FileSearch': 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
        'MessageSquare': 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z',
        'Gavel': 'M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4',
        'CheckSquare': 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'
    };
    
    return icons[iconName] || icons['Target'];
}

// Fonction pour changer l'étape active (pour l'interactivité)
function setActiveStage(stageIndex) {
    // Mettre à jour la variable globale activeStage
    activeStage = stageIndex;
    console.log('Active stage changed to:', stageIndex);
    
    // Recharger le contenu du workflow dans la vue d'ensemble
    loadCommitteeWorkflowOverview(selectedCommittee);
    
    // Si on est dans l'onglet workflow, recharger aussi le contenu de l'onglet
    if (activeTab === 'workflow') {
        loadWorkflowContent(selectedCommittee);
    }
}

// Initialisation
document.addEventListener('DOMContentLoaded', function() {
    // Charger les données depuis localStorage
    loadDocumentsFromStorage();
    loadWorkflowFromStorage();
    loadMembersFromStorage();
    
    // Initialiser le header avec le comité par défaut
    updateCommitteeHeader();
    
    // Initialiser la sélection dans le dropdown
    updateDropdownSelection(selectedCommittee);
    
    // Mettre à jour les icônes du dropdown
    updateDropdownIcons();
    
    // Charger le contenu de l'onglet actif
    loadTabContent();
});

// Close dropdowns when clicking outside
document.addEventListener('click', function(event) {
    const notificationCenter = document.getElementById('notification-center');
    const userRoleIndicator = document.getElementById('user-role-indicator');
    const committeeSelector = document.getElementById('committee-selector');
    
    // Close notification panel
    if (notificationCenter && !notificationCenter.contains(event.target)) {
        const panel = document.getElementById('notification-panel');
        if (panel) panel.classList.add('hidden');
    }
    
    // Close user menu
    if (userRoleIndicator && !userRoleIndicator.contains(event.target)) {
        const menu = document.getElementById('user-menu');
        if (menu) menu.classList.add('hidden');
    }
    
    // Close committee dropdown
    if (committeeSelector && !committeeSelector.contains(event.target)) {
        const dropdown = document.getElementById('committee-dropdown');
        if (dropdown) dropdown.classList.add('hidden');
    }
});

// ===== FONCTIONS POUR LES BOUTONS DE LA VUE D'ENSEMBLE =====

// Fonctions pour l'onglet Documents
function setDocumentsViewMode(mode) {
    console.log('Changing view mode to:', mode);
    window.documentsViewMode = mode;
    
    // Mettre à jour l'apparence des boutons
    const gridButton = document.querySelector('button[onclick="setDocumentsViewMode(\'grid\')"]');
    const listButton = document.querySelector('button[onclick="setDocumentsViewMode(\'list\')"]');
    
    if (gridButton && listButton) {
        // Réinitialiser les classes
        gridButton.className = 'px-3 py-1.5 rounded-md text-sm font-medium transition-colors';
        listButton.className = 'px-3 py-1.5 rounded-md text-sm font-medium transition-colors';
        
        // Appliquer les classes actives
        if (mode === 'grid') {
            gridButton.className += ' bg-white text-gray-900 shadow-sm';
            listButton.className += ' text-gray-600 hover:text-gray-900';
        } else {
            listButton.className += ' bg-white text-gray-900 shadow-sm';
            gridButton.className += ' text-gray-600 hover:text-gray-900';
        }
    }
    
    // Recharger le contenu des documents
    loadDocumentsContent(selectedCommittee);
}

function setDocumentsSortBy(sortBy) {
    console.log('Changing sort by to:', sortBy);
    window.documentsSortBy = sortBy;
    
    // Mettre à jour le select
    const sortSelect = document.querySelector('select[onchange="setDocumentsSortBy(this.value)"]');
    if (sortSelect) {
        sortSelect.value = sortBy;
    }
    
    // Trier les documents selon le critère sélectionné
    const sortedDocuments = [...documentData].sort((a, b) => {
        switch (sortBy) {
            case 'name':
                return a.name.localeCompare(b.name);
            case 'size':
                return parseFloat(a.size) - parseFloat(b.size);
            case 'author':
                return a.author.localeCompare(b.author);
            case 'recent':
            default:
                return new Date(b.modified) - new Date(a.modified);
        }
    });
    
    // Mettre à jour l'affichage avec les documents triés
    updateDocumentsDisplay(sortedDocuments);
}

// Fonctions pour les documents
function viewDocumentCategory(categoryName) {
    console.log('Viewing document category:', categoryName);
    // Basculer vers l'onglet Documents et filtrer par catégorie
    switchTab('documents');
    // Ici on pourrait ajouter un filtre pour la catégorie sélectionnée
    alert(`Affichage de la catégorie: ${categoryName}`);
}

function downloadDocument(documentId, event) {
    console.log('Downloading document:', documentId);
    
    // Trouver le document
    const docItem = documentData.find(doc => doc.id === documentId);
    if (!docItem) {
        alert('Document non trouvé');
        return;
    }
    
    // Simuler un téléchargement avec feedback visuel
    const downloadButton = event ? event.target.closest('button') : null;
    let originalContent = '';
    if (downloadButton) {
        originalContent = downloadButton.innerHTML;
        
        // Changer le contenu du bouton pour montrer le téléchargement
        downloadButton.innerHTML = `
            <svg class="w-4 h-4 mr-2 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
            </svg>
            Téléchargement...
        `;
        downloadButton.disabled = true;
    } else {
        // Si pas de bouton, afficher un message de chargement
        console.log('Téléchargement en cours...');
    }
    
    // Simuler le temps de téléchargement
    setTimeout(() => {
        // Utiliser le vrai contenu du fichier si disponible
        if (docItem.fileContent) {
            console.log('Utilisation du vrai contenu du fichier');
            
            // Créer un lien de téléchargement avec le vrai contenu
            const link = document.createElement('a');
            link.href = docItem.fileContent; // Utiliser directement le contenu base64
            link.download = docItem.originalFileName || docItem.name;
            link.style.display = 'none';
            
            // Déclencher le téléchargement
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            
        } else {
            console.log('Aucun contenu de fichier trouvé, utilisation du contenu simulé');
            
            // Fallback: créer un contenu simulé si le vrai contenu n'est pas disponible
            let fileContent = '';
            let mimeType = 'text/plain';
            let fileName = docItem.name;
            
            if (docItem.type === 'PDF') {
                // Contenu PDF simulé
                fileContent = `%PDF-1.4
1 0 obj
<<
/Type /Catalog
/Pages 2 0 R
>>
endobj

2 0 obj
<<
/Type /Pages
/Kids [3 0 R]
/Count 1
>>
endobj

3 0 obj
<<
/Type /Page
/Parent 2 0 R
/MediaBox [0 0 612 792]
/Contents 4 0 R
>>
endobj

4 0 obj
<<
/Length 44
>>
stream
BT
/F1 12 Tf
72 720 Td
(${docItem.name}) Tj
ET
endstream
endobj

xref
0 5
0000000000 65535 f 
0000000009 00000 n 
0000000058 00000 n 
0000000115 00000 n 
0000000204 00000 n 
trailer
<<
/Size 5
/Root 1 0 R
>>
startxref
297
%%EOF`;
                mimeType = 'application/pdf';
            } else {
                // Contenu texte par défaut
                fileContent = `Document: ${docItem.name}
Auteur: ${docItem.author}
Date de modification: ${new Date(docItem.modified).toLocaleDateString('fr-FR')}
Statut: ${docItem.status}
Taille: ${docItem.size}

CONTENU DU DOCUMENT

Ceci est le contenu simulé du document "${docItem.name}".

Informations complètes:
- Titre: ${docItem.name}
- Type: ${docItem.type}
- Auteur: ${docItem.author}
- Date de création: ${new Date(docItem.modified).toLocaleDateString('fr-FR')}
- Statut: ${docItem.status}
- Taille: ${docItem.size}
- Description: ${docItem.description || 'Aucune description disponible'}
- Catégorie: ${docItem.category || 'Non spécifiée'}
- Priorité: ${docItem.priority || 'Non spécifiée'}

Ce document a été généré automatiquement par le système de gestion documentaire de l'ANEP.`;
            }
            
            // Créer un lien de téléchargement temporaire
            const link = document.createElement('a');
            link.href = `data:${mimeType};charset=utf-8,${encodeURIComponent(fileContent)}`;
            link.download = fileName;
            link.style.display = 'none';
            
            // Déclencher le téléchargement
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }
        
        // Restaurer le bouton si disponible
        if (downloadButton && originalContent) {
            downloadButton.innerHTML = originalContent;
            downloadButton.disabled = false;
        }
        
        // Notification de succès
        console.log(`Document ${docItem.name} téléchargé avec succès`);
        
        // Afficher une notification de succès
        const notification = document.createElement('div');
        notification.className = 'fixed top-4 right-4 bg-green-500 text-white px-4 py-2 rounded-lg shadow-lg z-50';
        notification.innerHTML = `
            <div class="flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                <span>Téléchargement terminé</span>
            </div>
        `;
        document.body.appendChild(notification);
        
        // Supprimer la notification après 3 secondes
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 3000);
        
    }, 1000); // Simuler 1 seconde de téléchargement
}

function previewDocument(documentId) {
    console.log('Previewing document:', documentId);
    
    // Trouver le document
    const docItem = documentData.find(doc => doc.id === documentId);
    if (!docItem) {
        alert('Document non trouvé');
        return;
    }
    
    // Créer et afficher la modal d'aperçu
    const modalHTML = `
        <div id="document-preview-modal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
            <div class="bg-white rounded-lg shadow-xl w-full max-w-4xl mx-4 max-h-[90vh] overflow-y-auto">
                <!-- Header -->
                <div class="flex items-center justify-between p-6 border-b border-gray-200">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${getFileIcon(docItem.type)}"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-semibold text-gray-800">${docItem.name}</h2>
                            <p class="text-sm text-gray-500">Aperçu du document</p>
                        </div>
                    </div>
                    <button onclick="closeDocumentPreviewModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <!-- Document Info -->
                <div class="p-6 border-b border-gray-200">
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                        <div>
                            <p class="text-gray-500 font-medium">Type</p>
                            <p class="text-gray-900">${docItem.type}</p>
                        </div>
                        <div>
                            <p class="text-gray-500 font-medium">Taille</p>
                            <p class="text-gray-900">${docItem.size}</p>
                        </div>
                        <div>
                            <p class="text-gray-500 font-medium">Auteur</p>
                            <p class="text-gray-900">${docItem.author}</p>
                        </div>
                        <div>
                            <p class="text-gray-500 font-medium">Modifié le</p>
                            <p class="text-gray-900">${formatDateExact(docItem.modified)}</p>
                        </div>
                    </div>
                    <div class="mt-4">
                        <span class="px-3 py-1 rounded-full text-xs font-medium ${getStatusColorExact(docItem.status)}">
                            ${docItem.status}
                        </span>
                    </div>
                </div>

                <!-- Preview Content -->
                <div class="p-6">
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-8 text-center">
                        <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Aperçu du document</h3>
                        <p class="text-gray-500 mb-4">Le contenu du document "${docItem.name}" s'affichera ici</p>
                        <div class="flex justify-center space-x-3">
                            <button onclick="downloadDocument(${docItem.id})" class="inline-flex items-center px-4 py-2 text-sm font-medium text-blue-600 bg-blue-50 border border-blue-200 rounded-lg hover:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                Télécharger
                            </button>
                            <button onclick="editDocument(${docItem.id})" class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                                Modifier
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    // Ajouter la modal au body
    document.body.insertAdjacentHTML('beforeend', modalHTML);
}

function closeDocumentPreviewModal() {
    const modal = document.getElementById('document-preview-modal');
    if (modal) {
        modal.remove();
    }
}

function showDocumentMenu(documentId) {
    console.log('Showing document menu for:', documentId);
    
    // Trouver le document
    const docItem = documentData.find(doc => doc.id === documentId);
    if (!docItem) {
        alert('Document non trouvé');
        return;
    }
    
    // Supprimer tout menu existant
    const existingMenu = document.querySelector('.document-context-menu');
    if (existingMenu) {
        existingMenu.remove();
    }
    
    // Créer le menu contextuel
    const menuHTML = `
        <div class="document-context-menu fixed bg-white border border-gray-200 rounded-lg shadow-lg z-50 py-2 min-w-[200px]">
            <div class="px-4 py-2 border-b border-gray-100">
                <p class="text-sm font-medium text-gray-900 truncate">${docItem.name}</p>
                <p class="text-xs text-gray-500">${docItem.size} • ${docItem.author}</p>
            </div>
            
            <div class="py-1">
                <button onclick="previewDocument(${documentId}); closeDocumentMenu();" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 flex items-center">
                    <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                    Aperçu
                </button>
                
                <button onclick="downloadDocument(${documentId}); closeDocumentMenu();" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 flex items-center">
                    <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Télécharger
                </button>
                
                <button onclick="editDocument(${documentId}); closeDocumentMenu();" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 flex items-center">
                    <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    Modifier
                </button>
                
                <button onclick="shareDocument(${documentId}); closeDocumentMenu();" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 flex items-center">
                    <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"></path>
                    </svg>
                    Partager
                </button>
            </div>
            
            <div class="border-t border-gray-100 pt-1">
                <button onclick="deleteDocument(${documentId}); closeDocumentMenu();" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 flex items-center">
                    <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                    Supprimer
                </button>
            </div>
        </div>
    `;
    
    // Ajouter le menu au body
    document.body.insertAdjacentHTML('beforeend', menuHTML);
    
    // Positionner le menu près du bouton cliqué
    const menu = document.querySelector('.document-context-menu');
    const button = event.target.closest('button');
    const rect = button.getBoundingClientRect();
    
    // Calculer la position optimale
    const menuWidth = 200; // Largeur approximative du menu
    const menuHeight = 200; // Hauteur approximative du menu
    const padding = 10; // Espacement du bord
    
    let left = rect.right + 5;
    let top = rect.top;
    
    // Vérifier si le menu sort à droite
    if (left + menuWidth > window.innerWidth - padding) {
        left = rect.left - menuWidth - 5;
    }
    
    // Vérifier si le menu sort en bas
    if (top + menuHeight > window.innerHeight - padding) {
        top = window.innerHeight - menuHeight - padding;
    }
    
    // Vérifier si le menu sort en haut
    if (top < padding) {
        top = padding;
    }
    
    // Vérifier si le menu sort à gauche
    if (left < padding) {
        left = padding;
    }
    
    menu.style.left = left + 'px';
    menu.style.top = top + 'px';
    
    // Fermer le menu si on clique ailleurs
    setTimeout(() => {
        document.addEventListener('click', closeDocumentMenu, { once: true });
    }, 100);
}

function closeDocumentMenu() {
    const menu = document.querySelector('.document-context-menu');
    if (menu) {
        menu.remove();
    }
}

function addNewDocument() {
    console.log('Adding new document');
    openAddDocumentModal();
}

function viewAllDocuments() {
    console.log('Viewing all documents');
    
    // Créer et afficher la modal "Tous les documents"
    const modalHTML = `
        <div id="all-documents-modal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
            <div class="bg-white rounded-lg shadow-xl w-full max-w-6xl mx-4 max-h-[90vh] overflow-y-auto">
                <!-- Header -->
                <div class="flex items-center justify-between p-6 border-b border-gray-200">
                    <div>
                        <h2 class="text-xl font-semibold text-gray-800">Tous les Documents</h2>
                        <p class="text-sm text-gray-500">Gestion complète des documents du comité</p>
                    </div>
                    <div class="flex items-center space-x-3">
                        <select id="all-documents-filter" onchange="filterAllDocuments()" class="bg-white border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="all">Tous les documents</option>
                            <option value="pdf">Documents PDF</option>
                            <option value="docx">Documents Word</option>
                            <option value="pptx">Présentations</option>
                            <option value="xlsx">Feuilles de calcul</option>
                        </select>
                        <button onclick="openAddDocumentModal(); closeAllDocumentsModal();" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            Ajouter
                        </button>
                        <button onclick="closeAllDocumentsModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Documents List -->
                <div class="p-6">
                    <div id="all-documents-list" class="space-y-3">
                        ${documentData.map(doc => `
                            <div class="flex items-center justify-between p-4 bg-gray-50 border border-gray-200 rounded-lg hover:bg-gray-100 transition-colors">
                                <div class="flex items-center space-x-4">
                                    <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center border border-gray-200">
                                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${getFileIcon(doc.type)}"></path>
                                        </svg>
                                    </div>
                                    
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center space-x-2 mb-1">
                                            <p class="font-medium text-sm text-gray-900 truncate">
                                                ${doc.name}
                                            </p>
                                            <span class="px-2 py-1 rounded-full text-xs font-medium ${getStatusColorExact(doc.status)}">
                                                ${doc.status}
                                            </span>
                                        </div>
                                        <div class="flex items-center space-x-4 text-xs text-gray-500">
                                            <span class="font-mono">${doc.size}</span>
                                            <span>par ${doc.author}</span>
                                            <span class="font-mono">${formatDateExact(doc.modified)}</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="flex items-center space-x-2">
                                    <button onclick="previewDocument(${doc.id})" class="p-2 text-gray-400 hover:text-gray-600 hover:bg-white rounded-md transition-colors" title="Aperçu">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </button>
                                    <button onclick="downloadDocument(${doc.id})" class="p-2 text-gray-400 hover:text-gray-600 hover:bg-white rounded-md transition-colors" title="Télécharger">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                    </button>
                                    <button onclick="showDocumentMenu(${doc.id})" class="p-2 text-gray-400 hover:text-gray-600 hover:bg-white rounded-md transition-colors" title="Plus d'options">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        `).join('')}
                    </div>
                    
                    ${documentData.length === 0 ? `
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">Aucun document</h3>
                            <p class="text-gray-500 mb-4">Commencez par ajouter votre premier document</p>
                            <button onclick="openAddDocumentModal(); closeAllDocumentsModal();" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                Ajouter un document
                            </button>
                        </div>
                    ` : ''}
                </div>
            </div>
        </div>
    `;
    
    // Ajouter la modal au body
    document.body.insertAdjacentHTML('beforeend', modalHTML);
}

function closeAllDocumentsModal() {
    const modal = document.getElementById('all-documents-modal');
    if (modal) {
        modal.remove();
    }
}

function filterAllDocuments() {
    const filter = document.getElementById('all-documents-filter').value;
    const documentsList = document.getElementById('all-documents-list');
    
    console.log('=== DÉBUT filterAllDocuments ===');
    console.log('Filtre sélectionné:', filter);
    console.log('documentData:', documentData);
    
    if (!documentsList) {
        console.error('Container all-documents-list non trouvé');
        return;
    }
    
    let filteredDocuments = documentData;
    
    if (filter !== 'all') {
        console.log('Filtrage par type:', filter);
        filteredDocuments = documentData.filter(doc => {
            const match = doc.type.toLowerCase() === filter.toLowerCase();
            console.log(`Document ${doc.name} (${doc.type}) - Match: ${match}`);
            return match;
        });
        console.log('Documents filtrés:', filteredDocuments);
    }
    
    documentsList.innerHTML = filteredDocuments.map(doc => `
        <div class="flex items-center justify-between p-4 bg-gray-50 border border-gray-200 rounded-lg hover:bg-gray-100 transition-colors">
            <div class="flex items-center space-x-4">
                <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center border border-gray-200">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${getFileIcon(doc.type)}"></path>
                    </svg>
                </div>
                
                <div class="flex-1 min-w-0">
                    <div class="flex items-center space-x-2 mb-1">
                        <p class="font-medium text-sm text-gray-900 truncate">
                            ${doc.name}
                        </p>
                        <span class="px-2 py-1 rounded-full text-xs font-medium ${getStatusColorExact(doc.status)}">
                            ${doc.status}
                        </span>
                    </div>
                    <div class="flex items-center space-x-4 text-xs text-gray-500">
                        <span class="font-mono">${doc.size}</span>
                        <span>par ${doc.author}</span>
                        <span class="font-mono">${formatDateExact(doc.modified)}</span>
                    </div>
                </div>
            </div>
            
            <div class="flex items-center space-x-2">
                <button onclick="previewDocument(${doc.id})" class="p-2 text-gray-400 hover:text-gray-600 hover:bg-white rounded-md transition-colors" title="Aperçu">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                </button>
                <button onclick="downloadDocument(${doc.id})" class="p-2 text-gray-400 hover:text-gray-600 hover:bg-white rounded-md transition-colors" title="Télécharger">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </button>
                <button onclick="showDocumentMenu(${doc.id})" class="p-2 text-gray-400 hover:text-gray-600 hover:bg-white rounded-md transition-colors" title="Plus d'options">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                    </svg>
                </button>
            </div>
        </div>
    `).join('');
    
    console.log('Affichage mis à jour avec', filteredDocuments.length, 'documents');
    console.log('=== FIN filterAllDocuments ===');
}

// Fonction pour le workflow
function configureWorkflow() {
    console.log('Configuring workflow');
    openConfigureWorkflowModal();
}

function showWorkflowItemMenu(itemId) {
    console.log('Showing workflow item menu for:', itemId);
    // TODO: Implémenter le menu contextuel
    alert(`Menu de l'élément de workflow ${itemId}`);
}

function addWorkflowItem() {
    console.log('Adding new workflow item');
    openAddWorkflowItemModal();
}

// Fonctions auxiliaires pour les documents
function editDocument(documentId) {
    console.log('Editing document:', documentId);
    
    // Trouver le document
    const docItem = documentData.find(doc => doc.id === documentId);
    if (!docItem) {
        alert('Document non trouvé');
        return;
    }
    
    // Créer et afficher la modal d'édition
    const modalHTML = `
        <div id="edit-document-modal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
            <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl mx-4 max-h-[90vh] overflow-y-auto">
                <!-- Header -->
                <div class="flex items-center justify-between p-6 border-b border-gray-200">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${getFileIcon(docItem.type)}"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-semibold text-gray-800">Modifier le document</h2>
                            <p class="text-sm text-gray-500">${docItem.name}</p>
                        </div>
                    </div>
                    <button onclick="closeEditDocumentModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <!-- Form -->
                <form id="edit-document-form" class="p-6 space-y-6">
                    <input type="hidden" id="edit-document-id" name="edit-document-id" value="${docItem.id}">
                    
                    <!-- Titre -->
                    <div>
                        <label for="edit-document-title" class="block text-sm font-medium text-gray-700 mb-2">Titre du document *</label>
                        <input type="text" id="edit-document-title" name="title" required 
                               value="${docItem.name.replace('.' + docItem.type.toLowerCase(), '')}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="Ex: Rapport d'audit Q4 2024">
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="edit-document-description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea id="edit-document-description" name="description" rows="3"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                  placeholder="Description détaillée du document">${docItem.description || ''}</textarea>
                    </div>

                    <!-- Comité -->
                    <div>
                        <label for="edit-document-committee" class="block text-sm font-medium text-gray-700 mb-2">Comité *</label>
                        <select id="edit-document-committee" name="committee" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">Sélectionner un comité</option>
                            <option value="audit" ${docItem.category === 'audit' ? 'selected' : ''}>Comité d'Audit</option>
                            <option value="governance" ${docItem.category === 'governance' ? 'selected' : ''}>Comité de Gouvernance</option>
                            <option value="strategic" ${docItem.category === 'strategic' ? 'selected' : ''}>Comité des Orientations Stratégiques</option>
                            <option value="board" ${docItem.category === 'board' ? 'selected' : ''}>Comité du Conseil d'Administration</option>
                        </select>
                    </div>

                    <!-- Statut -->
                    <div>
                        <label for="edit-document-status" class="block text-sm font-medium text-gray-700 mb-2">Statut</label>
                        <select id="edit-document-status" name="status"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="draft" ${docItem.status === 'Brouillon' ? 'selected' : ''}>Brouillon</option>
                            <option value="review" ${docItem.status === 'En révision' ? 'selected' : ''}>En révision</option>
                            <option value="approved" ${docItem.status === 'Approuvé' ? 'selected' : ''}>Approuvé</option>
                            <option value="archived" ${docItem.status === 'Archivé' ? 'selected' : ''}>Archivé</option>
                        </select>
                    </div>

                    <!-- Priorité -->
                    <div>
                        <label for="edit-document-priority" class="block text-sm font-medium text-gray-700 mb-2">Priorité</label>
                        <select id="edit-document-priority" name="priority"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="low" ${docItem.priority === 'low' ? 'selected' : ''}>Faible</option>
                            <option value="medium" ${docItem.priority === 'medium' ? 'selected' : ''}>Moyenne</option>
                            <option value="high" ${docItem.priority === 'high' ? 'selected' : ''}>Élevée</option>
                        </select>
                    </div>

                    <!-- Date d'échéance -->
                    <div>
                        <label for="edit-document-deadline" class="block text-sm font-medium text-gray-700 mb-2">Date d'échéance</label>
                        <input type="date" id="edit-document-deadline" name="deadline"
                               value="${docItem.deadline || ''}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>

                    <!-- Tags -->
                    <div>
                        <label for="edit-document-tags" class="block text-sm font-medium text-gray-700 mb-2">Tags</label>
                        <input type="text" id="edit-document-tags" name="tags"
                               value="${docItem.tags ? docItem.tags.join(', ') : ''}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="Ex: audit, Q4, rapport (séparés par des virgules)">
                    </div>
                </form>

                <!-- Footer -->
                <div class="flex items-center justify-end space-x-3 p-6 border-t border-gray-200">
                    <button onclick="closeEditDocumentModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Annuler
                    </button>
                    <button onclick="submitEditDocument()" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Enregistrer les modifications
                    </button>
                </div>
            </div>
        </div>
    `;
    
    // Ajouter la modal au body
    document.body.insertAdjacentHTML('beforeend', modalHTML);
}

function closeEditDocumentModal() {
    const modal = document.getElementById('edit-document-modal');
    if (modal) {
        modal.remove();
    }
}

function submitEditDocument() {
    console.log('=== DÉBUT submitEditDocument ===');
    
    const form = document.getElementById('edit-document-form');
    if (!form) {
        alert('Formulaire d\'édition non trouvé');
        return;
    }
    
    const formData = new FormData(form);
    
    // Récupérer l'ID depuis l'élément DOM
    const idElement = document.getElementById('edit-document-id');
    const documentId = idElement ? parseInt(idElement.value) : null;
    console.log('ID du document à modifier:', documentId);
    console.log('documentData actuel:', documentData);
    const title = formData.get('title');
    const description = formData.get('description');
    const committee = formData.get('committee');
    const status = formData.get('status');
    const priority = formData.get('priority');
    const deadline = formData.get('deadline');
    const tags = formData.get('tags');
    
    // Validation
    if (!documentId || isNaN(documentId)) {
        alert('Erreur: ID du document invalide');
        return;
    }
    
    if (!title || !committee) {
        alert('Veuillez remplir tous les champs obligatoires');
        return;
    }
    
    // Trouver et mettre à jour le document
    console.log('Recherche du document avec ID:', documentId);
    const docIndex = documentData.findIndex(doc => doc.id === documentId);
    console.log('Index trouvé:', docIndex);
    
    if (docIndex === -1) {
        console.error('Document non trouvé avec ID:', documentId);
        console.error('Documents disponibles:', documentData.map(doc => ({ id: doc.id, name: doc.name })));
        alert('Document non trouvé');
        return;
    }
    
    // Mapper le statut
    const statusMap = {
        'draft': 'Brouillon',
        'review': 'En révision',
        'approved': 'Approuvé',
        'archived': 'Archivé'
    };
    
    // Mettre à jour le document
    documentData[docIndex] = {
        ...documentData[docIndex],
        name: title + '.' + documentData[docIndex].type.toLowerCase(),
        description: description || '',
        category: committee, // Utiliser committee comme category pour la compatibilité
        status: statusMap[status] || 'Brouillon',
        priority: priority || 'medium',
        deadline: deadline || null,
        tags: tags ? tags.split(',').map(tag => tag.trim()) : [],
        modified: new Date().toISOString()
    };
    
    console.log('Document modifié:', documentData[docIndex]);
    
    // Sauvegarder dans localStorage
    saveDocumentsToStorage();
    
    alert('Document modifié avec succès !');
    closeEditDocumentModal();
    
    // Recharger tous les affichages de documents
    reloadAllDocumentDisplays();
    
    // Rafraîchir les données de workflow
    refreshWorkflowData();
    
    console.log('=== FIN submitEditDocument ===');
}

function shareDocument(documentId) {
    console.log('Sharing document:', documentId);
    
    // Trouver le document
    const docItem = documentData.find(doc => doc.id === documentId);
    if (!docItem) {
        alert('Document non trouvé');
        return;
    }
    
    // Créer et afficher la modal de partage
    const modalHTML = `
        <div id="share-document-modal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
            <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl mx-4 max-h-[90vh] overflow-y-auto">
                <!-- Header -->
                <div class="flex items-center justify-between p-6 border-b border-gray-200">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-semibold text-gray-800">Partager le document</h2>
                            <p class="text-sm text-gray-500">${docItem.name}</p>
                        </div>
                    </div>
                    <button onclick="closeShareDocumentModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <!-- Content -->
                <div class="p-6 space-y-6">
                    <!-- Document Info -->
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${getFileIcon(docItem.type)}"></path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="font-medium text-gray-900">${docItem.name}</p>
                                <p class="text-sm text-gray-500">${docItem.size} • Modifié le ${formatDateExact(docItem.modified)}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Share Options -->
                    <div class="space-y-4">
                        <h3 class="text-lg font-medium text-gray-900">Options de partage</h3>
                        
                        <!-- Email -->
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">Partager par email</p>
                                        <p class="text-sm text-gray-500">Envoyer un lien par email</p>
                                    </div>
                                </div>
                                <button onclick="shareByEmail(${documentId})" class="px-4 py-2 text-sm font-medium text-blue-600 bg-blue-50 border border-blue-200 rounded-md hover:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors">
                                    Partager
                                </button>
                            </div>
                        </div>

                        <!-- Link -->
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">Copier le lien</p>
                                        <p class="text-sm text-gray-500">Partager un lien direct</p>
                                    </div>
                                </div>
                                <button onclick="copyShareLink(${documentId})" class="px-4 py-2 text-sm font-medium text-green-600 bg-green-50 border border-green-200 rounded-md hover:bg-green-100 focus:outline-none focus:ring-2 focus:ring-green-500 transition-colors">
                                    Copier
                                </button>
                            </div>
                        </div>

                        <!-- Download -->
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">Télécharger</p>
                                        <p class="text-sm text-gray-500">Télécharger le fichier</p>
                                    </div>
                                </div>
                                <button onclick="downloadDocument(${documentId})" class="px-4 py-2 text-sm font-medium text-purple-600 bg-purple-50 border border-purple-200 rounded-md hover:bg-purple-100 focus:outline-none focus:ring-2 focus:ring-purple-500 transition-colors">
                                    Télécharger
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Permissions -->
                    <div class="border-t border-gray-200 pt-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Permissions</h3>
                        <div class="space-y-3">
                            <label class="flex items-center">
                                <input type="checkbox" id="share-permission-view" checked class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                <span class="ml-3 text-sm text-gray-700">Autoriser la consultation</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" id="share-permission-download" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                <span class="ml-3 text-sm text-gray-700">Autoriser le téléchargement</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" id="share-permission-edit" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                <span class="ml-3 text-sm text-gray-700">Autoriser la modification</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="flex items-center justify-end space-x-3 p-6 border-t border-gray-200">
                    <button onclick="closeShareDocumentModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Fermer
                    </button>
                </div>
            </div>
        </div>
    `;
    
    // Ajouter la modal au body
    document.body.insertAdjacentHTML('beforeend', modalHTML);
}

function closeShareDocumentModal() {
    const modal = document.getElementById('share-document-modal');
    if (modal) {
        modal.remove();
    }
}

function shareByEmail(documentId) {
    const docItem = documentData.find(doc => doc.id === documentId);
    if (!docItem) return;
    
    const subject = encodeURIComponent(`Document partagé: ${docItem.name}`);
    const body = encodeURIComponent(`Bonjour,\n\nJe vous partage le document "${docItem.name}" via notre plateforme de gouvernance.\n\nVous pouvez y accéder en cliquant sur le lien suivant:\n[Lien vers le document]\n\nCordialement`);
    
    window.open(`mailto:?subject=${subject}&body=${body}`, '_blank');
}

function copyShareLink(documentId) {
    const docItem = documentData.find(doc => doc.id === documentId);
    if (!docItem) return;
    
    const shareLink = `${window.location.origin}/documents/${documentId}`;
    
    // Copier dans le presse-papiers
    navigator.clipboard.writeText(shareLink).then(() => {
        alert('Lien copié dans le presse-papiers !');
    }).catch(() => {
        // Fallback pour les navigateurs plus anciens
        const textArea = document.createElement('textarea');
        textArea.value = shareLink;
        document.body.appendChild(textArea);
        textArea.select();
        document.execCommand('copy');
        document.body.removeChild(textArea);
        alert('Lien copié dans le presse-papiers !');
    });
}

function deleteDocument(documentId) {
    console.log('Deleting document:', documentId);
    if (confirm('Êtes-vous sûr de vouloir supprimer ce document ?')) {
        // Supprimer le document du documentData global
        const documentIndex = documentData.findIndex(doc => doc.id === documentId);
        if (documentIndex !== -1) {
            const deletedDocument = documentData.splice(documentIndex, 1)[0];
            console.log('Document supprimé:', deletedDocument);
            
            // Sauvegarder les changements dans localStorage
            saveDocumentsToStorage();
            
            alert('Document supprimé avec succès !');
            
            // Recharger tous les affichages de documents
            reloadAllDocumentDisplays();
            
            // Rafraîchir les données de workflow
            refreshWorkflowData();
            
            // Rafraîchir les statistiques
            refreshMetrics();
        } else {
            alert('Erreur: Document non trouvé');
        }
    }
}

// Fonctions auxiliaires pour le workflow
function editWorkflowItem(itemId) {
    console.log('Editing workflow item:', itemId);
    alert(`Modification de l'élément de workflow ${itemId}`);
}

function reassignWorkflowItem(itemId) {
    console.log('Reassigning workflow item:', itemId);
    alert(`Réassignation de l'élément de workflow ${itemId}`);
}

function completeWorkflowItem(itemId) {
    console.log('Completing workflow item:', itemId);
    alert(`Élément de workflow ${itemId} marqué comme terminé`);
    // Ici on pourrait recharger le workflow pour mettre à jour l'affichage
    loadCommitteeWorkflowOverview(selectedCommittee);
    
    // Rafraîchir les données de workflow
    refreshWorkflowData();
    
    // Rafraîchir les statistiques
    refreshMetrics();
}

function deleteWorkflowItem(itemId) {
    console.log('Deleting workflow item:', itemId);
    if (confirm('Êtes-vous sûr de vouloir supprimer cet élément ?')) {
        alert(`Suppression de l'élément de workflow ${itemId}`);
        // Ici on pourrait recharger le workflow pour mettre à jour l'affichage
        loadCommitteeWorkflowOverview(selectedCommittee);
        
        // Rafraîchir les données de workflow
        refreshWorkflowData();
        
        // Rafraîchir les statistiques
        refreshMetrics();
    }
}

// ===== FONCTIONS POUR LES MODALS =====

// Modal Ajouter Document
function openAddDocumentModal() {
    console.log('Opening add document modal');
    
    const modal = document.getElementById('add-document-modal');
    if (!modal) {
        alert('Modal non trouvée');
        return;
    }
    
    // Afficher la modal
    modal.classList.remove('hidden');
    
    // S'assurer que le formulaire est réinitialisé
    const form = document.getElementById('add-document-form');
    if (form) {
        form.reset();
    }
    
    // Réinitialiser l'affichage du fichier SANS supprimer l'input
    const dropZone = document.querySelector('#add-document-modal .border-dashed');
    if (dropZone) {
        // Sauvegarder l'input file
        const fileInput = dropZone.querySelector('#document-file');
        
        // Réinitialiser seulement le contenu visuel
        const visualContent = dropZone.querySelector('.space-y-2');
        if (visualContent) {
            visualContent.innerHTML = `
                <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <div class="text-sm text-gray-600">
                    <label for="document-file" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                        <span>Téléverser un fichier</span>
                    </label>
                    <p class="pl-1">ou glisser-déposer</p>
                </div>
                <p class="text-xs text-gray-500">PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX jusqu'à 10MB</p>
            `;
        }
        
        // S'assurer que le label fonctionne correctement
        const label = dropZone.querySelector('label[for="document-file"]');
        if (label) {
            // Supprimer les anciens événements
            label.removeEventListener('click', handleFileLabelClick);
            // Ajouter le nouvel événement
            label.addEventListener('click', handleFileLabelClick);
        }
    }
    
    // Configurer le drag & drop
    setupFileDragAndDrop();
    
    // Focus sur le premier champ
    setTimeout(() => {
        const titleInput = document.getElementById('document-title');
        if (titleInput) {
            titleInput.focus();
        }
    }, 100);
}

// Fonction pour gérer le clic sur le label de fichier
function handleFileLabelClick(e) {
    e.preventDefault();
    e.stopPropagation();
    console.log('Clic sur label détecté dans la modal');
    
    // Utiliser la méthode alternative
    openFileSelector();
}

function closeAddDocumentModal() {
    document.getElementById('add-document-modal').classList.add('hidden');
}

function submitAddDocument() {
    console.log('=== DÉBUT submitAddDocument ===');
    
    // Vérifier que la modal est visible
    const modal = document.getElementById('add-document-modal');
    if (!modal || modal.classList.contains('hidden')) {
        alert('Modal non disponible. Veuillez ouvrir la modal d\'ajout de document.');
        return;
    }
    
    const form = document.getElementById('add-document-form');
    if (!form) {
        alert('Formulaire non trouvé');
        return;
    }
    
    const formData = new FormData(form);
    
    // Récupérer les valeurs du formulaire
    const title = formData.get('title');
    const committee = formData.get('committee');
    const status = formData.get('status');
    const priority = formData.get('priority');
    const deadline = formData.get('deadline');
    const tags = formData.get('tags');
    const description = formData.get('description');
    
    console.log('Données du formulaire:', { title, committee, status, priority, deadline, tags, description });
    
    // Récupérer le fichier
    const fileInput = document.getElementById('document-file');
    let file = null;
    
    if (fileInput && fileInput.files.length > 0) {
        file = fileInput.files[0];
        console.log('Fichier trouvé dans input:', file.name);
    } else if (window.selectedFile) {
        file = window.selectedFile;
        console.log('Fichier trouvé dans variable globale:', file.name);
    } else {
        alert('Champ fichier non trouvé. Veuillez sélectionner un fichier.');
        return;
    }
    
    // Validation basique
    if (!title || !committee || !status || !file) {
        alert('Veuillez remplir tous les champs obligatoires (titre, comité, statut et fichier)');
        return;
    }
    
    // Créer le nouveau document
    const fileExtension = file.name.split('.').pop().toUpperCase();
    const fileSize = (file.size / (1024 * 1024)).toFixed(1) + ' MB';
    
    // Convertir le fichier en base64 pour le stockage
    const reader = new FileReader();
    reader.onload = function(e) {
        const fileContent = e.target.result;
        
        const newDocument = {
            id: documentData.length + 1,
            name: title + '.' + fileExtension.toLowerCase(),
            type: fileExtension,
            size: fileSize,
            modified: new Date().toISOString(),
            author: 'Utilisateur actuel',
            status: status,
            category: committee, // Utiliser committee comme category pour la compatibilité
            priority: priority || 'medium',
            deadline: deadline || null,
            tags: tags ? tags.split(',').map(tag => tag.trim()) : [],
            description: description || '',
            fileContent: fileContent, // Stocker le contenu du fichier
            originalFileName: file.name
        };
        
        // Ajouter le document au documentData global
        documentData.unshift(newDocument); // Ajouter au début de la liste
        
        console.log('documentData après ajout:', documentData.length, 'documents');
        console.log('Premier document dans documentData:', documentData[0]);
        
        // Sauvegarder dans localStorage
        saveDocumentsToStorage();
        
        alert('Document ajouté avec succès !');
        closeAddDocumentModal();
        
        // Nettoyer la variable globale
        window.selectedFile = null;
        
        // Réinitialiser le formulaire
        form.reset();
        
        // Réinitialiser l'affichage du fichier
        const dropZone = document.querySelector('#add-document-modal .border-dashed');
        if (dropZone) {
            // Sauvegarder l'input file
            const fileInput = dropZone.querySelector('#document-file');
            
            // Réinitialiser seulement le contenu visuel
            const visualContent = dropZone.querySelector('.space-y-2');
            if (visualContent) {
                visualContent.innerHTML = `
                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <div class="text-sm text-gray-600">
                        <label for="document-file" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                            <span>Téléverser un fichier</span>
                        </label>
                        <p class="pl-1">ou glisser-déposer</p>
                    </div>
                    <p class="text-xs text-gray-500">PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX jusqu'à 10MB</p>
                `;
            }
            
            // S'assurer que le label fonctionne correctement
            const label = dropZone.querySelector('label[for="document-file"]');
            if (label) {
                // Supprimer les anciens événements
                label.removeEventListener('click', handleFileLabelClick);
                // Ajouter le nouvel événement
                label.addEventListener('click', handleFileLabelClick);
            }
        }
        
        console.log('=== AVANT reloadAllDocumentDisplays ===');
        // Recharger tous les affichages de documents
        reloadAllDocumentDisplays();
        console.log('=== FIN submitAddDocument ===');
    };
    
    reader.readAsDataURL(file);
    
    console.log('Nouveau document créé:', newDocument);
    console.log('documentData avant ajout:', documentData.length, 'documents');
    
    // Ajouter le document au documentData global
    documentData.unshift(newDocument); // Ajouter au début de la liste
    
    console.log('documentData après ajout:', documentData.length, 'documents');
    console.log('Premier document dans documentData:', documentData[0]);
    
    // Sauvegarder dans localStorage
    saveDocumentsToStorage();
    
    alert('Document ajouté avec succès !');
    closeAddDocumentModal();
    
    // Nettoyer la variable globale
    window.selectedFile = null;
    
    // Réinitialiser le formulaire
    form.reset();
    
    // Réinitialiser l'affichage du fichier
    const dropZone = document.querySelector('#add-document-modal .border-dashed');
    if (dropZone) {
        // Sauvegarder l'input file
        const fileInput = dropZone.querySelector('#document-file');
        
        // Réinitialiser seulement le contenu visuel
        const visualContent = dropZone.querySelector('.space-y-2');
        if (visualContent) {
            visualContent.innerHTML = `
                <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <div class="text-sm text-gray-600">
                    <label for="document-file" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                        <span>Téléverser un fichier</span>
                    </label>
                    <p class="pl-1">ou glisser-déposer</p>
                </div>
                <p class="text-xs text-gray-500">PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX jusqu'à 10MB</p>
            `;
        }
        
        // S'assurer que le label fonctionne correctement
        const label = dropZone.querySelector('label[for="document-file"]');
        if (label) {
            // Supprimer les anciens événements
            label.removeEventListener('click', handleFileLabelClick);
            // Ajouter le nouvel événement
            label.addEventListener('click', handleFileLabelClick);
        }
    }
    
    console.log('=== AVANT reloadAllDocumentDisplays ===');
    // Recharger tous les affichages de documents
    reloadAllDocumentDisplays();
    
    // Rafraîchir les données de workflow
    refreshWorkflowData();
    
    console.log('=== FIN submitAddDocument ===');
}

// Modal Configurer Workflow
function openConfigureWorkflowModal() {
    document.getElementById('configure-workflow-modal').classList.remove('hidden');
    loadCurrentWorkflowStages();
}

function closeConfigureWorkflowModal() {
    document.getElementById('configure-workflow-modal').classList.add('hidden');
}

function loadCurrentWorkflowStages() {
    const container = document.getElementById('current-workflow-stages');
    const workflowData = getWorkflowDataExact(selectedCommittee);
    
    if (workflowData.stages.length === 0) {
        container.innerHTML = `
            <div class="text-center py-8 text-gray-500">
                <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
                <p>Aucune étape configurée</p>
                <p class="text-sm">Ajoutez votre première étape de workflow</p>
            </div>
        `;
        return;
    }
    
    let html = '';
    workflowData.stages.forEach((stage, index) => {
        const statusText = {
            'pending': 'En attente',
            'active': 'Actif',
            'completed': 'Terminé'
        }[stage.status] || 'Inconnu';
        
        html += `
            <div class="flex items-center justify-between p-4 bg-white border border-gray-200 rounded-lg hover:shadow-sm transition-shadow">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center ${getStageStatusColorExact(stage.status)}">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            ${getWorkflowStageIcon(stage.icon)}
                        </svg>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center space-x-2">
                            <h4 class="font-medium text-gray-800">${stage.name}</h4>
                            <span class="text-xs px-2 py-1 rounded-full ${getStageStatusColorExact(stage.status)} text-white">
                                ${statusText}
                            </span>
                        </div>
                        <p class="text-sm text-gray-500 mt-1">${stage.description || 'Aucune description'}</p>
                        <div class="flex items-center space-x-4 mt-2 text-xs text-gray-400">
                            <span>Ordre: ${index + 1}</span>
                            <span>•</span>
                            <span>${stage.items.length} éléments</span>
                        </div>
                    </div>
                </div>
                <div class="flex items-center space-x-2">
                    <button onclick="editWorkflowStage(${index})" class="p-2 text-blue-600 hover:text-blue-800 hover:bg-blue-50 rounded-md transition-colors" title="Modifier">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </button>
                </div>
            </div>
        `;
    });
    
    container.innerHTML = html;
}

// Modal Ajouter Workflow Item
function openAddWorkflowItemModal() {
    document.getElementById('add-workflow-item-modal').classList.remove('hidden');
    loadWorkflowStagesForSelect();
    loadMembersForSelect();
    // Réinitialiser le formulaire
    document.getElementById('add-workflow-item-form').reset();
}

function closeAddWorkflowItemModal() {
    document.getElementById('add-workflow-item-modal').classList.add('hidden');
}

function loadWorkflowStagesForSelect() {
    const select = document.getElementById('workflow-item-stage');
    const workflowData = getWorkflowDataExact(selectedCommittee);
    
    let html = '<option value="">Sélectionner une étape</option>';
    workflowData.stages.forEach((stage, index) => {
        html += `<option value="${index}">${stage.name}</option>`;
    });
    
    select.innerHTML = html;
}

function loadMembersForSelect() {
    const select = document.getElementById('workflow-item-assignee');
    const members = getCommitteeMembersData(selectedCommittee);
    
    let html = '<option value="">Sélectionner un membre</option>';
    members.forEach(member => {
        html += `<option value="${member.id}">${member.name} - ${member.role}</option>`;
    });
    
    select.innerHTML = html;
}

function submitAddWorkflowItem() {
    const form = document.getElementById('add-workflow-item-form');
    const formData = new FormData(form);
    
    // Validation basique
    if (!formData.get('title') || !formData.get('stage')) {
        alert('Veuillez remplir tous les champs obligatoires');
        return;
    }
    
    // TODO: Envoyer les données au backend via AJAX
    console.log('Données du formulaire workflow:', Object.fromEntries(formData));
    
    // Simulation d'envoi
    alert('Élément de workflow ajouté avec succès !');
    closeAddWorkflowItemModal();
    
    // Sauvegarder les données de workflow
    saveWorkflowToStorage();
    
    // Recharger le workflow
    loadCommitteeWorkflowOverview(selectedCommittee);
    
    // Rafraîchir les données de workflow
    refreshWorkflowData();
    
    // Rafraîchir les statistiques
    refreshMetrics();
}

// Fonction pour ajouter une nouvelle étape de workflow
function submitAddWorkflowStage() {
    const form = document.getElementById('add-stage-form');
    const formData = new FormData(form);
    
    // Validation basique
    if (!formData.get('name') || !formData.get('order')) {
        alert('Veuillez remplir tous les champs obligatoires');
        return;
    }
    
    // Créer la nouvelle étape
    const newStage = {
        name: formData.get('name'),
        description: formData.get('description') || '',
        status: formData.get('status') || 'pending',
        items: 0, // Nouvelle étape commence avec 0 items
        icon: formData.get('icon') || 'document'
    };
    
    // Ajouter l'étape au workflowData global
    if (workflowData[selectedCommittee]) {
        const order = parseInt(formData.get('order')) - 1; // Convertir en index (0-based)
        
        // Insérer l'étape à la position spécifiée
        workflowData[selectedCommittee].stages.splice(order, 0, newStage);
        
        console.log('Nouvelle étape ajoutée:', newStage);
        alert('Étape ajoutée avec succès !');
        
        // Réinitialiser le formulaire
        form.reset();
        
        // Recharger les étapes actuelles
        loadCurrentWorkflowStages();
        
        // Sauvegarder les données de workflow
        saveWorkflowToStorage();
        
        // Recharger le workflow overview pour voir les changements
        loadCommitteeWorkflowOverview(selectedCommittee);
        
        // Rafraîchir les données de workflow
        refreshWorkflowData();
        
        // Rafraîchir les statistiques
        refreshMetrics();
    } else {
        alert('Erreur: Comité non trouvé');
    }
}

// Fonctions auxiliaires
function getCommitteeMembersData(committeeId) {
    // Données mockées pour les membres
    return [
        { id: 1, name: 'Jean Dupont', role: 'Président' },
        { id: 2, name: 'Marie Martin', role: 'Secrétaire' },
        { id: 3, name: 'Pierre Durand', role: 'Membre' },
        { id: 4, name: 'Sophie Bernard', role: 'Membre' }
    ];
}

// Fonction pour styliser le select des statuts avec des couleurs
function styleStatusSelect(selectElement) {
    const statusColors = {
        'pending': 'text-slate-500 bg-slate-100',
        'active': 'text-white bg-blue-800',
        'completed': 'text-white bg-emerald-600'
    };
    
    // Supprimer les anciennes classes de couleur
    selectElement.classList.remove('text-slate-500', 'bg-slate-100', 'text-white', 'bg-blue-800', 'bg-emerald-600');
    
    // Ajouter les nouvelles classes basées sur la valeur sélectionnée
    const selectedValue = selectElement.value;
    if (statusColors[selectedValue]) {
        const classes = statusColors[selectedValue].split(' ');
        classes.forEach(cls => selectElement.classList.add(cls));
    }
    
    // Ajouter un event listener pour changer la couleur quand la sélection change
    selectElement.addEventListener('change', function() {
        styleStatusSelect(this);
    });
}

function editWorkflowStage(stageIndex) {
    console.log('Modifier étape:', stageIndex);
    
    // Récupérer les données de l'étape
    const workflowData = getWorkflowDataExact(selectedCommittee);
    const stage = workflowData.stages[stageIndex];
    
    if (!stage) {
        alert('Étape non trouvée');
        return;
    }
    
    // Remplir le formulaire avec les données actuelles
    document.getElementById('edit-stage-index').value = stageIndex;
    document.getElementById('edit-stage-name').value = stage.name;
    document.getElementById('edit-stage-description').value = stage.description || '';
    document.getElementById('edit-stage-status').value = stage.status;
    document.getElementById('edit-stage-order').value = stageIndex + 1;
    document.getElementById('edit-stage-icon').value = stage.icon || 'document';
    
    // Styliser le select des statuts avec des couleurs
    const statusSelect = document.getElementById('edit-stage-status');
    styleStatusSelect(statusSelect);
    
    // Afficher le modal
    document.getElementById('edit-workflow-stage-modal').classList.remove('hidden');
}

function closeEditWorkflowStageModal() {
    document.getElementById('edit-workflow-stage-modal').classList.add('hidden');
}

function submitEditWorkflowStage() {
    const form = document.getElementById('edit-workflow-stage-form');
    const formData = new FormData(form);
    
    // Validation basique
    if (!formData.get('name') || !formData.get('status')) {
        alert('Veuillez remplir tous les champs obligatoires');
        return;
    }
    
    const stageIndex = parseInt(formData.get('stageIndex'));
    
    // Mettre à jour les données dans le workflowData global
    if (workflowData[selectedCommittee] && workflowData[selectedCommittee].stages[stageIndex]) {
        const newStatus = formData.get('status');
        console.log('=== MODIFICATION STATUT ÉTAPE ===');
        console.log('Ancien statut:', workflowData[selectedCommittee].stages[stageIndex].status);
        console.log('Nouveau statut:', newStatus);
        console.log('Étape:', workflowData[selectedCommittee].stages[stageIndex].name);
        
        workflowData[selectedCommittee].stages[stageIndex] = {
            name: formData.get('name'),
            description: formData.get('description') || '',
            status: newStatus,
            items: workflowData[selectedCommittee].stages[stageIndex].items, // Garder le nombre d'items existant
            icon: formData.get('icon') || 'document',
            hasBeenModified: true // Marquer que cette étape a été modifiée manuellement
        };
        
        console.log('Étape après modification:', workflowData[selectedCommittee].stages[stageIndex]);
        console.log('=== FIN MODIFICATION ===');
        
        console.log('Étape modifiée:', workflowData[selectedCommittee].stages[stageIndex]);
        alert('Étape modifiée avec succès !');
        closeEditWorkflowStageModal();
        
        // Sauvegarder les données de workflow
        saveWorkflowToStorage();
        
        // Recharger le workflow pour afficher les changements
        loadCommitteeWorkflowOverview(selectedCommittee);
        
        // Rafraîchir les données de workflow
        refreshWorkflowData();
        
        // Rafraîchir les statistiques
        refreshMetrics();
    } else {
        alert('Erreur: Étape non trouvée');
    }
}

function deleteWorkflowStage() {
    const stageIndex = parseInt(document.getElementById('edit-stage-index').value);
    const stageName = document.getElementById('edit-stage-name').value;
    
    if (confirm(`Êtes-vous sûr de vouloir supprimer l'étape "${stageName}" ?`)) {
        // Supprimer l'étape du workflowData global
        if (workflowData[selectedCommittee] && workflowData[selectedCommittee].stages[stageIndex]) {
            workflowData[selectedCommittee].stages.splice(stageIndex, 1);
            
            console.log('Étape supprimée:', stageName);
            alert('Étape supprimée avec succès !');
            closeEditWorkflowStageModal();
            
            // Sauvegarder les données de workflow
            saveWorkflowToStorage();
            
            // Recharger le workflow pour afficher les changements
            loadCommitteeWorkflowOverview(selectedCommittee);
            
            // Rafraîchir les données de workflow
            refreshWorkflowData();
            
            // Rafraîchir les statistiques
            refreshMetrics();
        } else {
            alert('Erreur: Étape non trouvée');
        }
    }
}

// Fonction pour configurer le drag & drop des fichiers
function setupFileDragAndDrop() {
    const dropZone = document.querySelector('#add-document-modal .border-dashed');
    const fileInput = document.getElementById('document-file');
    
    if (!dropZone || !fileInput) return;
    
    // Empêcher le comportement par défaut
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, preventDefaults, false);
        document.body.addEventListener(eventName, preventDefaults, false);
    });
    
    // Mettre en évidence la zone de drop
    ['dragenter', 'dragover'].forEach(eventName => {
        dropZone.addEventListener(eventName, highlight, false);
    });
    
    ['dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, unhighlight, false);
    });
    
    // Gérer le drop
    dropZone.addEventListener('drop', handleDrop, false);
    
    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }
    
    function highlight(e) {
        dropZone.classList.add('border-blue-400', 'bg-blue-50');
    }
    
    function unhighlight(e) {
        dropZone.classList.remove('border-blue-400', 'bg-blue-50');
    }
    
    function handleDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;
        
        if (files.length > 0) {
            fileInput.files = files;
            // Mettre à jour l'affichage
            updateFileDisplay(files[0]);
        }
    }
}

function updateFileDisplay(file) {
    const dropZone = document.querySelector('#add-document-modal .border-dashed');
    if (!dropZone) return;
    
    const fileName = file.name;
    const fileSize = (file.size / 1024 / 1024).toFixed(2); // MB
    
    dropZone.innerHTML = `
        <div class="space-y-2">
            <svg class="mx-auto h-12 w-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <div class="text-sm text-gray-600">
                <p class="font-medium">${fileName}</p>
                <p class="text-xs text-gray-500">${fileSize} MB</p>
            </div>
        </div>
    `;
}

// Gérer le changement de fichier via l'input
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('document-file');
    if (fileInput) {
        fileInput.addEventListener('change', function(e) {
            if (e.target.files.length > 0) {
                updateFileDisplay(e.target.files[0]);
            }
        });
    }
    
    // Gestionnaire global pour les labels de fichier avec délégation d'événements
    document.addEventListener('click', function(e) {
        // Vérifier si on a cliqué sur un label pour document-file
        if (e.target.matches('label[for="document-file"]') || e.target.closest('label[for="document-file"]')) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Clic sur label détecté globalement');
            openFileSelector();
        }
    });
    
    // Gestionnaire spécifique pour la zone de drop
    document.addEventListener('click', function(e) {
        const dropZone = e.target.closest('.border-dashed');
        if (dropZone && dropZone.querySelector('label[for="document-file"]')) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Clic sur zone de drop détecté');
            openFileSelector();
        }
    });
});

// Fonction pour mettre à jour l'affichage des documents (pour le tri)
function updateDocumentsDisplay(documents) {
    const container = document.getElementById('committee-documents');
    if (!container) return;
    
    // Trouver la section des documents récents et la mettre à jour
    const recentDocumentsSection = container.querySelector('.divide-y');
    if (recentDocumentsSection) {
        recentDocumentsSection.innerHTML = documents.map(doc => `
            <div class="p-4 hover:bg-gray-50 transition-colors">
                <div class="flex items-center space-x-4">
                    <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${getFileIcon(doc.type)}"></path>
                        </svg>
                    </div>
                    
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center space-x-2 mb-1">
                            <p class="font-medium text-sm text-gray-900 truncate">
                                ${doc.name}
                            </p>
                            <span class="px-2 py-1 rounded-full text-xs font-medium ${getStatusColorExact(doc.status)}">
                                ${doc.status}
                            </span>
                        </div>
                        <div class="flex items-center space-x-4 text-xs text-gray-500">
                            <span class="font-mono">${doc.size}</span>
                            <span>par ${doc.author}</span>
                            <span class="font-mono">${formatDateExact(doc.modified)}</span>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-2">
                        <button onclick="downloadDocument(${doc.id})" class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-md transition-colors" title="Télécharger">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </button>
                        <button onclick="previewDocument(${doc.id})" class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-md transition-colors" title="Aperçu">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                        </button>
                        <button onclick="showDocumentMenu(${doc.id})" class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-md transition-colors" title="Plus d'options">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        `).join('');
    }
}

// Fonction de test pour déclencher manuellement l'input file
function testFileInput() {
    console.log('Test du sélecteur de fichier...');
    const fileInput = document.getElementById('document-file');
    if (fileInput) {
        console.log('Input file trouvé, ouverture...');
        fileInput.click();
    } else {
        console.error('Input file non trouvé');
        alert('Input file non trouvé. Vérifiez que la modal est ouverte.');
    }
}

// Fonction de débogage pour vérifier l'état de la modal
function debugModal() {
    console.log('=== DEBUG MODAL ===');
    
    const modal = document.getElementById('add-document-modal');
    console.log('Modal trouvée:', !!modal);
    if (modal) {
        console.log('Modal visible:', !modal.classList.contains('hidden'));
    }
    
    const fileInput = document.getElementById('document-file');
    console.log('Input file trouvé:', !!fileInput);
    if (fileInput) {
        console.log('Input file parent:', fileInput.parentElement);
        console.log('Input file visible:', fileInput.offsetParent !== null);
    }
    
    const dropZone = document.querySelector('#add-document-modal .border-dashed');
    console.log('Drop zone trouvée:', !!dropZone);
    if (dropZone) {
        console.log('Drop zone HTML:', dropZone.innerHTML.substring(0, 200) + '...');
    }
    
    const label = document.querySelector('label[for="document-file"]');
    console.log('Label trouvé:', !!label);
    
    console.log('=== FIN DEBUG ===');
}

// Fonction alternative pour ouvrir le sélecteur de fichier
function openFileSelector() {
    console.log('Ouverture du sélecteur de fichier via méthode alternative...');
    
    // Créer un input file temporaire visible
    const tempFileInput = document.createElement('input');
    tempFileInput.type = 'file';
    tempFileInput.accept = '.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx';
    tempFileInput.style.position = 'fixed';
    tempFileInput.style.top = '0';
    tempFileInput.style.left = '0';
    tempFileInput.style.opacity = '0';
    tempFileInput.style.pointerEvents = 'none';
    
    // Ajouter au body temporairement
    document.body.appendChild(tempFileInput);
    
    // Ajouter l'événement change
    tempFileInput.addEventListener('change', function(e) {
        if (e.target.files.length > 0) {
            const file = e.target.files[0];
            console.log('Fichier sélectionné:', file.name);
            
            // Mettre à jour l'affichage
            updateFileDisplay(file);
            
            // S'assurer que l'input original existe
            let originalInput = document.getElementById('document-file');
            if (!originalInput) {
                console.log('Input original non trouvé, création d\'un nouveau...');
                originalInput = document.createElement('input');
                originalInput.type = 'file';
                originalInput.id = 'document-file';
                originalInput.name = 'file';
                originalInput.required = true;
                originalInput.className = 'hidden';
                originalInput.accept = '.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx';
                
                // Ajouter l'événement change
                originalInput.addEventListener('change', function(e) {
                    if (e.target.files.length > 0) {
                        updateFileDisplay(e.target.files[0]);
                    }
                });
                
                // Ajouter à la zone de drop
                const dropZone = document.querySelector('#add-document-modal .border-dashed');
                if (dropZone) {
                    dropZone.appendChild(originalInput);
                }
            }
            
            // Copier le fichier vers l'input original
            try {
                // Méthode 1: Utiliser DataTransfer (moderne)
                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(file);
                originalInput.files = dataTransfer.files;
                console.log('Fichier transféré via DataTransfer');
            } catch (error) {
                console.log('DataTransfer non supporté, utilisation de la méthode alternative');
                // Méthode 2: Stocker le fichier dans une variable globale
                window.selectedFile = file;
                
                // Créer un événement personnalisé pour simuler le changement
                const changeEvent = new Event('change', { bubbles: true });
                originalInput.dispatchEvent(changeEvent);
            }
            
            console.log('Input original mis à jour avec le fichier:', file.name);
        }
        
        // Nettoyer
        document.body.removeChild(tempFileInput);
    });
    
    // Déclencher le clic
    tempFileInput.click();
}



// Fonction pour recharger tous les affichages de documents
function reloadAllDocumentDisplays() {
    console.log('=== DÉBUT reloadAllDocumentDisplays ===');
    console.log('selectedCommittee:', selectedCommittee);
    console.log('documentData actuel:', documentData);
    console.log('Nombre de documents:', documentData.length);
    
    // Recharger la vue d'ensemble des documents
    console.log('Rechargement de loadCommitteeDocumentsOverview...');
    loadCommitteeDocumentsOverview(selectedCommittee);
    
    // Recharger aussi l'onglet Documents s'il est actif
    const activeTab = document.querySelector('[data-tab].bg-blue-600');
    console.log('Onglet actif:', activeTab ? activeTab.getAttribute('data-tab') : 'aucun');
    if (activeTab && activeTab.getAttribute('data-tab') === 'documents') {
        console.log('Rechargement de loadDocumentsContent...');
        loadDocumentsContent(selectedCommittee);
    }
    
    // Recharger aussi la modal "Voir tous les documents" si elle est ouverte
    const allDocumentsModal = document.getElementById('all-documents-modal');
    if (allDocumentsModal && !allDocumentsModal.classList.contains('hidden')) {
        console.log('Rechargement de loadAllDocumentsContent...');
        loadAllDocumentsContent();
    }
    
    // Rafraîchir les statistiques
    console.log('Rafraîchissement des métriques...');
    refreshMetrics();
    
    console.log('=== FIN reloadAllDocumentDisplays ===');
}

// Fonction pour charger le contenu de la modal "Voir tous les documents"
function loadAllDocumentsContent() {
    const container = document.getElementById('all-documents-list');
    if (!container) return;
    
    const documents = documentData;
    
    if (documents.length === 0) {
        container.innerHTML = `
            <div class="text-center py-12 text-gray-500">
                <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <p>Aucun document trouvé</p>
                <p class="text-sm">Commencez par ajouter votre premier document</p>
            </div>
        `;
        return;
    }
    
    const documentsHTML = documents.map(doc => `
        <div class="flex items-center space-x-4 p-4 hover:bg-gray-50 transition-colors duration-200 border-b border-gray-100">
            <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${getFileIcon(doc.type)}"></path>
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center space-x-2 mb-1">
                    <p class="font-medium text-sm text-gray-900 truncate">${doc.name}</p>
                    <span class="px-2 py-1 rounded-full text-xs font-medium ${getStatusColorExact(doc.status)}">${doc.status}</span>
                </div>
                <div class="flex items-center space-x-4 text-xs text-gray-500">
                    <span>${doc.size}</span>
                    <span>par ${doc.author}</span>
                    <span>${formatDateExact(doc.modified)}</span>
                </div>
            </div>
            <div class="flex items-center space-x-2">
                <button class="p-1 text-gray-400 hover:text-gray-600" onclick="downloadDocument(${doc.id})" title="Télécharger">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </button>
                <button class="p-1 text-gray-400 hover:text-gray-600" onclick="previewDocument(${doc.id})" title="Aperçu">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                </button>
                <button class="p-1 text-gray-400 hover:text-gray-600" onclick="showDocumentMenu(${doc.id})" title="Plus d'options">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                    </svg>
                </button>
            </div>
        </div>
    `).join('');
    
    container.innerHTML = documentsHTML;
}

// ===== FONCTIONS POUR LA GESTION DES MEMBRES =====

// Fonction pour éditer un membre
// Fonction pour éditer un membre (globale)
window.editMember = function(memberId) {
    console.log('Éditer membre:', memberId);
    
    // Trouver le membre dans les données
    const members = membersData[selectedCommittee] || [];
    const member = members.find(m => m.id === memberId);
    
    if (!member) {
        alert('Membre non trouvé');
        return;
    }
    
    // Créer et afficher la modal d'édition
    const modalHTML = `
        <div id="edit-member-modal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
            <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl mx-4 max-h-[90vh] overflow-y-auto">
                <!-- Header -->
                <div class="flex items-center justify-between p-6 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-800">Modifier le membre</h2>
                    <button onclick="closeEditMemberModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <!-- Form -->
                <form id="edit-member-form" class="p-6 space-y-6">
                    <input type="hidden" id="edit-member-id" value="${member.id}">
                    
                    <!-- Nom complet -->
                    <div>
                        <label for="edit-member-name" class="block text-sm font-medium text-gray-700 mb-2">Nom complet *</label>
                        <input type="text" id="edit-member-name" name="name" required 
                               value="${member.name}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="Ex: Jean Dupont">
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="edit-member-email" class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                        <input type="email" id="edit-member-email" name="email" required 
                               value="${member.email}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="jean.dupont@anep.fr">
                    </div>

                    <!-- Rôle -->
                    <div>
                        <label for="edit-member-role" class="block text-sm font-medium text-gray-700 mb-2">Rôle *</label>
                        <input type="text" id="edit-member-role" name="role" required 
                               value="${member.role}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="Ex: Auditeur Senior">
                    </div>

                    <!-- Permissions -->
                    <div>
                        <label for="edit-member-permissions" class="block text-sm font-medium text-gray-700 mb-2">Permissions *</label>
                        <select id="edit-member-permissions" name="permissions" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="full" ${member.permissions === 'full' ? 'selected' : ''}>Accès complet (Administrateur)</option>
                            <option value="member" ${member.permissions === 'member' ? 'selected' : ''}>Membre actif</option>
                            <option value="observer" ${member.permissions === 'observer' ? 'selected' : ''}>Observateur (Lecture seule)</option>
                        </select>
                    </div>

                    <!-- Statut -->
                    <div>
                        <label for="edit-member-status" class="block text-sm font-medium text-gray-700 mb-2">Statut</label>
                        <select id="edit-member-status" name="status"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="active" ${member.status === 'active' ? 'selected' : ''}>Actif</option>
                            <option value="inactive" ${member.status === 'inactive' ? 'selected' : ''}>Inactif</option>
                            <option value="pending" ${member.status === 'pending' ? 'selected' : ''}>En attente</option>
                        </select>
                    </div>

                    <!-- Expertise -->
                    <div>
                        <label for="edit-member-expertise" class="block text-sm font-medium text-gray-700 mb-2">Expertise</label>
                        <textarea id="edit-member-expertise" name="expertise" rows="3"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                  placeholder="Ex: Audit Financier, Conformité, Gestion des Risques (séparé par des virgules)">${member.expertise ? member.expertise.join(', ') : ''}</textarea>
                    </div>

                    <!-- Avatar URL -->
                    <div>
                        <label for="edit-member-avatar" class="block text-sm font-medium text-gray-700 mb-2">URL de l'avatar</label>
                        <input type="url" id="edit-member-avatar" name="avatar" 
                               value="${member.avatar || ''}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="https://images.unsplash.com/photo-...">
                        <p class="text-xs text-gray-500 mt-1">Laissez vide pour utiliser un avatar par défaut</p>
                    </div>
                </form>

                <!-- Footer -->
                <div class="flex items-center justify-end space-x-3 p-6 border-t border-gray-200">
                    <button onclick="deleteMember(${member.id})" class="px-4 py-2 text-sm font-medium text-red-600 bg-white border border-red-300 rounded-md hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                        Supprimer
                    </button>
                    <button onclick="closeEditMemberModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Annuler
                    </button>
                    <button onclick="submitEditMember()" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Enregistrer
                    </button>
                </div>
            </div>
        </div>
    `;
    
    // Ajouter la modal au body
    document.body.insertAdjacentHTML('beforeend', modalHTML);
}

// Fonctions manquantes pour la gestion des membres
window.closeEditMemberModal = function() {
    const modal = document.getElementById('edit-member-modal');
    if (modal) {
        modal.remove();
    }
}

window.submitEditMember = function() {
    const form = document.getElementById('edit-member-form');
    const formData = new FormData(form);
    
    // Validation basique
    if (!formData.get('name') || !formData.get('email') || !formData.get('role') || !formData.get('permissions')) {
        alert('Veuillez remplir tous les champs obligatoires');
        return;
    }
    
    // Validation email
    const email = formData.get('email');
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        alert('Veuillez entrer une adresse email valide');
        return;
    }
    
    const memberId = parseInt(document.getElementById('edit-member-id').value);
    
    // Trouver et mettre à jour le membre
    const members = membersData[selectedCommittee] || [];
    const memberIndex = members.findIndex(m => m.id === memberId);
    
    if (memberIndex === -1) {
        alert('Membre non trouvé');
        return;
    }
    
    // Mettre à jour le membre
    members[memberIndex] = {
        ...members[memberIndex],
        name: formData.get('name'),
        email: email,
        role: formData.get('role'),
        permissions: formData.get('permissions'),
        status: formData.get('status') || 'active',
        expertise: formData.get('expertise') ? formData.get('expertise').split(',').map(skill => skill.trim()).filter(skill => skill) : [],
        avatar: formData.get('avatar') || getDefaultAvatar()
    };
    
    // Sauvegarder les données
    saveMembersToStorage();
    
    console.log('Membre modifié:', members[memberIndex]);
    alert('Membre modifié avec succès !');
    
    // Fermer la modal
    closeEditMemberModal();
    
    // Recharger l'affichage des membres
    loadMembersContent(selectedCommittee);
}

function deleteMember(memberId) {
    const member = (membersData[selectedCommittee] || []).find(m => m.id === memberId);
    
    if (!member) {
        alert('Membre non trouvé');
        return;
    }
    
    if (confirm(`Êtes-vous sûr de vouloir supprimer le membre "${member.name}" ?`)) {
        // Supprimer le membre
        const members = membersData[selectedCommittee] || [];
        const memberIndex = members.findIndex(m => m.id === memberId);
        
        if (memberIndex !== -1) {
            members.splice(memberIndex, 1);
            
            // Sauvegarder les données
            saveMembersToStorage();
            
            console.log('Membre supprimé:', member);
            alert('Membre supprimé avec succès !');
            
            // Fermer la modal si elle est ouverte
            closeEditMemberModal();
            
            // Recharger l'affichage des membres
            loadMembersContent(selectedCommittee);
        } else {
            alert('Erreur: Membre non trouvé');
        }
    }
}

// Fonction pour envoyer un message à un membre
function sendMessageToMember(memberId) {
    const member = (membersData[selectedCommittee] || []).find(m => m.id === memberId);
    
    if (!member) {
        alert('Membre non trouvé');
        return;
    }
    
    // Créer et afficher la modal de message
    const modalHTML = `
        <div id="send-message-modal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
            <div class="bg-white rounded-lg shadow-xl w-full max-w-lg mx-4">
                <!-- Header -->
                <div class="flex items-center justify-between p-6 border-b border-gray-200">
                    <div class="flex items-center space-x-3">
                        ${member.avatar ? `
                            <img src="${member.avatar}" alt="${member.name}" class="w-10 h-10 rounded-full object-cover" 
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <div class="w-10 h-10 rounded-full ${createInitialsAvatar(member.name).color} flex items-center justify-center text-white font-semibold text-sm" style="display: none;">
                                ${createInitialsAvatar(member.name).initials}
                            </div>
                        ` : `
                            <div class="w-10 h-10 rounded-full ${createInitialsAvatar(member.name).color} flex items-center justify-center text-white font-semibold text-sm">
                                ${createInitialsAvatar(member.name).initials}
                            </div>
                        `}
                        <div>
                            <h2 class="text-xl font-semibold text-gray-800">Envoyer un message</h2>
                            <p class="text-sm text-gray-500">à ${member.name}</p>
                        </div>
                    </div>
                    <button onclick="closeSendMessageModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <!-- Form -->
                <form id="send-message-form" class="p-6 space-y-4">
                    <input type="hidden" id="message-member-id" value="${memberId}">
                    
                    <!-- Sujet -->
                    <div>
                        <label for="message-subject" class="block text-sm font-medium text-gray-700 mb-2">Sujet</label>
                        <input type="text" id="message-subject" name="subject" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="Sujet du message">
                    </div>

                    <!-- Message -->
                    <div>
                        <label for="message-content" class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                        <textarea id="message-content" name="content" rows="4" required
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                  placeholder="Votre message..."></textarea>
                    </div>
                </form>

                <!-- Footer -->
                <div class="flex items-center justify-end space-x-3 p-6 border-t border-gray-200">
                    <button onclick="closeSendMessageModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Annuler
                    </button>
                    <button onclick="submitSendMessage()" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Envoyer
                    </button>
                </div>
            </div>
        </div>
    `;
    
    // Ajouter la modal au body
    document.body.insertAdjacentHTML('beforeend', modalHTML);
}

window.closeSendMessageModal = function() {
    const modal = document.getElementById('send-message-modal');
    if (modal) {
        modal.remove();
    }
}

window.submitSendMessage = function() {
    const form = document.getElementById('send-message-form');
    const formData = new FormData(form);
    
    // Validation basique
    if (!formData.get('subject') || !formData.get('content')) {
        alert('Veuillez remplir tous les champs');
        return;
    }
    
    const memberId = parseInt(document.getElementById('message-member-id').value);
    const member = (membersData[selectedCommittee] || []).find(m => m.id === memberId);
    
    if (!member) {
        alert('Membre non trouvé');
        return;
    }
    
    // Simulation d'envoi de message
    console.log('Message envoyé à:', member.name);
    console.log('Sujet:', formData.get('subject'));
    console.log('Contenu:', formData.get('content'));
    
    alert('Message envoyé avec succès !');
    closeSendMessageModal();
}

// Fonction pour afficher le menu d'un membre
window.showMemberMenu = function(memberId) {
    console.log('showMemberMenu appelé avec memberId:', memberId);
    console.log('selectedCommittee:', selectedCommittee);
    console.log('membersData:', membersData);
    
    const member = (membersData[selectedCommittee] || []).find(m => m.id === memberId);
    
    if (!member) {
        console.log('Membre non trouvé pour ID:', memberId);
        alert('Membre non trouvé');
        return;
    }
    
    // Créer et afficher le menu contextuel
    const menuHTML = `
        <div id="member-menu-${memberId}" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg z-50 border border-gray-200">
            <div class="py-1">
                <button onclick="editMember(${memberId})" class="flex items-center w-full px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                    <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    Modifier
                </button>
                <button onclick="sendMessageToMember(${memberId})" class="flex items-center w-full px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                    <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                    </svg>
                    Envoyer un message
                </button>
                <hr class="my-1">
                <button onclick="deleteMember(${memberId})" class="flex items-center w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                    <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                    Supprimer
                </button>
            </div>
        </div>
    `;
    
    // Supprimer les menus existants
    document.querySelectorAll('[id^="member-menu-"]').forEach(menu => menu.remove());
    
    // Ajouter le nouveau menu
    document.body.insertAdjacentHTML('beforeend', menuHTML);
    
    // Positionner le menu près du bouton qui l'a déclenché
    const button = event.target.closest('button');
    if (button) {
        const rect = button.getBoundingClientRect();
        const menu = document.getElementById(`member-menu-${memberId}`);
        if (menu) {
            menu.style.position = 'fixed';
            menu.style.top = `${rect.bottom + window.scrollY}px`;
            menu.style.left = `${rect.right - menu.offsetWidth + window.scrollX}px`;
        }
    }
    
    // Fermer le menu quand on clique ailleurs
    setTimeout(() => {
        document.addEventListener('click', function closeMenu(e) {
            if (!e.target.closest(`#member-menu-${memberId}`)) {
                document.getElementById(`member-menu-${memberId}`)?.remove();
                document.removeEventListener('click', closeMenu);
            }
        });
    }, 100);
}

// Fonction pour fermer tous les menus de membres
function closeAllMemberMenus() {
    document.querySelectorAll('[id^="member-menu-"]').forEach(menu => menu.remove());
}

// Ajouter un event listener pour fermer les menus quand on clique ailleurs
document.addEventListener('click', function(e) {
    if (!e.target.closest('[id^="member-menu-"]')) {
        closeAllMemberMenus();
    }
});

// Charger les données de calendrier au démarrage
loadCalendarFromStorage();

// Données du calendrier par comité (données par défaut)
window.calendarData = {
    'audit': [
        {
            id: 1,
            title: 'Réunion d\'audit Q4',
            description: 'Révision des rapports d\'audit du quatrième trimestre',
            start: '2024-01-20T09:00:00Z',
            end: '2024-01-20T11:00:00Z',
            type: 'meeting',
            priority: 'high',
            attendees: [1, 2, 3],
            location: 'Salle de conférence A',
            status: 'confirmed'
        },
        {
            id: 2,
            title: 'Présentation des résultats',
            description: 'Présentation des résultats d\'audit aux parties prenantes',
            start: '2024-01-25T14:00:00Z',
            end: '2024-01-25T16:00:00Z',
            type: 'presentation',
            priority: 'medium',
            attendees: [1, 2],
            location: 'Auditorium principal',
            status: 'pending'
        },
        {
            id: 3,
            title: 'Formation contrôle interne',
            description: 'Session de formation sur les nouvelles procédures de contrôle',
            start: '2024-01-30T10:00:00Z',
            end: '2024-01-30T17:00:00Z',
            type: 'training',
            priority: 'low',
            attendees: [2, 3],
            location: 'Salle de formation B',
            status: 'confirmed'
        }
    ],
    'governance': [
        {
            id: 4,
            title: 'Conseil de gouvernance',
            description: 'Réunion mensuelle du conseil de gouvernance',
            start: '2024-01-22T13:00:00Z',
            end: '2024-01-22T15:00:00Z',
            type: 'meeting',
            priority: 'high',
            attendees: [4, 5],
            location: 'Salle du conseil',
            status: 'confirmed'
        },
        {
            id: 5,
            title: 'Révision des politiques',
            description: 'Révision et mise à jour des politiques de gouvernance',
            start: '2024-01-28T09:00:00Z',
            end: '2024-01-28T12:00:00Z',
            type: 'review',
            priority: 'medium',
            attendees: [4],
            location: 'Bureau du président',
            status: 'pending'
        }
    ],
    'strategic': [
        {
            id: 6,
            title: 'Planification stratégique 2024',
            description: 'Session de planification stratégique pour l\'année 2024',
            start: '2024-01-24T08:00:00Z',
            end: '2024-01-24T18:00:00Z',
            type: 'planning',
            priority: 'high',
            attendees: [6, 7],
            location: 'Centre de conférences',
            status: 'confirmed'
        },
        {
            id: 7,
            title: 'Analyse de marché',
            description: 'Présentation de l\'analyse de marché trimestrielle',
            start: '2024-01-29T14:00:00Z',
            end: '2024-01-29T16:00:00Z',
            type: 'presentation',
            priority: 'medium',
            attendees: [6, 7],
            location: 'Salle de réunion stratégique',
            status: 'confirmed'
        }
    ],
    'board': [
        {
            id: 8,
            title: 'Conseil d\'administration',
            description: 'Réunion ordinaire du conseil d\'administration',
            start: '2024-01-26T10:00:00Z',
            end: '2024-01-26T12:00:00Z',
            type: 'meeting',
            priority: 'high',
            attendees: [8, 9],
            location: 'Salle du conseil d\'administration',
            status: 'confirmed'
        },
        {
            id: 9,
            title: 'Approbation du budget',
            description: 'Réunion d\'approbation du budget annuel',
            start: '2024-01-31T09:00:00Z',
            end: '2024-01-31T11:00:00Z',
            type: 'approval',
            priority: 'high',
            attendees: [8, 9],
            location: 'Salle de réunion exécutive',
            status: 'pending'
        }
    ]
};