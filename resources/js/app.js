import Alpine from 'alpinejs';

window.Alpine = Alpine;

document.addEventListener('alpine:init', () => {
    Alpine.data('sidebarState', () => ({
        collapsed: window.innerWidth < 1024 && window.innerWidth >= 768,
        mobileOpen: false,
        isMobile: window.innerWidth < 768,

        init() {
            this.handleResize();
            window.addEventListener('resize', () => this.handleResize());
        },

        handleResize() {
            const w = window.innerWidth;
            this.isMobile = w < 768;
            if (w >= 1024) {
                this.collapsed = false;
                this.mobileOpen = false;
            } else if (w >= 768) {
                this.collapsed = true;
                this.mobileOpen = false;
            } else {
                this.collapsed = false;
                this.mobileOpen = false;
            }
        },

        toggleCollapse() {
            if (this.isMobile) {
                this.mobileOpen = !this.mobileOpen;
            } else {
                this.collapsed = !this.collapsed;
            }
        },

        closeMobile() {
            this.mobileOpen = false;
        },

        get sidebarWidth() {
            if (this.isMobile) return 0;
            return this.collapsed ? 72 : 240;
        }
    }));
});

Alpine.start();
