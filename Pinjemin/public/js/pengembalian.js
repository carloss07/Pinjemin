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

        if (modal.id === 'returnModal') {
            const requestId = trigger?.dataset.requestId || '';
            const select = modal.querySelector('#returnRequest');
            if (select) {
                select.value = requestId;
            }

            const search = modal.querySelector('#returnRequestSearch');
            const selected = modal.querySelector('#selectedReturnRequest');
            const results = modal.querySelector('#returnSearchResults');
            const items = modal.querySelectorAll('.return-search-item');
            const matchedItem = [...items].find((el) => el.dataset.id === requestId);

            if (search && selected && results) {
                search.value = matchedItem ? matchedItem.dataset.label : '';
                selected.value = matchedItem ? matchedItem.dataset.id : '';
                search.setCustomValidity('');
                results.hidden = true;
            }
        }

        modal.querySelector('button[data-close-modal]')?.focus();
    }

    menuToggle?.addEventListener('click', () => {
        toggleSidebar(!sidebar.classList.contains('open'));
    });

    mobileBackdrop?.addEventListener('click', () => {
        toggleSidebar(false);
    });

    document.addEventListener('click', (event) => {
        const disabledLink = event.target.closest('a[aria-disabled="true"]');
        if (disabledLink) {
            event.preventDefault();
            return;
        }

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
            return;
        }

        if (event.key !== 'Tab' || !activeModal) return;
        const focusables = [
            ...activeModal.querySelectorAll(
                'button:not([disabled]), input:not([type="hidden"]):not([disabled]), select:not([disabled]), textarea:not([disabled]), a[href]'
            ),
        ];
        if (!focusables.length) return;

        if (event.shiftKey && document.activeElement === focusables[0]) {
            event.preventDefault();
            focusables.at(-1).focus();
        } else if (!event.shiftKey && document.activeElement === focusables.at(-1)) {
            event.preventDefault();
            focusables[0].focus();
        }
    });

    // Pencarian & filter status otomatis tanpa jeda / tanpa reload halaman
    const filterForm = document.getElementById('filterForm');
    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    const returnRows = Array.from(document.querySelectorAll('#returnTableBody .return-row'));
    const instantEmptyRow = document.getElementById('instantReturnEmpty');
    const visibleCountEl = document.getElementById('visibleReturnCount');

    function applyReturnFilters() {
        const keyword = (searchInput?.value || '').trim().toLowerCase();
        const selectedStatus = (statusFilter?.value || '').trim().toLowerCase();

        let visibleCount = 0;

        returnRows.forEach((row) => {
            const haystack = (row.dataset.search || row.textContent || '').toLowerCase();
            const rowStatus = (row.dataset.status || '').toLowerCase();
            const rowRawStatus = (row.dataset.rawStatus || '').toLowerCase();

            const matchesKeyword = !keyword || haystack.includes(keyword);
            const matchesStatus =
                !selectedStatus ||
                rowStatus === selectedStatus ||
                rowRawStatus === selectedStatus;

            const isMatch = matchesKeyword && matchesStatus;
            row.style.display = isMatch ? '' : 'none';
            if (isMatch) visibleCount++;
        });

        if (visibleCountEl) {
            visibleCountEl.textContent = String(visibleCount);
        }

        if (instantEmptyRow && returnRows.length > 0) {
            instantEmptyRow.style.display = visibleCount === 0 ? '' : 'none';
        }
    }

    filterForm?.addEventListener('submit', (event) => {
        event.preventDefault();
        applyReturnFilters();
    });

    searchInput?.addEventListener('input', applyReturnFilters);
    searchInput?.addEventListener('search', applyReturnFilters);
    statusFilter?.addEventListener('change', applyReturnFilters);

    applyReturnFilters();

    // Dukungan pencarian transaksi jika menggunakan elemen opsional di dalam modal
    const returnSearch = document.getElementById('returnRequestSearch');
    const selectedReturn = document.getElementById('selectedReturnRequest');
    const returnResults = document.getElementById('returnSearchResults');
    const returnEmpty = document.getElementById('returnSearchEmpty');
    const returnItems = document.querySelectorAll('.return-search-item');

    if (returnSearch && selectedReturn && returnResults) {
        function filterReturnRequests() {
            const keyword = returnSearch.value.toLowerCase().trim();
            let total = 0;
            returnItems.forEach((item) => {
                const text = (item.dataset.search || '').toLowerCase();
                const match = text.includes(keyword);
                item.hidden = !match;
                if (match) total++;
            });
            if (returnEmpty) returnEmpty.hidden = total !== 0;
            returnResults.hidden = false;
        }

        function selectReturnRequest(item) {
            selectedReturn.value = item.dataset.id;
            returnSearch.value = item.dataset.label;
            returnSearch.setCustomValidity('');
            returnResults.hidden = true;
        }

        returnSearch.addEventListener('input', () => {
            selectedReturn.value = '';
            returnSearch.setCustomValidity('');
            filterReturnRequests();
        });

        returnSearch.addEventListener('focus', () => {
            if (!selectedReturn.value) {
                filterReturnRequests();
            }
        });

        returnItems.forEach((item) => {
            item.addEventListener('click', () => selectReturnRequest(item));
        });

        document.addEventListener('click', (event) => {
            if (!returnResults.contains(event.target) && event.target !== returnSearch) {
                returnResults.hidden = true;
            }
        });

        returnSearch.closest('form')?.addEventListener('submit', (event) => {
            if (!selectedReturn.value) {
                event.preventDefault();
                returnSearch.setCustomValidity('Silakan pilih transaksi dari hasil pencarian.');
                returnSearch.reportValidity();
            }
        });
    }

    // Format nominal denda bila menggunakan input [data-fine-display]
    document.addEventListener('input', (e) => {
        const displayInput = e.target.closest('[data-fine-display]');
        if (!displayInput) return;
        const targetId = displayInput.getAttribute('data-fine-display');
        const hiddenInput = document.getElementById(targetId);
        const rawDigits = displayInput.value.replace(/\D/g, '');
        const numericVal = Math.min(Number(rawDigits || 0), 1000000000);
        if (hiddenInput) {
            hiddenInput.value = String(numericVal);
        }
        displayInput.value = numericVal ? numericVal.toLocaleString('id-ID') : '0';
    });

    // Flash toast
    const flash = document.getElementById('flashToastData');
    if (flash) {
        if (flash.dataset.success) showToast(flash.dataset.success, 'success');
        if (flash.dataset.error) showToast(flash.dataset.error, 'error');
    }
});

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
