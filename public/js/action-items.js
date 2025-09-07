/**
 * Action Items Management JavaScript
 * Gère les interactions AJAX pour le système de suivi des actions
 */

// Simple initialization function
function initializeActionItems() {
    // Filter toggle functionality
    const filterToggle = document.getElementById('filterToggle');
    const advancedFilters = document.getElementById('advancedFilters');
    const filterIcon = document.getElementById('filterIcon');
    
    if (filterToggle) {
        filterToggle.addEventListener('click', function(e) {
            e.preventDefault();
            
            if (advancedFilters && filterIcon) {
                const isVisible = advancedFilters.style.display !== 'none';
                advancedFilters.style.display = isVisible ? 'none' : 'block';
                filterIcon.style.transform = isVisible ? 'rotate(0deg)' : 'rotate(180deg)';
            }
        });
    }
    
    // Auto-submit filters
    const filterInputs = document.querySelectorAll('#advancedFilters select');
    filterInputs.forEach((input) => {
        input.addEventListener('change', function(e) {
            if (this.name !== 'startDate' && this.name !== 'endDate') {
                this.closest('form').submit();
            }
        });
    });
    
    // Preset selector functionality
    const presetSelect = document.getElementById('presetSelect');
    if (presetSelect) {
        presetSelect.addEventListener('change', function() {
            const selectedPreset = this.value;
            if (selectedPreset) {
                // Define preset filters (exactly as in React)
                const presets = {
                    'Actions en retard': { dateRange: 'overdue', status: 'all' },
                    'Priorité critique': { priority: 'critique', status: 'all' }
                };
                
                const preset = presets[selectedPreset];
                if (preset) {
                    // Build URL with preset filters
                    const url = new URL(window.location);
                    
                    // Clear existing filters
                    url.searchParams.delete('search');
                    url.searchParams.delete('committee');
                    url.searchParams.delete('status');
                    url.searchParams.delete('priority');
                    url.searchParams.delete('assignee');
                    url.searchParams.delete('dateRange');
                    url.searchParams.delete('startDate');
                    url.searchParams.delete('endDate');
                    
                    // Apply preset filters
                    Object.keys(preset).forEach(key => {
                        url.searchParams.set(key, preset[key]);
                    });
                    
                    // Redirect to filtered URL
                    window.location.href = url.toString();
                }
            }
        });
    }
    
    // Auto-open advanced filters if any filters are active (like in React)
    const urlParams = new URLSearchParams(window.location.search);
    const hasActiveFilters = urlParams.get('search') || 
                           urlParams.get('committee') || 
                           urlParams.get('status') || 
                           urlParams.get('priority') || 
                           urlParams.get('assignee') || 
                           urlParams.get('dateRange');
    
    if (hasActiveFilters && advancedFilters) {
        advancedFilters.style.display = 'block';
        if (filterIcon) {
            filterIcon.style.transform = 'rotate(180deg)';
        }
    }
    
    // Show/hide clear filters button based on active filters
    const clearFiltersBtn = document.getElementById('clearFilters');
    if (clearFiltersBtn) {
        if (hasActiveFilters) {
            clearFiltersBtn.style.display = 'inline-flex';
        } else {
            clearFiltersBtn.style.display = 'none';
        }
        
        // Add click event for clear filters button
        clearFiltersBtn.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Build URL without any filters
            const url = new URL(window.location);
            url.searchParams.delete('search');
            url.searchParams.delete('committee');
            url.searchParams.delete('status');
            url.searchParams.delete('priority');
            url.searchParams.delete('assignee');
            url.searchParams.delete('dateRange');
            url.searchParams.delete('startDate');
            url.searchParams.delete('endDate');
            
            // Redirect to clean URL
            window.location.href = url.toString();
        });
    }
    
    // Update active filters count
    const activeFiltersCount = document.getElementById('activeFiltersCount');
    if (activeFiltersCount) {
        let count = 0;
        if (urlParams.get('search')) count++;
        if (urlParams.get('committee')) count++;
        if (urlParams.get('status')) count++;
        if (urlParams.get('priority')) count++;
        if (urlParams.get('assignee')) count++;
        if (urlParams.get('dateRange')) count++;
        
        if (count > 0) {
            activeFiltersCount.textContent = count;
            activeFiltersCount.style.display = 'inline';
        } else {
            activeFiltersCount.style.display = 'none';
        }
    }
    
    // Sort buttons functionality
    const sortButtons = document.querySelectorAll('[data-sort]');
    sortButtons.forEach(button => {
        button.addEventListener('click', function() {
            const sortField = this.getAttribute('data-sort');
            const currentSort = urlParams.get('sort') || 'due_date';
            const currentOrder = urlParams.get('order') || 'asc';
            
            // Build URL with new sort parameters
            const url = new URL(window.location);
            
            if (currentSort === sortField) {
                // Toggle order if same field
                url.searchParams.set('order', currentOrder === 'asc' ? 'desc' : 'asc');
            } else {
                // Set new field with ascending order
                url.searchParams.set('sort', sortField);
                url.searchParams.set('order', 'asc');
            }
            
            // Redirect to sorted URL
            window.location.href = url.toString();
        });
    });
    
    // Update sort button styles based on current sort
    const currentSort = urlParams.get('sort') || 'due_date';
    const currentOrder = urlParams.get('order') || 'asc';
    
    sortButtons.forEach(button => {
        const sortField = button.getAttribute('data-sort');
        const isActive = currentSort === sortField;
        
        if (isActive) {
            // Active button style (like React Button variant="default")
            button.className = 'inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium h-9 px-3 bg-blue-800 text-white hover:bg-blue-700 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 focus-visible:ring-offset-2';
            
            // Add sort direction icon
            const icon = currentOrder === 'asc' ? 
                '<svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path></svg>' :
                '<svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>';
            
            // Remove existing icon and add new one
            const existingIcon = button.querySelector('svg');
            if (existingIcon) {
                existingIcon.remove();
            }
            button.insertAdjacentHTML('beforeend', icon);
        } else {
            // Inactive button style (like React Button variant="ghost")
            button.className = 'inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium h-9 px-3 hover:bg-gray-100 hover:text-gray-900 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 focus-visible:ring-offset-2';
            
            // Remove any existing icon
            const existingIcon = button.querySelector('svg');
            if (existingIcon) {
                existingIcon.remove();
            }
        }
    });
    
    // Action selection functionality
    const selectedItems = new Set();
    const actionCheckboxes = document.querySelectorAll('.action-checkbox');
    const selectAllCheckbox = document.getElementById('selectAll');
    const bulkActionsBar = document.getElementById('bulkActionsBar');
    const selectedCount = document.getElementById('selectedCount');
    
    console.log('Selection elements found:', {
        actionCheckboxes: actionCheckboxes.length,
        selectAllCheckbox: !!selectAllCheckbox,
        bulkActionsBar: !!bulkActionsBar,
        selectedCount: !!selectedCount
    });
    
    // Individual checkbox selection
    actionCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            console.log('Individual checkbox changed:', this.value, this.checked);
            const actionId = this.value;
            
            if (this.checked) {
                selectedItems.add(actionId);
                // Add selection styling to card
                this.closest('.action-item-card').classList.add('bg-sky-50', 'border-sky-300');
            } else {
                selectedItems.delete(actionId);
                // Remove selection styling from card
                this.closest('.action-item-card').classList.remove('bg-sky-50', 'border-sky-300');
            }
            
            updateBulkActionsVisibility();
            updateSelectAllCheckbox();
        });
    });
    
    // Select all functionality
    if (selectAllCheckbox) {
        console.log('Adding select all event listener');
        selectAllCheckbox.addEventListener('change', function() {
            console.log('Select all changed:', this.checked);
            if (this.checked) {
                // Select all visible checkboxes
                actionCheckboxes.forEach(checkbox => {
                    checkbox.checked = true;
                    selectedItems.add(checkbox.value);
                    checkbox.closest('.action-item-card').classList.add('bg-sky-50', 'border-sky-300');
                });
            } else {
                // Deselect all checkboxes
                actionCheckboxes.forEach(checkbox => {
                    checkbox.checked = false;
                    selectedItems.delete(checkbox.value);
                    checkbox.closest('.action-item-card').classList.remove('bg-sky-50', 'border-sky-300');
                });
            }
            
            updateBulkActionsVisibility();
        });
    } else {
        console.error('Select all checkbox not found!');
    }
    
    // Update bulk actions visibility
    function updateBulkActionsVisibility() {
        if (bulkActionsBar && selectedCount) {
            if (selectedItems.size > 0) {
                bulkActionsBar.style.display = 'flex';
                selectedCount.textContent = `${selectedItems.size} sélectionnés`;
            } else {
                bulkActionsBar.style.display = 'none';
            }
        }
    }
    
    // Update select all checkbox state
    function updateSelectAllCheckbox() {
        if (selectAllCheckbox && actionCheckboxes.length > 0) {
            const allChecked = Array.from(actionCheckboxes).every(checkbox => checkbox.checked);
            const someChecked = Array.from(actionCheckboxes).some(checkbox => checkbox.checked);
            
            selectAllCheckbox.checked = allChecked;
            selectAllCheckbox.indeterminate = someChecked && !allChecked;
        }
    }
    
    // Action item card click (for detail view)
    const actionItemCards = document.querySelectorAll('.action-item-card');
    console.log('Action item cards found:', actionItemCards.length);
    
    actionItemCards.forEach((card, index) => {
        console.log(`Card ${index}:`, card.getAttribute('data-action-id'));
        
        card.addEventListener('click', function(e) {
            // Don't trigger if clicking on checkbox
            if (e.target.type === 'checkbox') {
                console.log('Checkbox clicked, ignoring card click');
                return;
            }
            
            const actionId = this.getAttribute('data-action-id');
            console.log('Card clicked:', actionId);
            
            // Remove active class from all cards
            actionItemCards.forEach(c => c.classList.remove('bg-blue-50', 'border-blue-800', 'shadow-sm'));
            
            // Add active class to clicked card
            this.classList.add('bg-blue-50', 'border-blue-800', 'shadow-sm');
            
            // Load action detail via AJAX
            loadActionDetail(actionId);
        });
    });
    
    // Function to load action detail
    function loadActionDetail(actionId) {
        const detailPanel = document.getElementById('detailPanel');
        if (!detailPanel) {
            console.error('Detail panel not found');
            return;
        }

        detailPanel.innerHTML = '<div class="flex items-center justify-center h-full"><div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-800"></div></div>';

        fetch(`/action-items/${actionId}/detail-panel`)
            .then(response => response.text())
            .then(html => {
                detailPanel.innerHTML = html;
                // Re-attach event listeners for the new content
                attachDetailPanelEvents(actionId);
            })
            .catch(error => {
                console.error('Error loading action detail:', error);
                detailPanel.innerHTML = '<div class="flex items-center justify-center h-full text-red-600">Erreur lors du chargement</div>';
            });
    }

    // Function to attach event listeners to detail panel elements
    function attachDetailPanelEvents(actionId) {
        // Edit button functionality
        const editButton = document.querySelector('[data-action="edit"]');
        if (editButton) {
            editButton.addEventListener('click', () => {
                window.location.href = `/action-items/${actionId}/edit`;
            });
        }

        // Delete button functionality
        const deleteButton = document.querySelector('[data-action="delete"]');
        if (deleteButton) {
            deleteButton.addEventListener('click', () => {
                if (confirm('Êtes-vous sûr de vouloir supprimer cette action ? Cette action est irréversible.')) {
                    deleteAction(actionId);
                }
            });
        }

        // Add attachment button functionality
        const addAttachmentButton = document.querySelector('[data-action="add-attachment"]');
        if (addAttachmentButton) {
            addAttachmentButton.addEventListener('click', () => {
                // Create file input
                const fileInput = document.createElement('input');
                fileInput.type = 'file';
                fileInput.multiple = true;
                fileInput.accept = '.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.jpg,.jpeg,.png,.gif';
                
                fileInput.addEventListener('change', (e) => {
                    if (e.target.files.length > 0) {
                        uploadAttachments(actionId, e.target.files);
                    }
                });
                
                fileInput.click();
            });
        }

        // Download attachment buttons functionality
        const downloadButtons = document.querySelectorAll('[data-action="download-attachment"]');
        downloadButtons.forEach(button => {
            button.addEventListener('click', () => {
                const filePath = button.getAttribute('data-file-path');
                const filename = button.getAttribute('data-filename');
                downloadAttachment(filePath, filename);
            });
        });

        // Progress buttons functionality
        const minusButton = document.querySelector('[data-action="progress-minus"]');
        const plusButton = document.querySelector('[data-action="progress-plus"]');
        
        if (minusButton) {
            minusButton.addEventListener('click', () => updateProgress(actionId, -10));
        }
        
        if (plusButton) {
            plusButton.addEventListener('click', () => updateProgress(actionId, 10));
        }

        // Comment form functionality
        const commentForm = document.getElementById('commentForm');
        if (commentForm) {
            commentForm.addEventListener('submit', (e) => {
                e.preventDefault();
                addComment(actionId);
            });
        }

        // Comment send button functionality
        const sendCommentButton = document.querySelector('[data-action="send-comment"]');
        if (sendCommentButton) {
            sendCommentButton.addEventListener('click', () => {
                addComment(actionId);
            });
        }
    }

    // Function to update progress
    function updateProgress(actionId, change) {
        fetch(`/action-items/${actionId}/update-progress`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                change: change
            })
        })
        .then(response => {
            console.log('Progress update response status:', response.status);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.text().then(text => {
                try {
                    return JSON.parse(text);
                } catch (e) {
                    console.error('Failed to parse JSON:', text);
                    throw new Error('Invalid JSON response');
                }
            });
        })
        .then(data => {
            console.log('Progress update response data:', data);
            if (data.success) {
                // Reload the detail panel
                loadActionDetail(actionId);
            } else {
                alert('Erreur lors de la mise à jour de la progression');
            }
        })
        .catch(error => {
            console.error('Progress update error:', error);
            alert('Erreur lors de la mise à jour de la progression');
        });
    }

    // Function to add comment
    function addComment(actionId) {
        const commentText = document.getElementById('newComment');
        if (!commentText || !commentText.value.trim()) return;

        fetch(`/action-items/${actionId}/add-comment`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                content: commentText.value.trim()
            })
        })
        .then(response => {
            console.log('Add comment response status:', response.status);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.text().then(text => {
                try {
                    return JSON.parse(text);
                } catch (e) {
                    console.error('Failed to parse JSON:', text);
                    throw new Error('Invalid JSON response');
                }
            });
        })
        .then(data => {
            console.log('Add comment response data:', data);
            if (data.success) {
                // Clear the input
                commentText.value = '';
                // Reload the detail panel
                loadActionDetail(actionId);
            } else {
                alert('Erreur lors de l\'ajout du commentaire');
            }
        })
        .catch(error => {
            console.error('Add comment error:', error);
            alert('Erreur lors de l\'ajout du commentaire');
        });
    }
    
    // Bulk actions functionality
    const bulkActionButtons = document.querySelectorAll('[data-action]');
    console.log('Bulk action buttons found:', bulkActionButtons.length);
    bulkActionButtons.forEach((button, index) => {
        console.log(`Button ${index}:`, button.getAttribute('data-action'));
    });
    
    bulkActionButtons.forEach(button => {
        button.addEventListener('click', function() {
            const actionType = this.getAttribute('data-action');
            console.log('Bulk action clicked:', actionType);
            console.log('Selected items size:', selectedItems.size);
            
            if (selectedItems.size === 0) {
                alert('Veuillez sélectionner au moins une action');
                return;
            }
            
            // Show bulk actions modal
            console.log('About to call showBulkActionsModal...');
            showBulkActionsModal(actionType);
            console.log('showBulkActionsModal called');
        });
    });
    
    // Show bulk actions modal
    function showBulkActionsModal(actionType) {
        console.log('=== SHOWING BULK ACTIONS MODAL ===');
        console.log('Action type:', actionType);
        console.log('Selected items:', selectedItems.size);
        
        // Create a simple working modal
        const simpleModal = document.createElement('div');
        simpleModal.id = 'simpleBulkModal';
        simpleModal.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            backdrop-filter: blur(4px);
        `;
        
        const modalContent = document.createElement('div');
        modalContent.style.cssText = `
            background: white;
            border-radius: 12px;
            max-width: 480px;
            width: 90%;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            border: 1px solid #e5e7eb;
            overflow: hidden;
        `;
        
        // Create title
        const title = document.createElement('h3');
        title.textContent = actionType === 'assign' ? 'Assigner en masse' : 
                           actionType === 'status' ? 'Modifier le statut' : 'Modifier la priorité';
        title.style.cssText = 'font-size: 20px; font-weight: 600; color: #111827; margin: 0;';
        
        // Create content based on action type
        let content = '';
        if (actionType === 'assign') {
            // Get users from the page (they should be available in the global scope)
            const users = window.users || [];
            console.log('Available users:', users);
            
            if (users.length > 0) {
                content = `
                    <div style="margin-bottom: 24px;">
                        <label style="display: block; margin-bottom: 12px; font-weight: 500; color: #374151; font-size: 14px;">Assigner à</label>
                        <div style="space-y: 8px;">
                            ${users.map(user => `
                                <label style="display: flex; align-items: center; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; cursor: pointer; transition: all 0.2s; hover:border-color: #3b82f6; hover:bg-color: #f8fafc;">
                                    <input type="radio" name="assignee" value="${user.id}" style="margin-right: 12px; width: 16px; height: 16px; accent-color: #3b82f6;">
                                    <div style="display: flex; align-items: center;">
                                        <div style="width: 32px; height: 32px; background: #3b82f6; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 12px;">
                                            <span style="color: white; font-weight: 500; font-size: 14px;">${user.name.charAt(0).toUpperCase()}</span>
                                        </div>
                                        <div>
                                            <div style="font-weight: 500; color: #111827; font-size: 14px;">${user.name}</div>
                                            <div style="color: #6b7280; font-size: 12px;">${user.role || 'Membre'}</div>
                                        </div>
                                    </div>
                                </label>
                            `).join('')}
                        </div>
                    </div>
                `;
            } else {
                // Fallback if no users available
                content = `
                    <div style="margin-bottom: 24px;">
                        <label style="display: block; margin-bottom: 12px; font-weight: 500; color: #374151; font-size: 14px;">Assigner à</label>
                        <p style="color: #6b7280; font-style: italic; padding: 12px; background: #f9fafb; border-radius: 8px;">Aucun utilisateur disponible</p>
                    </div>
                `;
            }
        } else if (actionType === 'status') {
            content = `
                <div style="margin-bottom: 24px;">
                    <label style="display: block; margin-bottom: 12px; font-weight: 500; color: #374151; font-size: 14px;">Nouveau statut</label>
                    <div style="space-y: 8px;">
                        <label style="display: flex; align-items: center; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; cursor: pointer; transition: all 0.2s; hover:border-color: #3b82f6; hover:bg-color: #f8fafc;">
                            <input type="radio" name="status" value="nouveau" style="margin-right: 12px; width: 16px; height: 16px; accent-color: #3b82f6;">
                            <span style="padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 500; background: #dbeafe; color: #1e40af;">Nouveau</span>
                        </label>
                        <label style="display: flex; align-items: center; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; cursor: pointer; transition: all 0.2s; hover:border-color: #3b82f6; hover:bg-color: #f8fafc;">
                            <input type="radio" name="status" value="en_cours" style="margin-right: 12px; width: 16px; height: 16px; accent-color: #3b82f6;">
                            <span style="padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 500; background: #fef3c7; color: #d97706;">En cours</span>
                        </label>
                        <label style="display: flex; align-items: center; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; cursor: pointer; transition: all 0.2s; hover:border-color: #3b82f6; hover:bg-color: #f8fafc;">
                            <input type="radio" name="status" value="terminé" style="margin-right: 12px; width: 16px; height: 16px; accent-color: #3b82f6;">
                            <span style="padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 500; background: #d1fae5; color: #059669;">Terminé</span>
                        </label>
                    </div>
                </div>
            `;
        } else if (actionType === 'priority') {
            content = `
                <div style="margin-bottom: 24px;">
                    <label style="display: block; margin-bottom: 12px; font-weight: 500; color: #374151; font-size: 14px;">Nouvelle priorité</label>
                    <div style="space-y: 8px;">
                        <label style="display: flex; align-items: center; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; cursor: pointer; transition: all 0.2s; hover:border-color: #3b82f6; hover:bg-color: #f8fafc;">
                            <input type="radio" name="priority" value="critique" style="margin-right: 12px; width: 16px; height: 16px; accent-color: #3b82f6;">
                            <span style="padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 500; background: #fee2e2; color: #dc2626; border: 1px solid #fecaca;">Critique</span>
                        </label>
                        <label style="display: flex; align-items: center; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; cursor: pointer; transition: all 0.2s; hover:border-color: #3b82f6; hover:bg-color: #f8fafc;">
                            <input type="radio" name="priority" value="élevée" style="margin-right: 12px; width: 16px; height: 16px; accent-color: #3b82f6;">
                            <span style="padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 500; background: #fed7aa; color: #ea580c; border: 1px solid #fed7aa;">Élevée</span>
                        </label>
                        <label style="display: flex; align-items: center; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; cursor: pointer; transition: all 0.2s; hover:border-color: #3b82f6; hover:bg-color: #f8fafc;">
                            <input type="radio" name="priority" value="moyenne" style="margin-right: 12px; width: 16px; height: 16px; accent-color: #3b82f6;">
                            <span style="padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 500; background: #fef3c7; color: #d97706; border: 1px solid #fef3c7;">Moyenne</span>
                        </label>
                    </div>
                </div>
            `;
        }
        
        // Create comment field
        const commentField = `
            <div style="margin-bottom: 24px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 500; color: #374151; font-size: 14px;">Commentaire (optionnel)</label>
                <textarea id="simpleComment" rows="3" style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; resize: vertical; font-size: 14px; font-family: inherit; transition: border-color 0.2s; focus:outline-none; focus:border-color: #3b82f6;" placeholder="Ajouter un commentaire pour cette action..."></textarea>
            </div>
        `;
        
        // Create buttons
        const buttons = `
            <div style="display: flex; justify-content: flex-end; gap: 12px;">
                <button id="simpleCancelBtn" style="padding: 10px 20px; border: 1px solid #d1d5db; background: white; border-radius: 8px; cursor: pointer; font-size: 14px; font-weight: 500; color: #374151; transition: all 0.2s; hover:bg-color: #f9fafb; hover:border-color: #9ca3af;">Annuler</button>
                <button id="simpleApplyBtn" style="padding: 10px 20px; background: #3b82f6; color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 14px; font-weight: 500; transition: all 0.2s; hover:bg-color: #2563eb; focus:outline-none; focus:ring-2; focus:ring-color: #3b82f6; focus:ring-offset-2;">Appliquer</button>
            </div>
        `;
        
        modalContent.innerHTML = `
            <div style="padding: 24px; border-bottom: 1px solid #e5e7eb;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <h3 style="margin: 0; font-size: 20px; font-weight: 600; color: #111827;">${title.textContent}</h3>
                    <button id="simpleCloseBtn" style="background: none; border: none; font-size: 24px; cursor: pointer; color: #6b7280; padding: 4px; border-radius: 4px; transition: all 0.2s; hover:bg-color: #f3f4f6; hover:color: #374151;">✕</button>
                </div>
            </div>
            <div style="padding: 24px;">
                ${content}
                ${commentField}
                ${buttons}
            </div>
        `;
        
        simpleModal.appendChild(modalContent);
        document.body.appendChild(simpleModal);
        
        console.log('Simple modal created and added to DOM');
        
        // Add event listeners
        const closeBtn = document.getElementById('simpleCloseBtn');
        const cancelBtn = document.getElementById('simpleCancelBtn');
        const applyBtn = document.getElementById('simpleApplyBtn');
        
        function closeSimpleModal() {
            console.log('Closing simple modal');
            simpleModal.remove();
        }
        
        if (closeBtn) {
            closeBtn.onclick = function() {
                console.log('Simple close button clicked');
                closeSimpleModal();
            };
        }
        
        if (cancelBtn) {
            cancelBtn.onclick = function() {
                console.log('Simple cancel button clicked');
                closeSimpleModal();
            };
        }
        
        if (applyBtn) {
            applyBtn.onclick = function() {
                console.log('Simple apply button clicked');
                
                // Get selected value
                let selectedValue = '';
                if (actionType === 'assign') {
                    const radio = document.querySelector('input[name="assignee"]:checked');
                    selectedValue = radio ? radio.value : '';
                    console.log('Assignee radio found:', !!radio, 'Value:', selectedValue);
                } else if (actionType === 'status') {
                    const radio = document.querySelector('input[name="status"]:checked');
                    selectedValue = radio ? radio.value : '';
                    console.log('Status radio found:', !!radio, 'Value:', selectedValue);
                } else if (actionType === 'priority') {
                    const radio = document.querySelector('input[name="priority"]:checked');
                    selectedValue = radio ? radio.value : '';
                    console.log('Priority radio found:', !!radio, 'Value:', selectedValue);
                }
                
                const comment = document.getElementById('simpleComment') ? document.getElementById('simpleComment').value : '';
                console.log('Comment value:', comment);
                
                if (!selectedValue) {
                    alert('Veuillez sélectionner une valeur avant d\'appliquer l\'action.');
                    return;
                }
                
                console.log('Applying simple bulk action:', { actionType, selectedValue, comment });
                
                // Apply the action
                applyBulkAction(actionType, selectedValue, comment);
                closeSimpleModal();
            };
        }
        
        // Close on background click
        simpleModal.onclick = function(e) {
            if (e.target === simpleModal) {
                console.log('Simple modal background clicked');
                closeSimpleModal();
            }
        };
        
        console.log('Simple modal setup complete');
    }
    
    // Apply bulk action
    function applyBulkAction(actionType, value, comment) {
        console.log('=== APPLYING BULK ACTION ===');
        console.log('Action type:', actionType);
        console.log('Value:', value);
        console.log('Comment:', comment);
        console.log('Selected items:', Array.from(selectedItems));
        
        // Prepare data for AJAX request
        const data = {
            action_type: actionType,
            value: value,
            comment: comment,
            action_ids: Array.from(selectedItems),
            _token: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        };
        
        console.log('Sending AJAX request with data:', data);
        
        // Send AJAX request
        fetch('/action-items/bulk-update', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(data => {
            console.log('Bulk action response:', data);
            if (data.success) {
                alert(`Action ${actionType} appliquée avec succès à ${selectedItems.size} éléments!`);
                // Reload the page to show updated data
                window.location.reload();
            } else {
                alert('Erreur lors de l\'application de l\'action: ' + (data.message || 'Erreur inconnue'));
            }
        })
        .catch(error => {
            console.error('Error applying bulk action:', error);
            alert('Erreur lors de l\'application de l\'action: ' + error.message);
        });
    }
}

// Function to delete action
function deleteAction(actionId) {
    fetch(`/action-items/${actionId}/delete-ajax`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => {
        if (response.ok) {
            // Redirect to action items list
            window.location.href = '/action-items';
        } else {
            alert('Erreur lors de la suppression de l\'action');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Erreur lors de la suppression de l\'action');
    });
}

// Function to edit comment
function editComment(commentId, currentContent) {
    const commentElement = document.querySelector(`[data-comment-id="${commentId}"]`);
    const contentDiv = commentElement.querySelector('.comment-content');
    const editForm = commentElement.querySelector('.comment-edit-form');
    const textarea = editForm.querySelector('textarea');
    
    // Hide content, show edit form
    contentDiv.classList.add('hidden');
    editForm.classList.remove('hidden');
    textarea.value = currentContent;
    textarea.focus();
}

// Function to save comment edit
function saveCommentEdit(commentId, actionId) {
    const commentElement = document.querySelector(`[data-comment-id="${commentId}"]`);
    const textarea = commentElement.querySelector('.comment-edit-form textarea');
    const newContent = textarea.value.trim();
    
    if (!newContent) {
        alert('Le commentaire ne peut pas être vide');
        return;
    }
    
    fetch(`/action-items/${actionId}/comments/${commentId}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            content: newContent
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update the content and hide edit form
            const contentDiv = commentElement.querySelector('.comment-content p');
            contentDiv.textContent = newContent;
            
            const contentDivParent = commentElement.querySelector('.comment-content');
            const editForm = commentElement.querySelector('.comment-edit-form');
            
            contentDivParent.classList.remove('hidden');
            editForm.classList.add('hidden');
        } else {
            alert('Erreur lors de la modification du commentaire');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Erreur lors de la modification du commentaire');
    });
}

// Function to cancel comment edit
function cancelCommentEdit(commentId) {
    const commentElement = document.querySelector(`[data-comment-id="${commentId}"]`);
    const contentDiv = commentElement.querySelector('.comment-content');
    const editForm = commentElement.querySelector('.comment-edit-form');
    
    contentDiv.classList.remove('hidden');
    editForm.classList.add('hidden');
}

// Function to delete comment
function deleteComment(commentId, actionId) {
    if (!confirm('Êtes-vous sûr de vouloir supprimer ce commentaire ?')) {
        return;
    }
    
    fetch(`/action-items/${actionId}/comments/${commentId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Remove the comment element from DOM
            const commentElement = document.querySelector(`[data-comment-id="${commentId}"]`);
            commentElement.remove();
            
            // Update comment count in detail panel
            const commentCount = document.querySelector('#commentsList').children.length;
            const commentTitle = document.querySelector('h3');
            if (commentTitle) commentTitle.textContent = `Commentaires (${commentCount})`;
            
            // Also try to update the meetings action card counter if Alpine component exists
            if (window.meetingsApp && Array.isArray(window.meetingsApp.actionItems)) {
                const idx = window.meetingsApp.actionItems.findIndex(a => a.id === actionId);
                if (idx !== -1) {
                    window.meetingsApp.actionItems[idx].comments = Math.max(0, (window.meetingsApp.actionItems[idx].comments || 1) - 1);
                }
            }
        } else {
            alert('Erreur lors de la suppression du commentaire');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Erreur lors de la suppression du commentaire');
    });
}

// Function to upload attachments
function uploadAttachments(actionId, files) {
    console.log('Starting upload for action:', actionId);
    console.log('Files to upload:', files);
    
    const formData = new FormData();
    formData.append('action_id', actionId);
    
    for (let i = 0; i < files.length; i++) {
        formData.append('attachments[]', files[i]);
        console.log('Added file:', files[i].name, 'Size:', files[i].size);
    }
    
    console.log('Sending request to:', `/action-items/${actionId}/attachments`);
    
    fetch(`/action-items/${actionId}/attachments`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: formData
    })
    .then(response => {
        console.log('Response status:', response.status);
        console.log('Response headers:', response.headers);
        return response.json();
    })
    .then(data => {
        console.log('Response data:', data);
        if (data.success) {
            // Reload the page to show new attachments
            window.location.reload();
        } else {
            alert('Erreur lors de l\'upload des fichiers: ' + (data.message || 'Erreur inconnue'));
        }
    })
    .catch(error => {
        console.error('Upload error:', error);
        alert('Erreur lors de l\'upload des fichiers: ' + error.message);
    });
}

// Function to download attachment
function downloadAttachment(filePath, filename) {
    console.log('Downloading file:', filePath, 'as:', filename);
    
    // Use direct link to stored file instead of route
    const directUrl = `/storage/${filePath}`;
    
    console.log('Direct download URL:', directUrl);
    
    // Create a direct download link
    const link = document.createElement('a');
    link.href = directUrl;
    link.download = filename;
    link.target = '_blank';
    
    // Add click event to handle errors
    link.addEventListener('click', function(e) {
        // Check if file exists by making a HEAD request
        fetch(directUrl, { method: 'HEAD' })
        .then(response => {
            if (!response.ok) {
                e.preventDefault();
                alert('Fichier non trouvé ou inaccessible');
            }
        })
        .catch(error => {
            e.preventDefault();
            console.error('Download error:', error);
            alert('Erreur lors du téléchargement: ' + error.message);
        });
    });
    
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    initializeActionItems();
});

// Also try to initialize immediately if DOM is already loaded
if (document.readyState === 'loading') {
    // DOM still loading, waiting for DOMContentLoaded
} else {
    initializeActionItems();
} 