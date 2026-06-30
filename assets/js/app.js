document.addEventListener('DOMContentLoaded', () => {
    // Elements
    const htmlElement = document.documentElement;
    const themeToggleBtn = document.getElementById('theme-toggle');
    const searchInput = document.getElementById('search-input');
    const notesGrid = document.querySelector('.notes-grid');
    const noteCards = document.querySelectorAll('.note-card');
    
    // Modal Elements
    const noteModal = document.getElementById('note-modal');
    const noteForm = document.getElementById('note-form');
    const modalTitleElement = document.getElementById('modal-title');
    const noteIdInput = document.getElementById('note-id');
    const noteTitleInput = document.getElementById('note-title');
    const noteContentInput = document.getElementById('note-content');
    const noteColorInput = document.getElementById('note-color');
    const colorOptions = document.querySelectorAll('.color-option');
    const saveNoteBtn = document.getElementById('save-note-btn');
    
    // View Details Modal Elements
    const viewModal = document.getElementById('view-modal');
    const viewTitleElement = document.getElementById('view-title');
    const viewContentElement = document.getElementById('view-content');
    const viewDateElement = document.getElementById('view-date');
    const viewCardContainer = document.getElementById('view-card-container');
    const editFromViewBtn = document.getElementById('edit-from-view-btn');
    
    // Toast Container
    let toastContainer = document.querySelector('.toast-container');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.className = 'toast-container';
        document.body.appendChild(toastContainer);
    }

    // ==========================================
    // THEME MANAGEMENT (LIGHT/DARK)
    // ==========================================
    const savedTheme = localStorage.getItem('theme') || 'dark';
    htmlElement.setAttribute('data-theme', savedTheme);
    updateThemeIcon(savedTheme);

    if (themeToggleBtn) {
        themeToggleBtn.addEventListener('click', () => {
            const currentTheme = htmlElement.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            htmlElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcon(newTheme);
        });
    }

    function updateThemeIcon(theme) {
        if (!themeToggleBtn) return;
        if (theme === 'light') {
            themeToggleBtn.innerHTML = `
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="5"></circle>
                    <line x1="12" y1="1" x2="12" y2="3"></line>
                    <line x1="12" y1="21" x2="12" y2="23"></line>
                    <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
                    <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
                    <line x1="1" y1="12" x2="3" y2="12"></line>
                    <line x1="21" y1="12" x2="23" y2="12"></line>
                    <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
                    <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
                </svg>
            `;
        } else {
            themeToggleBtn.innerHTML = `
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                </svg>
            `;
        }
    }

    // ==========================================
    // TOAST NOTIFICATIONS
    // ==========================================
    window.showToast = function(message, type = 'success') {
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        
        let icon = '';
        if (type === 'success') {
            icon = `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>`;
        } else if (type === 'error') {
            icon = `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>`;
        } else {
            icon = `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path></svg>`;
        }

        toast.innerHTML = `
            ${icon}
            <span class="toast-message">${message}</span>
        `;
        
        toastContainer.appendChild(toast);
        
        // Trigger reflow/animation
        setTimeout(() => toast.classList.add('show'), 10);
        
        // Remove toast
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    };

    // Check query params for notification messages
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('msg')) {
        const msg = urlParams.get('msg');
        const type = urlParams.get('type') || 'success';
        window.showToast(msg, type);
        // Clean URL parameter
        window.history.replaceState({}, document.title, window.location.pathname);
    }

    // ==========================================
    // REAL-TIME SEARCH (CLIENT-SIDE)
    // ==========================================
    if (searchInput) {
        searchInput.addEventListener('input', () => {
            const query = searchInput.value.toLowerCase().trim();
            let visibleCount = 0;
            
            noteCards.forEach(card => {
                const title = card.querySelector('.note-title').textContent.toLowerCase();
                const content = card.querySelector('.note-content').textContent.toLowerCase();
                
                if (title.includes(query) || content.includes(query)) {
                    card.style.display = 'flex';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            // Handle Empty State when filtered
            let emptyState = document.getElementById('search-empty-state');
            
            if (visibleCount === 0 && query !== '') {
                if (!emptyState) {
                    emptyState = document.createElement('div');
                    emptyState.id = 'search-empty-state';
                    emptyState.className = 'empty-state';
                    emptyState.innerHTML = `
                        <div class="empty-state-icon">🔍</div>
                        <h3>Không tìm thấy ghi chú nào</h3>
                        <p>Hãy thử tìm kiếm với từ khóa khác.</p>
                    `;
                    notesGrid.appendChild(emptyState);
                } else {
                    emptyState.style.display = 'block';
                }
            } else {
                if (emptyState) {
                    emptyState.style.display = 'none';
                }
            }
        });
    }

    // ==========================================
    // MODAL DIALOGS
    // ==========================================
    window.openModal = function(modal) {
        if (!modal) return;
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    };

    window.closeModal = function(modal) {
        if (!modal) return;
        modal.classList.remove('active');
        document.body.style.overflow = '';
    };

    // Close on overlay click
    document.querySelectorAll('.modal').forEach(modal => {
        const overlay = modal.querySelector('.modal-overlay');
        const closeBtn = modal.querySelector('.modal-close');
        
        if (overlay) {
            overlay.addEventListener('click', () => closeModal(modal));
        }
        if (closeBtn) {
            closeBtn.addEventListener('click', () => closeModal(modal));
        }
    });

    // Color Selector Event Listeners
    colorOptions.forEach(option => {
        option.addEventListener('click', () => {
            colorOptions.forEach(opt => opt.classList.remove('selected'));
            option.classList.add('selected');
            
            const selectedColor = option.getAttribute('data-color');
            noteColorInput.value = selectedColor;
            
            // Preview color background dynamically in modal
            const container = noteModal.querySelector('.modal-container');
            // Remove previous color classes
            container.className = 'modal-container';
            container.classList.add(`color-${selectedColor}`);
        });
    });

    // ==========================================
    // CREATE / EDIT LOGIC
    // ==========================================
    window.openCreateModal = function() {
        if (!noteForm) return;
        noteForm.reset();
        noteIdInput.value = '';
        modalTitleElement.textContent = 'Ghi chú mới';
        
        // Reset color choice
        noteColorInput.value = 'default';
        colorOptions.forEach(opt => opt.classList.remove('selected'));
        const defaultColorOpt = document.querySelector('.color-option[data-color="default"]');
        if (defaultColorOpt) defaultColorOpt.classList.add('selected');
        
        const container = noteModal.querySelector('.modal-container');
        container.className = 'modal-container';
        
        openModal(noteModal);
    };

    window.openEditModal = function(event, noteData) {
        // Prevent trigger View Detail if clicking edit directly
        if (event) event.stopPropagation();
        
        if (!noteForm) return;
        noteForm.reset();
        
        noteIdInput.value = noteData.id;
        noteTitleInput.value = noteData.title;
        noteContentInput.value = noteData.content;
        noteColorInput.value = noteData.color;
        
        modalTitleElement.textContent = 'Chỉnh sửa ghi chú';
        
        // Select color in picker
        colorOptions.forEach(opt => opt.classList.remove('selected'));
        const colorOpt = document.querySelector(`.color-option[data-color="${noteData.color}"]`);
        if (colorOpt) colorOpt.classList.add('selected');
        
        const container = noteModal.querySelector('.modal-container');
        container.className = 'modal-container';
        container.classList.add(`color-${noteData.color}`);
        
        closeModal(viewModal);
        openModal(noteModal);
    };

    // ==========================================
    // VIEW DETAIL LOGIC
    // ==========================================
    window.openViewModal = function(noteData) {
        viewTitleElement.textContent = noteData.title;
        viewContentElement.textContent = noteData.content || 'Không có nội dung';
        viewDateElement.textContent = `Tạo ngày: ${noteData.date}`;
        
        // Apply note color theme to view modal
        viewCardContainer.className = 'modal-container';
        viewCardContainer.classList.add(`color-${noteData.color}`);
        
        // Configure Edit button from detail view
        if (editFromViewBtn) {
            editFromViewBtn.onclick = (e) => openEditModal(e, noteData);
        }
        
        openModal(viewModal);
    };

    // ==========================================
    // DELETE LOGIC
    // ==========================================
    window.confirmDelete = function(event, noteId) {
        if (event) event.stopPropagation();
        
        if (confirm('Bạn có chắc chắn muốn xóa ghi chú này không?')) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'note_actions.php';
            
            const actionInput = document.createElement('input');
            actionInput.type = 'hidden';
            actionInput.name = 'action';
            actionInput.value = 'delete';
            
            const idInput = document.createElement('input');
            idInput.type = 'hidden';
            idInput.name = 'id';
            idInput.value = noteId;
            
            form.appendChild(actionInput);
            form.appendChild(idInput);
            document.body.appendChild(form);
            form.submit();
        }
    };
});
