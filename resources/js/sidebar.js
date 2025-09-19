export default function sidebarData() {
    return {
        isCollapsed: false,
        mobileSidebarOpen: false,
        navigationItems: [
            {
                label: 'Tableau de Bord',
                path: '/dashboard',
                icon: 'BarChart3',
                tooltip: 'Vue d\'ensemble stratégique et métriques de gouvernance'
            },
            {
                label: 'Espaces Instances de Gouvernance',
                path: '/committees',
                icon: 'Users',
                tooltip: 'Espaces dédiés par instance avec fonctionnalités adaptées'
            },
            {
                label: 'Gestion Documents',
                path: '/documents',
                icon: 'FileText',
                tooltip: 'Hub centralisé pour tous les documents de gouvernance'
            },
            {
                label: 'Réunions',
                path: '/meetings',
                icon: 'Calendar',
                tooltip: 'Gestion complète du cycle de vie des réunions'
            },
            {
                label: 'Suivi des Recommandations',
                path: '/action-items',
                icon: 'CheckSquare',
                tooltip: 'Suivi des recommandations et responsabilités'
            }
        ],
        toggleCollapse() {
            this.isCollapsed = !this.isCollapsed;
        },
        toggleNotifications() {
            console.log('Ouvrir notifications');
        },
        isActive(path) {
            if (path === '/committee-workspaces') {
                return window.location.pathname.startsWith('/committee-workspaces');
            }
            return window.location.pathname === path || window.location.pathname.startsWith(path + '/');
        }
    };
}
