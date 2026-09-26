// Dashboard helpers. Livewire (with Alpine) is injected automatically on every dashboard page.
document.addEventListener('alpine:init', () => {
    // Toast stack used by the admin layout.
    window.Alpine.data('toasts', (initial = null) => ({
        list: [],
        init() {
            if (initial) this.push(initial);
        },
        push(detail) {
            const payload = Array.isArray(detail) ? detail[0] : detail;
            const toast = { id: Date.now() + Math.random(), message: payload.message ?? payload, type: payload.type ?? 'success', visible: true };
            this.list.push(toast);
            setTimeout(() => { toast.visible = false; }, 3500);
            setTimeout(() => { this.list = this.list.filter((t) => t.id !== toast.id); }, 4000);
        },
    }));
});

// Remember the theme choice across wire:navigate page changes.
document.addEventListener('livewire:navigated', () => {
    try {
        const t = localStorage.getItem('nw-admin-theme');
        document.documentElement.classList.toggle('dark', t === 'dark' || (!t && matchMedia('(prefers-color-scheme: dark)').matches));
    } catch (e) {}
});
