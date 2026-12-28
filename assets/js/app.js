(function () {
    'use strict';

    const searchInput = document.getElementById('searchInput');
    const rollInput = document.getElementById('field-roll');
    const nameInput = document.getElementById('field-name');
    const headerAddBtn = document.getElementById('headerAddBtn');
    const firstInvalid = document.querySelector('[aria-invalid="true"]');

    // Move keyboard focus to the first invalid field after failed server-side submit
    if (firstInvalid) {
        firstInvalid.focus();
    }

    // Header "New student" focuses the first editable field in the form
    if (headerAddBtn) {
        headerAddBtn.addEventListener('click', function () {
            const target = (rollInput && !rollInput.readOnly) ? rollInput : nameInput;
            if (target) {
                window.setTimeout(function () {
                    target.focus();
                }, 50);
            }
        });
    }

    // Delete confirmation modal
    const deleteDialog = document.getElementById('deleteDialog');
    const deleteStudentName = document.getElementById('deleteStudentName');
    const deleteStudentRoll = document.getElementById('deleteStudentRoll');
    const deleteRollInput = document.getElementById('deleteRollInput');
    const cancelDeleteBtn = document.getElementById('cancelDeleteBtn');

    document.querySelectorAll('.js-delete-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const roll = btn.getAttribute('data-roll') || '';
            const name = btn.getAttribute('data-name') || 'this student';

            if (deleteDialog && typeof deleteDialog.showModal === 'function') {
                deleteStudentName.textContent = name;
                deleteStudentRoll.textContent = '#' + roll;
                deleteRollInput.value = roll;
                deleteDialog.showModal();
            } else if (window.confirm('Remove ' + name + ' (#' + roll + ')?')) {
                deleteRollInput.value = roll;
                deleteRollInput.form.submit();
            }
        });
    });

    if (cancelDeleteBtn && deleteDialog) {
        cancelDeleteBtn.addEventListener('click', function () {
            deleteDialog.close();
        });
    }

    if (deleteDialog) {
        deleteDialog.addEventListener('click', function (event) {
            if (event.target === deleteDialog) {
                deleteDialog.close();
            }
        });
    }

    // Keyboard shortcuts: "/" focuses search, "N" focuses new record form
    document.addEventListener('keydown', function (event) {
        if (event.metaKey || event.ctrlKey || event.altKey) {
            return;
        }

        const active = document.activeElement;
        const isTyping = active && (
            active.tagName === 'INPUT' ||
            active.tagName === 'TEXTAREA' ||
            active.tagName === 'SELECT' ||
            active.isContentEditable
        );

        if (isTyping) {
            if (event.key === 'Escape') {
                active.blur();
            }
            return;
        }

        if (event.key === '/' && searchInput) {
            event.preventDefault();
            searchInput.focus();
            searchInput.select();
        } else if ((event.key === 'n' || event.key === 'N') && (rollInput || nameInput)) {
            event.preventDefault();
            const target = (rollInput && !rollInput.readOnly) ? rollInput : nameInput;
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'center' });
                target.focus();
            }
        }
    });
})();
