document.addEventListener('alpine:init', () => {
    Alpine.data('customersList', (initialData = {}) => ({
        search: initialData.search || '',
        status: initialData.status || '',
        totalRecords: initialData.totalRecords || 0,
        loading: false,

        init() {
            if (this.search) {
                this.$nextTick(() => {
                    const input = this.$refs.searchInput;
                    if (input) {
                        input.focus();
                        const val = input.value;
                        input.value = '';
                        input.value = val;
                    }
                });
            }
        },

        async fetchResults(page = 1) {
            this.loading = true;
            let url = new URL(window.location.href);
            if (this.search) url.searchParams.set('q', this.search); else url.searchParams.delete('q');
            if (this.status) url.searchParams.set('status', this.status); else url.searchParams.delete('status');
            url.searchParams.set('page', page);
            url.searchParams.set('ajax', '1');
            
            let newUrl = new URL(window.location.href);
            if (this.search) newUrl.searchParams.set('q', this.search); else newUrl.searchParams.delete('q');
            if (this.status) newUrl.searchParams.set('status', this.status); else newUrl.searchParams.delete('status');
            newUrl.searchParams.set('page', page);
            window.history.pushState({}, '', newUrl);

            try {
                let response = await fetch(url.toString());
                let data = await response.json();
                if (this.$refs.tableContainer) {
                    this.$refs.tableContainer.innerHTML = data.html;
                }
                this.totalRecords = data.total;
            } catch(e) {
                console.error('Error fetching customers:', e);
            }
            this.loading = false;
        },

        submit() {
            this.fetchResults(1);
        }
    }));
});
