/**
 * ============================================
 * JAVASCRIPT - PLATEFORME DE PUBLICATIONS SCIENTIFIQUES
 * ============================================
 */

// ============================================
// UTILITY FUNCTIONS
// ============================================

/**
 * Initialise toutes les fonctionnalités JavaScript
 */
document.addEventListener('DOMContentLoaded', function() {
    initTableSearch();
    initTableSort();
    initDeleteButtons();
    initFormValidation();
    addFadeInAnimation();
});

// ============================================
// TABLE SEARCH FUNCTIONALITY
// ============================================

function initTableSearch() {
    const searchInputs = document.querySelectorAll('#tableSearch');
    
    searchInputs.forEach(input => {
        if (!input) return;
        
        // Trouver la table associée (peut être utilisateurTable, publicationTable, ou equipeTable)
        let table = input.closest('.container')?.querySelector('#utilisateurTable');
        if (!table) table = input.closest('.container')?.querySelector('#publicationTable');
        if (!table) table = input.closest('.container')?.querySelector('#equipeTable');
        if (!table) return;
        
        input.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase().trim();
            const rows = table.querySelectorAll('tbody tr:not(.no-results-message)');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
            
            // Afficher un message si aucun résultat
            const visibleRows = Array.from(rows).filter(row => row.style.display !== 'none');
            showNoResultsMessage(table, visibleRows.length === 0 && searchTerm !== '');
        });
    });
}

function showNoResultsMessage(table, show) {
    let messageRow = table.querySelector('tbody .no-results-message');
    
    if (show && !messageRow) {
        const tbody = table.querySelector('tbody');
        messageRow = document.createElement('tr');
        messageRow.className = 'no-results-message';
        messageRow.innerHTML = `
            <td colspan="100%" style="text-align: center; padding: 2rem; color: #6c757d;">
                <p style="margin: 0;">🔍 Aucun résultat trouvé</p>
            </td>
        `;
        tbody.appendChild(messageRow);
    } else if (!show && messageRow) {
        messageRow.remove();
    }
}

// ============================================
// TABLE SORT FUNCTIONALITY
// ============================================

function initTableSort() {
    const sortableHeaders = document.querySelectorAll('.scientific-table thead th.sortable');
    
    sortableHeaders.forEach(header => {
        header.addEventListener('click', function() {
            const column = this.getAttribute('data-column');
            const table = this.closest('table');
            
            if (column && table) {
                sortTable(table, column, this);
            }
        });
    });
}

const sortState = {};

function sortTable(table, column, header) {
    const tbody = table.querySelector('tbody');
    const rows = Array.from(tbody.querySelectorAll('tr:not(.no-results-message)'));
    
    // Déterminer la direction du tri
    const tableId = table.id || 'default';
    if (!sortState[tableId]) {
        sortState[tableId] = {};
    }
    
    if (sortState[tableId].column === column) {
        sortState[tableId].direction = sortState[tableId].direction === 'asc' ? 'desc' : 'asc';
    } else {
        sortState[tableId].column = column;
        sortState[tableId].direction = 'asc';
    }
    
    // Mettre à jour les classes CSS
    const headers = table.querySelectorAll('thead th.sortable');
    headers.forEach(h => {
        h.classList.remove('sort-asc', 'sort-desc');
    });
    
    header.classList.add(sortState[tableId].direction === 'asc' ? 'sort-asc' : 'sort-desc');
    
    // Trier les lignes
    rows.sort((a, b) => {
        const aVal = a.getAttribute(`data-${column}`) || a.textContent.trim();
        const bVal = b.getAttribute(`data-${column}`) || b.textContent.trim();
        
        // Essayer de convertir en nombre si possible
        const aNum = parseFloat(aVal);
        const bNum = parseFloat(bVal);
        
        let comparison = 0;
        if (!isNaN(aNum) && !isNaN(bNum)) {
            comparison = aNum - bNum;
        } else {
            comparison = aVal.localeCompare(bVal, 'fr', { sensitivity: 'base' });
        }
        
        return sortState[tableId].direction === 'asc' ? comparison : -comparison;
    });
    
    // Réinsérer les lignes triées
    rows.forEach(row => tbody.appendChild(row));
    
    // Animation
    rows.forEach((row, index) => {
        row.style.animation = 'none';
        setTimeout(() => {
            row.style.animation = 'fadeIn 0.3s ease-out';
        }, index * 10);
    });
}

// ============================================
// DELETE BUTTON FUNCTIONALITY
// ============================================

function initDeleteButtons() {
    const deleteButtons = document.querySelectorAll('.js-delete-btn');
    
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            const id = this.getAttribute('data-id');
            const itemType = this.closest('table')?.id || 'élément';
            
            if (confirm(`⚠️ Êtes-vous sûr de vouloir supprimer cet élément #${id} ?\n\nCette action est irréversible.`)) {
                // Ici, vous pouvez ajouter une requête AJAX pour supprimer réellement
                // Pour l'instant, on simule la suppression
                const row = this.closest('tr');
                if (row) {
                    row.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                    row.style.opacity = '0';
                    row.style.transform = 'translateX(-20px)';
                    
                    setTimeout(() => {
                        row.remove();
                        showNotification('Élément supprimé avec succès', 'success');
                    }, 300);
                }
            }
        });
    });
}

// ============================================
// FORM VALIDATION
// ============================================

function initFormValidation() {
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.classList.add('is-invalid');
                    
                    // Créer un message d'erreur si nécessaire
                    if (!field.nextElementSibling?.classList.contains('invalid-feedback')) {
                        const errorMsg = document.createElement('div');
                        errorMsg.className = 'invalid-feedback';
                        errorMsg.textContent = 'Ce champ est obligatoire';
                        field.parentNode.appendChild(errorMsg);
                    }
                } else {
                    field.classList.remove('is-invalid');
                    const errorMsg = field.parentNode.querySelector('.invalid-feedback');
                    if (errorMsg) {
                        errorMsg.remove();
                    }
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                showNotification('Veuillez remplir tous les champs obligatoires', 'error');
            }
        });
    });
}

// ============================================
// NOTIFICATIONS
// ============================================

function showNotification(message, type = 'info') {
    // Supprimer les notifications existantes
    const existing = document.querySelector('.scientific-notification');
    if (existing) {
        existing.remove();
    }
    
    // Créer la notification
    const notification = document.createElement('div');
    notification.className = `scientific-notification scientific-notification-${type}`;
    notification.innerHTML = `
        <div class="notification-content">
            <span class="notification-icon">${getNotificationIcon(type)}</span>
            <span class="notification-message">${message}</span>
            <button class="notification-close" onclick="this.parentElement.parentElement.remove()">×</button>
        </div>
    `;
    
    // Ajouter les styles si nécessaire
    if (!document.querySelector('#notification-styles')) {
        const style = document.createElement('style');
        style.id = 'notification-styles';
        style.textContent = `
            .scientific-notification {
                position: fixed;
                top: 20px;
                right: 20px;
                background: white;
                padding: 1rem 1.5rem;
                border-radius: 8px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                z-index: 10000;
                animation: slideInRight 0.3s ease-out;
                max-width: 400px;
            }
            .scientific-notification-success {
                border-left: 4px solid #06a77d;
            }
            .scientific-notification-error {
                border-left: 4px solid #e63946;
            }
            .scientific-notification-info {
                border-left: 4px solid #2c7fb8;
            }
            .notification-content {
                display: flex;
                align-items: center;
                gap: 0.75rem;
            }
            .notification-icon {
                font-size: 1.5rem;
            }
            .notification-message {
                flex: 1;
            }
            .notification-close {
                background: none;
                border: none;
                font-size: 1.5rem;
                cursor: pointer;
                color: #6c757d;
                padding: 0;
                width: 24px;
                height: 24px;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            @keyframes slideInRight {
                from {
                    transform: translateX(100%);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }
        `;
        document.head.appendChild(style);
    }
    
    document.body.appendChild(notification);
    
    // Auto-supprimer après 5 secondes
    setTimeout(() => {
        if (notification.parentNode) {
            notification.style.animation = 'slideInRight 0.3s ease-out reverse';
            setTimeout(() => notification.remove(), 300);
        }
    }, 5000);
}

function getNotificationIcon(type) {
    const icons = {
        success: '✅',
        error: '❌',
        info: 'ℹ️',
        warning: '⚠️'
    };
    return icons[type] || icons.info;
}

// ============================================
// ANIMATIONS
// ============================================

function addFadeInAnimation() {
    const cards = document.querySelectorAll('.scientific-card, .signup-section');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.animation = 'fadeIn 0.5s ease-out forwards';
        card.style.animationDelay = `${index * 0.1}s`;
    });
}

// ============================================
// EXPORT FUNCTIONS FOR GLOBAL USE
// ============================================

window.ScientificPlatform = {
    showNotification,
    sortTable,
    initTableSearch,
    initTableSort
};

