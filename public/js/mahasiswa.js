document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('sidebar');
    const menuToggle = document.getElementById('menuToggle');
    const mobileBackdrop = document.getElementById('mobileBackdrop');

    let activeModal = null;
    let previousFocus = null;

    function toggleSidebar(open) {
        if (!sidebar || !mobileBackdrop || !menuToggle) return;
        sidebar.classList.toggle('open', open);
        mobileBackdrop.hidden = !open;
        menuToggle.setAttribute('aria-expanded', String(open));
    }

    function closeModal(restore = true) {
        if (!activeModal) return;
        activeModal.hidden = true;
        activeModal = null;
        document.body.style.overflow = '';
        if (restore) previousFocus?.focus();
    }

    function openModal(modalId, trigger = null) {
        const modal = document.getElementById(modalId);
        if (!modal) return;
        closeModal(false);
        previousFocus = trigger;
        activeModal = modal;
        modal.hidden = false;
        document.body.style.overflow = 'hidden';
        modal.querySelector('button[data-close-modal]')?.focus();
    }

    menuToggle?.addEventListener('click', () => {
        toggleSidebar(!sidebar.classList.contains('open'));
    });

    mobileBackdrop?.addEventListener('click', () => {
        toggleSidebar(false);
    });

    document.addEventListener('click', (event) => {
        const openBtn = event.target.closest('[data-open-modal]');
        if (openBtn) {
            event.preventDefault();
            openModal(openBtn.dataset.openModal, openBtn);
            return;
        }

        const closeBtn = event.target.closest('[data-close-modal]');
        if (closeBtn) {
            event.preventDefault();
            closeModal();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            if (activeModal) closeModal();
            else toggleSidebar(false);
        }
    });

    const filterForm = document.getElementById('userFilterForm');
    const searchInput = document.getElementById('userSearchInput');
    const roleSelect =
        filterForm?.querySelector('select[name="role"]') ||
        document.getElementById('userRoleFilter');
    const statusSelect =
        filterForm?.querySelector('select[name="status"]') ||
        document.getElementById('userStatusFilter');
    const tbody = document.querySelector('.data-table tbody');

    if (tbody) {
        const userRows = Array.from(tbody.querySelectorAll('tr[data-user-row]'));
        const colCount =
            document.querySelectorAll('.data-table thead th').length || 6;

        let emptyFilterRow = document.getElementById('instantSearchEmptyRow');
        if (!emptyFilterRow && userRows.length > 0) {
            emptyFilterRow = document.createElement('tr');
            emptyFilterRow.id = 'instantSearchEmptyRow';
            emptyFilterRow.style.display = 'none';
            emptyFilterRow.innerHTML = `
                <td colspan="${colCount}">
                    <div class="empty-state">
                        <div class="empty-icon" aria-hidden="true">
                            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="7"></circle>
                                <path d="m20 20-4-4"></path>
                            </svg>
                        </div>
                        <h4>Data pengguna tidak ditemukan</h4>
                        <p>Coba ubah kata kunci pencarian atau filter peran maupun status.</p>
                    </div>
                </td>
            `;
            tbody.appendChild(emptyFilterRow);
        }

        const applyUserFilters = () => {
            const kw = (searchInput?.value || '').trim().toLowerCase();
            const selectedRole = (roleSelect?.value || '').trim().toLowerCase();
            const selectedStatus = (statusSelect?.value || '').trim().toLowerCase();
            let visibleCount = 0;

            userRows.forEach((row) => {
                const matchesText = !kw || row.textContent.toLowerCase().includes(kw);
                const rowRole = (row.dataset.role || '').toLowerCase();
                const rowStatus = (row.dataset.status || '').toLowerCase();
                const matchesRole = !selectedRole || rowRole === selectedRole;
                const matchesStatus = !selectedStatus || rowStatus === selectedStatus;
                const isMatch = matchesText && matchesRole && matchesStatus;

                row.style.display = isMatch ? '' : 'none';
                if (isMatch) visibleCount++;
            });

            if (emptyFilterRow && userRows.length > 0) {
                emptyFilterRow.style.display = visibleCount === 0 ? '' : 'none';
            }
        };

        filterForm?.addEventListener('submit', (e) => {
            e.preventDefault();
            applyUserFilters();
        });
        searchInput?.addEventListener('input', applyUserFilters);
        searchInput?.addEventListener('search', applyUserFilters);
        roleSelect?.addEventListener('change', applyUserFilters);
        statusSelect?.addEventListener('change', applyUserFilters);

        applyUserFilters();
    }

    function showToast(message, type = 'success', duration = 3500) {
        const stack = document.getElementById('toastStack');
        if (!stack || !message) return;
        const el = document.createElement('div');
        el.className = `toast ${type === 'error' ? 'error' : ''}`;
        el.setAttribute('role', 'status');
        el.innerHTML = `
            <div class="toast-content">
                <span>${message}</span>
            </div>
        `;
        stack.appendChild(el);
        setTimeout(() => {
            el.style.opacity = '0';
            el.style.transition = 'opacity 0.2s ease';
            setTimeout(() => el.remove(), 220);
        }, duration);
    }

    const flash = document.getElementById('flashToastData');
    if (flash) {
        if (flash.dataset.success) showToast(flash.dataset.success, 'success');
        if (flash.dataset.error) showToast(flash.dataset.error, 'error');
        if (flash.dataset.reopenModal) {
            openModal(flash.dataset.reopenModal);
        }
    }
});
