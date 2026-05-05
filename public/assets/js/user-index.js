document.addEventListener('alpine:init', () => {
    Alpine.data('userIndex', (users) => ({
        users: users,
        searchTerm: '',
        roleFilter: 'Todos los Roles',
        statusFilter: 'Todos los Estados',
        loading: false,
        roleOpen: false,
        statusOpen: false,
        roles: [
            { id: 'Super Admin', name: 'Super Admin', color: 'bg-red-500' },
            { id: 'Gerente', name: 'Gerente', color: 'bg-purple-500' },
            { id: 'Vendedor', name: 'Vendedor', color: 'bg-blue-500' }
        ],
        statuses: [
            { id: 'Activo', name: 'Activos', color: 'bg-emerald-500' },
            { id: 'Inactivo', name: 'Inactivos', color: 'bg-gray-400' }
        ],
        get filteredUsers() {
            return this.users.filter(u => {
                const matchesSearch = (u.name + ' ' + u.last_name + ' ' + u.email).toLowerCase().includes(this.searchTerm.toLowerCase());
                const matchesRole = this.roleFilter === 'Todos los Roles' || u.role === this.roleFilter;
                const matchesStatus = this.statusFilter === 'Todos los Estados' || u.status === this.statusFilter;
                return matchesSearch && matchesRole && matchesStatus;
            });
        },
        getRoleColor(role) {
            switch(role) {
                case 'Super Admin': return 'red';
                case 'Gerente': return 'purple';
                case 'Vendedor': return 'blue';
                default: return 'zinc';
            }
        },
        // Paginación
        currentPage: 1,
        itemsPerPage: 5,
        get totalPages() {
            return Math.ceil(this.filteredUsers.length / this.itemsPerPage);
        },
        get paginatedUsers() {
            const start = (this.currentPage - 1) * this.itemsPerPage;
            return this.filteredUsers.slice(start, start + this.itemsPerPage);
        },
        setPage(p) {
            if (p >= 1 && p <= this.totalPages) {
                this.currentPage = p;
            }
        },
        init() {
            this.$watch('searchTerm', () => this.currentPage = 1);
            this.$watch('roleFilter', () => this.currentPage = 1);
            this.$watch('statusFilter', () => this.currentPage = 1);
        }
    }));
});
