document.addEventListener('DOMContentLoaded', function () {
    const passwordInput = document.querySelector('#password');
    const passwordToggle = document.querySelector('.password-toggle[aria-controls="password"]');
    if (passwordInput && passwordToggle) {
        passwordToggle.addEventListener('click', function () {
            const showPassword = passwordInput.type === 'password';
            passwordInput.type = showPassword ? 'text' : 'password';
            passwordToggle.setAttribute('aria-pressed', String(showPassword));
            passwordToggle.setAttribute('aria-label', showPassword ? 'Hide password' : 'Show password');
            passwordToggle.setAttribute('title', showPassword ? 'Hide password' : 'Show password');
        });
    }

    const sidebarToggle = document.querySelector('.sidebar-toggle');
    const sidebar = document.querySelector('#app-sidebar');
    if (sidebarToggle) {
        const setSidebarExpanded = (isExpanded) => {
            document.body.classList.toggle('sidebar-collapsed', isExpanded);
            sidebarToggle.setAttribute('aria-expanded', String(isExpanded));
            sidebarToggle.setAttribute('aria-label', isExpanded ? 'Close navigation' : 'Open navigation');
            if (sidebar) {
                const isHidden = window.innerWidth <= 767 && !isExpanded;
                sidebar.setAttribute('aria-hidden', String(isHidden));
                sidebar.inert = isHidden;
            }
        };

        const closeSidebar = () => {
            setSidebarExpanded(false);
        };

        sidebarToggle.addEventListener('click', function () {
            setSidebarExpanded(!document.body.classList.contains('sidebar-collapsed'));
        });

        if (sidebar) {
            const isMobile = window.innerWidth <= 767;
            sidebar.setAttribute('aria-hidden', String(isMobile));
            sidebar.inert = isMobile;
            sidebar.querySelectorAll('a').forEach((link) => {
                link.addEventListener('click', closeSidebar);
            });
        }

        document.addEventListener('click', function (event) {
            if (
                document.body.classList.contains('sidebar-collapsed')
                && sidebar
                && !sidebar.contains(event.target)
                && !sidebarToggle.contains(event.target)
            ) {
                closeSidebar();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && document.body.classList.contains('sidebar-collapsed')) {
                closeSidebar();
                sidebarToggle.focus();
            }
        });

        window.addEventListener('resize', function () {
            closeSidebar();
        });
    }

    const confirmDeleteButtons = document.querySelectorAll('[data-confirm-delete]');
    confirmDeleteButtons.forEach((button) => {
        button.addEventListener('click', function (event) {
            const message = button.getAttribute('data-confirm-delete') || 'Are you sure you want to delete this record?';
            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });

    const roomSelect = document.querySelector('#room_no');
    const roomDetails = document.querySelector('#room-details');
    if (roomSelect && roomDetails) {
        const renderRoomSummary = (room) => {
            if (!room) {
                roomDetails.classList.remove('visible');
                return;
            }

            roomDetails.innerHTML = `
                <h4>Room Information</h4>
                <div class="summary-grid">
                    <div class="summary-item"><strong>Room Number</strong> ${room.room_no}</div>
                    <div class="summary-item"><strong>Room Type</strong> ${room.room_type}</div>
                    <div class="summary-item"><strong>Capacity</strong> ${room.capacity}</div>
                    <div class="summary-item"><strong>Occupied</strong> ${room.occupied}</div>
                    <div class="summary-item"><strong>Available</strong> ${room.available_slots}</div>
                    <div class="summary-item"><strong>Monthly Rent</strong> ₱${Number(room.rent).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</div>
                </div>
            `;
            roomDetails.classList.add('visible');
        };

        roomSelect.addEventListener('change', function () {
            const roomId = this.value;
            if (!roomId) {
                roomDetails.classList.remove('visible');
                return;
            }

            fetch(`/boarding-house-system/api/rooms.php?room_id=${encodeURIComponent(roomId)}`)
                .then((response) => response.json())
                .then((result) => {
                    if (result.success && result.data) {
                        renderRoomSummary(result.data);
                    }
                })
                .catch(() => {
                    roomDetails.classList.remove('visible');
                });
        });
    }

    const tenantSelect = document.querySelector('#tenant_id');
    const tenantInfoBox = document.querySelector('#tenant-payment-details');
    if (tenantSelect && tenantInfoBox) {
        const renderTenantSummary = (tenant) => {
            if (!tenant) {
                tenantInfoBox.innerHTML = '';
                return;
            }

            const monthlyRent = Number(tenant.rent || 0);
            tenantInfoBox.innerHTML = `
                <div class="summary-grid">
                    <div class="summary-item"><strong>Tenant</strong> ${tenant.tenant_name}</div>
                    <div class="summary-item"><strong>Room</strong> ${tenant.room_no}</div>
                    <div class="summary-item"><strong>Monthly Rent</strong> ₱${monthlyRent.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</div>
                    <div class="summary-item"><strong>Outstanding</strong> ₱${Number(tenant.outstanding || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</div>
                </div>
            `;
        };

        tenantSelect.addEventListener('change', function () {
            const tenantId = this.value;
            if (!tenantId) {
                tenantInfoBox.innerHTML = '';
                return;
            }

            fetch(`/boarding-house-system/api/payments.php?tenant_id=${encodeURIComponent(tenantId)}`)
                .then((response) => response.json())
                .then((result) => {
                    if (result.success && result.data) {
                        renderTenantSummary(result.data);
                        const rentInput = document.querySelector('#monthly_rent');
                        if (rentInput) {
                            rentInput.value = Number(result.data.rent || 0).toFixed(2);
                        }
                    }
                });
        });
    }

    const amountPaidInput = document.querySelector('#amount_paid');
    const monthlyRentInput = document.querySelector('#monthly_rent');
    const balanceOutput = document.querySelector('#payment-balance');
    if (amountPaidInput && monthlyRentInput && balanceOutput) {
        const updateBalance = () => {
            const monthlyRent = Number(monthlyRentInput.value || 0);
            const amountPaid = Number(amountPaidInput.value || 0);
            const balance = Math.max(0, monthlyRent - amountPaid);
            balanceOutput.textContent = `Balance: ₱${balance.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
        };

        amountPaidInput.addEventListener('input', updateBalance);
        monthlyRentInput.addEventListener('input', updateBalance);
        updateBalance();
    }

    const searchInputs = document.querySelectorAll('[data-search-table]');
    searchInputs.forEach((input) => {
        input.addEventListener('input', function () {
            const tableId = this.getAttribute('data-search-table');
            const table = document.getElementById(tableId);
            if (!table) {
                return;
            }

            const rows = table.querySelectorAll('tbody tr');
            const query = this.value.trim().toLowerCase();

            rows.forEach((row) => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(query) ? '' : 'none';
            });
        });
    });

    const notification = document.querySelector('.toast');
    if (notification) {
        setTimeout(() => {
            notification.remove();
        }, 4000);
    }
});
