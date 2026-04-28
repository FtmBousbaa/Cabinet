import axios from 'axios';

window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

const modalSelector = '[data-modal]';

const updateBodyScroll = () => {
    const hasOpenModal = Array.from(document.querySelectorAll(modalSelector)).some(
        (modal) => !modal.classList.contains('hidden'),
    );

    document.body.classList.toggle('modal-open', hasOpenModal);
};

const openModal = (name) => {
    const modal = document.querySelector(`[data-modal="${name}"]`);

    if (!modal) {
        return;
    }

    modal.classList.remove('hidden');
    modal.classList.add('flex');
    updateBodyScroll();
};

const closeModal = (name) => {
    const modal = document.querySelector(`[data-modal="${name}"]`);

    if (!modal) {
        return;
    }

    modal.classList.add('hidden');
    modal.classList.remove('flex');
    updateBodyScroll();
};

document.querySelectorAll('[data-auto-open="true"]').forEach((modal) => {
    const name = modal.getAttribute('data-modal');

    if (name) {
        openModal(name);
    }
});

document.addEventListener('click', (event) => {
    const openTrigger = event.target.closest('[data-modal-open]');

    if (openTrigger) {
        openModal(openTrigger.getAttribute('data-modal-open'));
        return;
    }

    const closeTrigger = event.target.closest('[data-modal-close]');

    if (closeTrigger) {
        closeModal(closeTrigger.getAttribute('data-modal-close'));
        return;
    }

    const confirmTrigger = event.target.closest('[data-confirm-action]');

    if (confirmTrigger) {
        const confirmModal = document.querySelector('[data-confirm-modal]');
        const form = confirmModal?.querySelector('[data-confirm-form]');

        if (!confirmModal || !form) {
            return;
        }

        confirmModal.querySelector('[data-confirm-title]').textContent = confirmTrigger.getAttribute('data-confirm-title') ?? '';
        confirmModal.querySelector('[data-confirm-message]').textContent = confirmTrigger.getAttribute('data-confirm-message') ?? '';
        confirmModal.querySelector('[data-confirm-submit]').textContent = confirmTrigger.getAttribute('data-confirm-submit-label') ?? '';
        form.setAttribute('action', confirmTrigger.getAttribute('data-confirm-action') ?? '/');

        const methodInput = form.querySelector('input[name="_method"]');

        if (methodInput) {
            methodInput.value = confirmTrigger.getAttribute('data-confirm-method') ?? 'POST';
        }

        openModal('confirm-action-modal');
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') {
        return;
    }

    document.querySelectorAll(modalSelector).forEach((modal) => {
        if (!modal.classList.contains('hidden')) {
            closeModal(modal.getAttribute('data-modal'));
        }
    });
});

const searchForm = document.querySelector('[data-appointment-search]');

if (searchForm) {
    const resultsTarget = document.querySelector(searchForm.getAttribute('data-results-target'));
    const countTarget = document.querySelector(searchForm.getAttribute('data-count-target'));
    const fields = searchForm.querySelectorAll('input, select');
    const resetButton = searchForm.closest('.glass-panel')?.querySelector('[data-search-reset]');
    let debounceTimer = null;
    let requestId = 0;

    const runSearch = () => {
        requestId += 1;
        const currentRequest = requestId;

        axios
            .get(searchForm.getAttribute('action'), {
                params: Object.fromEntries(new FormData(searchForm).entries()),
            })
            .then(({ data }) => {
                if (currentRequest !== requestId) {
                    return;
                }

                if (resultsTarget) {
                    resultsTarget.innerHTML = data.html;
                }

                if (countTarget) {
                    countTarget.textContent = data.countLabel;
                }
            });
    };

    const scheduleSearch = () => {
        window.clearTimeout(debounceTimer);
        debounceTimer = window.setTimeout(runSearch, 220);
    };

    fields.forEach((field) => {
        field.addEventListener(field.tagName === 'SELECT' ? 'change' : 'input', scheduleSearch);
    });

    if (resetButton) {
        resetButton.addEventListener('click', () => {
            searchForm.reset();
            runSearch();
        });
    }
}
