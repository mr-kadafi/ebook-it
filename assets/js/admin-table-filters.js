(() => {
    const form = document.querySelector('form[data-live-filter]');
    if (!form) {
        return;
    }

    const results = document.getElementById(form.dataset.results);
    if (!results) {
        return;
    }

    let debounceTimer;
    let activeRequest;

    const filterUrl = () => {
        const url = new URL(form.action, window.location.href);
        const params = new URLSearchParams();

        new FormData(form).forEach((value, key) => {
            if (typeof value === 'string' && value.trim() !== '') {
                params.set(key, value.trim());
            }
        });

        params.set('page', '1');
        url.search = params.toString();
        return url;
    };

    const showError = (message) => {
        if (window.Swal) {
            window.Swal.fire({
                icon: 'error',
                title: 'Gagal memuat data',
                text: message,
                confirmButtonColor: '#10233F'
            });
            return;
        }

        window.alert(message);
    };

    const loadResults = async (requestedUrl, historyMode) => {
        if (activeRequest) {
            activeRequest.abort();
        }

        const request = new AbortController();
        activeRequest = request;
        results.setAttribute('aria-busy', 'true');

        try {
            const response = await fetch(requestedUrl, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html'
                },
                credentials: 'same-origin',
                signal: request.signal
            });

            if (!response.ok) {
                throw new Error(`Permintaan gagal (${response.status}).`);
            }

            const documentFragment = new DOMParser().parseFromString(
                await response.text(),
                'text/html'
            );
            const updatedResults = documentFragment.getElementById(
                form.dataset.results
            );

            if (!updatedResults) {
                throw new Error('Data hasil tidak ditemukan pada respons server.');
            }

            results.innerHTML = updatedResults.innerHTML;
            results.dataset.currentPage = updatedResults.dataset.currentPage;

            const finalUrl = new URL(requestedUrl, window.location.href);
            const currentPage = Number(updatedResults.dataset.currentPage) || 1;
            if (currentPage > 1) {
                finalUrl.searchParams.set('page', String(currentPage));
            } else {
                finalUrl.searchParams.delete('page');
            }

            if (historyMode === 'push') {
                window.history.pushState({}, '', finalUrl);
            } else if (historyMode === 'replace') {
                window.history.replaceState({}, '', finalUrl);
            }
        } catch (error) {
            if (error.name !== 'AbortError') {
                showError(error.message || 'Terjadi kesalahan saat memuat data.');
            }
        } finally {
            if (activeRequest === request) {
                activeRequest = null;
                results.removeAttribute('aria-busy');
            }
        }
    };

    const updateFilters = () => {
        window.clearTimeout(debounceTimer);
        debounceTimer = window.setTimeout(() => {
            loadResults(filterUrl(), 'replace');
        }, 250);
    };

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        window.clearTimeout(debounceTimer);
        loadResults(filterUrl(), 'replace');
    });

    form.querySelectorAll('input[type="search"]').forEach((input) => {
        input.addEventListener('input', updateFilters);
    });

    form.querySelectorAll('select').forEach((select) => {
        select.addEventListener('change', updateFilters);
    });

    document.addEventListener('click', (event) => {
        const link = event.target.closest(`#${form.dataset.results} a.page-link`);
        if (!link || link.closest('.page-item.disabled, .page-item.active')) {
            return;
        }

        event.preventDefault();
        loadResults(link.href, 'push');
    });

    window.addEventListener('popstate', () => {
        const url = new URL(window.location.href);
        form.querySelectorAll('input[name], select[name]').forEach((field) => {
            field.value = url.searchParams.get(field.name) || '';
        });
        loadResults(window.location.href, 'none');
    });

    window.refreshAdminTable = () => loadResults(window.location.href, 'replace');
})();
