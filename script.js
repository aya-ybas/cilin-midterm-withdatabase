// NoteIt - Personal Note Taking App with Database Integration
class NoteItApp {
    constructor() {
        this.currentUser = null;
        this.notes = [];
        this.editingNoteId = null;
        
        this.init();
    }

    async init() {
        await this.checkSession();
        this.bindEvents();
        this.setupNavigation();
    }

    // Session Management
    async checkSession() {
        try {
            const response = await fetch('auth/check_session.php');
            const data = await response.json();
            
            if (data.success && data.logged_in) {
                this.currentUser = data.user;
                this.showAuthenticatedUI();
                await this.loadNotes();
                await this.loadUserProfile();
            } else {
                this.showUnauthenticatedUI();
            }
        } catch (error) {
            console.error('Session check failed:', error);
            this.showUnauthenticatedUI();
        }
    }

    showAuthenticatedUI() {
        document.getElementById('auth-nav').style.display = 'none';
        document.getElementById('main-nav').style.display = 'flex';
        document.getElementById('main-content').style.display = 'block';
    }

    showUnauthenticatedUI() {
        document.getElementById('auth-nav').style.display = 'flex';
        document.getElementById('main-nav').style.display = 'none';
        document.getElementById('main-content').style.display = 'none';
    }

    // Event Binding
    bindEvents() {
        // Authentication
        document.getElementById('login-btn').addEventListener('click', () => {
            this.openModal('login-modal');
        });

        document.getElementById('register-btn').addEventListener('click', () => {
            this.openModal('register-modal');
        });

        document.getElementById('logout-btn').addEventListener('click', () => {
            this.logout();
        });

        // Login Modal
        document.getElementById('close-login-modal').addEventListener('click', () => {
            this.closeModal('login-modal');
        });

        document.getElementById('cancel-login').addEventListener('click', () => {
            this.closeModal('login-modal');
        });

        document.getElementById('login-form').addEventListener('submit', (e) => {
            e.preventDefault();
            this.handleLogin();
        });

        // Register Modal
        document.getElementById('close-register-modal').addEventListener('click', () => {
            this.closeModal('register-modal');
        });

        document.getElementById('cancel-register').addEventListener('click', () => {
            this.closeModal('register-modal');
        });

        document.getElementById('register-form').addEventListener('submit', (e) => {
            e.preventDefault();
            this.handleRegister();
        });

        // Navigation
        document.querySelectorAll('.nav-btn[data-section]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                this.switchSection(e.target.dataset.section);
            });
        });

        // Note Modal
        document.getElementById('add-note-btn').addEventListener('click', () => {
            this.openNoteModal();
        });

        document.getElementById('close-modal').addEventListener('click', () => {
            this.closeNoteModal();
        });

        document.getElementById('cancel-note').addEventListener('click', () => {
            this.closeNoteModal();
        });

        document.getElementById('note-form').addEventListener('submit', (e) => {
            e.preventDefault();
            this.saveNote();
        });

        // Profile
        document.getElementById('edit-profile-btn').addEventListener('click', () => {
            this.editProfile();
        });

        // Close modals when clicking outside
        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    this.closeModal(modal.id);
                }
            });
        });
    }

    // Authentication Methods
    async handleLogin() {
        const formData = new FormData(document.getElementById('login-form'));
        const loginData = {
            username: formData.get('username'),
            password: formData.get('password')
        };

        console.log('Login data:', loginData);

        try {
            console.log('Sending login request to: auth/login.php');
            
            const response = await fetch('auth/login.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(loginData)
            });

            console.log('Response status:', response.status);
            console.log('Response ok:', response.ok);

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();
            console.log('Login response:', data);

            if (data.success) {
                this.currentUser = data.user;
                this.showAuthenticatedUI();
                this.closeModal('login-modal');
                this.showNotification('Login successful!', 'success');
                await this.loadNotes();
                await this.loadUserProfile();
            } else {
                this.showNotification(data.message, 'error');
            }
        } catch (error) {
            console.error('Login error:', error);
            
            // More specific error messages
            if (error.name === 'TypeError' && error.message.includes('fetch')) {
                this.showNotification('Cannot connect to server. Please check if XAMPP is running.', 'error');
            } else if (error.message.includes('HTTP error')) {
                this.showNotification(`Server error: ${error.message}`, 'error');
            } else {
                this.showNotification(`Login failed: ${error.message}`, 'error');
            }
        }
    }

    async handleRegister() {
        const formData = new FormData(document.getElementById('register-form'));
        const registerData = {
            username: formData.get('username'),
            email: formData.get('email'),
            full_name: formData.get('full_name'),
            password: formData.get('password')
        };

        console.log('Registration data:', registerData);

        try {
            console.log('Sending registration request to: auth/register.php');
            
            const response = await fetch('auth/register.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(registerData)
            });

            console.log('Response status:', response.status);
            console.log('Response ok:', response.ok);

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();
            console.log('Registration response:', data);

            if (data.success) {
                this.currentUser = data.user;
                this.showAuthenticatedUI();
                this.closeModal('register-modal');
                this.showNotification('Registration successful!', 'success');
                await this.loadNotes();
                await this.loadUserProfile();
            } else {
                this.showNotification(data.message, 'error');
            }
        } catch (error) {
            console.error('Registration error:', error);
            
            // More specific error messages
            if (error.name === 'TypeError' && error.message.includes('fetch')) {
                this.showNotification('Cannot connect to server. Please check if XAMPP is running.', 'error');
            } else if (error.message.includes('HTTP error')) {
                this.showNotification(`Server error: ${error.message}`, 'error');
            } else {
                this.showNotification(`Registration failed: ${error.message}`, 'error');
            }
        }
    }

    async logout() {
        try {
            const response = await fetch('auth/logout.php');
            const data = await response.json();

            if (data.success) {
                this.currentUser = null;
                this.notes = [];
                this.showUnauthenticatedUI();
                this.showNotification('Logged out successfully!', 'success');
            }
        } catch (error) {
            console.error('Logout error:', error);
        }
    }

    // Modal Management
    openModal(modalId) {
        document.getElementById(modalId).style.display = 'block';
    }

    closeModal(modalId) {
        document.getElementById(modalId).style.display = 'none';
        if (modalId === 'login-modal') {
            document.getElementById('login-form').reset();
        } else if (modalId === 'register-modal') {
            document.getElementById('register-form').reset();
        }
    }

    // Navigation
    setupNavigation() {
        const activeSection = document.querySelector('.content-section.active');
        if (activeSection) {
            const sectionId = activeSection.id.replace('-section', '');
            document.querySelectorAll('.nav-btn[data-section]').forEach(btn => {
                btn.classList.remove('active');
                if (btn.dataset.section === sectionId) {
                    btn.classList.add('active');
                }
            });
        }
    }

    switchSection(section) {
        // Update navigation
        document.querySelectorAll('.nav-btn[data-section]').forEach(btn => {
            btn.classList.remove('active');
        });
        document.querySelector(`[data-section="${section}"]`).classList.add('active');

        // Update content sections
        document.querySelectorAll('.content-section').forEach(section => {
            section.classList.remove('active');
        });
        document.getElementById(`${section}-section`).classList.add('active');

        // Update profile stats when switching to profile
        if (section === 'profile') {
            this.loadUserProfile();
        }
    }

    // Note Management
    async loadNotes() {
        try {
            const response = await fetch('api/notes.php');
            const data = await response.json();

            if (data.success) {
                this.notes = data.notes;
                this.renderNotes();
            } else {
                this.showNotification(data.message, 'error');
            }
        } catch (error) {
            console.error('Load notes error:', error);
            this.showNotification('Failed to load notes', 'error');
        }
    }

    openNoteModal(noteId = null) {
        const modal = document.getElementById('note-modal');
        const form = document.getElementById('note-form');
        const title = document.getElementById('modal-title');
        
        this.editingNoteId = noteId;
        
        if (noteId) {
            // Editing existing note
            const note = this.notes.find(n => n.id == noteId);
            if (note) {
                title.textContent = 'Edit Note';
                document.getElementById('note-title').value = note.title;
                document.getElementById('note-content').value = note.content;
                document.querySelector(`input[name="color"][value="${note.color}"]`).checked = true;
            }
        } else {
            // Adding new note
            title.textContent = 'Add New Note';
            form.reset();
            document.querySelector('input[name="color"][value="#fff3cd"]').checked = true;
        }
        
        modal.style.display = 'block';
        document.getElementById('note-title').focus();
    }

    closeNoteModal() {
        document.getElementById('note-modal').style.display = 'none';
        this.editingNoteId = null;
    }

    async saveNote() {
        const formData = new FormData(document.getElementById('note-form'));
        const noteData = {
            title: formData.get('title').trim(),
            content: formData.get('content').trim(),
            color: formData.get('color')
        };

        if (!noteData.title || !noteData.content) {
            this.showNotification('Please fill in both title and content.', 'error');
            return;
        }

        try {
            let response;
            if (this.editingNoteId) {
                // Update existing note
                noteData.id = this.editingNoteId;
                response = await fetch('api/notes.php', {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(noteData)
                });
            } else {
                // Add new note
                response = await fetch('api/notes.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(noteData)
                });
            }

            const data = await response.json();

            if (data.success) {
                this.closeNoteModal();
                this.showNotification(data.message, 'success');
                await this.loadNotes();
                await this.loadUserProfile(); // Update stats
            } else {
                this.showNotification(data.message, 'error');
            }
        } catch (error) {
            console.error('Save note error:', error);
            this.showNotification('Failed to save note', 'error');
        }
    }

    async deleteNote(noteId) {
        if (confirm('Are you sure you want to delete this note?')) {
            try {
                const response = await fetch('api/notes.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ id: noteId })
                });

                const data = await response.json();

                if (data.success) {
                    this.showNotification(data.message, 'success');
                    await this.loadNotes();
                    await this.loadUserProfile(); // Update stats
                } else {
                    this.showNotification(data.message, 'error');
                }
            } catch (error) {
                console.error('Delete note error:', error);
                this.showNotification('Failed to delete note', 'error');
            }
        }
    }

    renderNotes() {
        const notesGrid = document.getElementById('notes-grid');
        
        if (this.notes.length === 0) {
            notesGrid.innerHTML = `
                <div class="empty-state">
                    <i class="fas fa-sticky-note"></i>
                    <h3>No notes yet</h3>
                    <p>Click "Add New Note" to create your first note!</p>
                </div>
            `;
            return;
        }

        notesGrid.innerHTML = this.notes.map(note => `
            <div class="note-card ${this.getColorClass(note.color)}" style="background-color: ${note.color};">
                <div class="note-header">
                    <h3 class="note-title">${this.escapeHtml(note.title)}</h3>
                    <div class="note-actions">
                        <button class="edit-btn" onclick="app.openNoteModal('${note.id}')" title="Edit note">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="delete-btn" onclick="app.deleteNote('${note.id}')" title="Delete note">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                <div class="note-content">${this.escapeHtml(note.content).replace(/\n/g, '<br>')}</div>
                <div class="note-footer">
                    <span class="note-date">${this.formatDate(note.updated_at)}</span>
                    <div class="note-color-indicator" style="background-color: ${note.color};"></div>
                </div>
            </div>
        `).join('');
    }

    // Profile Management
    async loadUserProfile() {
        try {
            const response = await fetch('api/user.php');
            const data = await response.json();

            if (data.success) {
                const user = data.user;
                document.getElementById('user-name').textContent = user.full_name;
                document.getElementById('user-email').textContent = user.email;
                document.getElementById('join-date').textContent = user.join_date;
                
                // Update stats
                document.getElementById('total-notes').textContent = user.stats.total_notes;
                document.getElementById('notes-today').textContent = user.stats.notes_today;
                document.getElementById('colors-used').textContent = user.stats.colors_used;
            } else {
                this.showNotification(data.message, 'error');
            }
        } catch (error) {
            console.error('Load profile error:', error);
            this.showNotification('Failed to load profile', 'error');
        }
    }

    async editProfile() {
        const currentName = document.getElementById('user-name').textContent;
        const currentEmail = document.getElementById('user-email').textContent;
        
        const newName = prompt('Enter your full name:', currentName);
        if (newName && newName.trim() && newName.trim() !== currentName) {
            const newEmail = prompt('Enter your email:', currentEmail);
            if (newEmail && newEmail.trim() && newEmail.trim() !== currentEmail) {
                try {
                    const response = await fetch('api/user.php', {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            full_name: newName.trim(),
                            email: newEmail.trim()
                        })
                    });

                    const data = await response.json();

                    if (data.success) {
                        this.showNotification(data.message, 'success');
                        await this.loadUserProfile();
                    } else {
                        this.showNotification(data.message, 'error');
                    }
                } catch (error) {
                    console.error('Update profile error:', error);
                    this.showNotification('Failed to update profile', 'error');
                }
            }
        }
    }

    // Utility Functions
    getColorClass(color) {
        const colorMap = {
            '#fff3cd': 'yellow',
            '#d1ecf1': 'blue',
            '#d4edda': 'green',
            '#f8d7da': 'pink',
            '#e2e3f0': 'purple',
            '#ffeaa7': 'orange'
        };
        return colorMap[color] || 'yellow';
    }

    formatDate(dateString) {
        const date = new Date(dateString);
        const now = new Date();
        const diffTime = Math.abs(now - date);
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

        if (diffDays === 1) {
            return 'Today';
        } else if (diffDays === 2) {
            return 'Yesterday';
        } else if (diffDays <= 7) {
            return `${diffDays - 1} days ago`;
        } else {
            return date.toLocaleDateString();
        }
    }

    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    showNotification(message, type = 'info') {
        // Create notification element
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.innerHTML = `
            <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i>
            <span>${message}</span>
        `;

        // Add styles
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: ${type === 'success' ? '#28a745' : type === 'error' ? '#dc3545' : '#17a2b8'};
            color: white;
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            z-index: 10000;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 500;
            animation: slideInRight 0.3s ease;
        `;

        // Add animation keyframes if not already added
        if (!document.querySelector('#notification-styles')) {
            const style = document.createElement('style');
            style.id = 'notification-styles';
            style.textContent = `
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
                @keyframes slideOutRight {
                    from {
                        transform: translateX(0);
                        opacity: 1;
                    }
                    to {
                        transform: translateX(100%);
                        opacity: 0;
                    }
                }
            `;
            document.head.appendChild(style);
        }

        document.body.appendChild(notification);

        // Remove notification after 3 seconds
        setTimeout(() => {
            notification.style.animation = 'slideOutRight 0.3s ease';
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.parentNode.removeChild(notification);
                }
            }, 300);
        }, 3000);
    }
}

// Initialize the app when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.app = new NoteItApp();
});