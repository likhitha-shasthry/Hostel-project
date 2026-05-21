function toggleDrawer() {
    const drawer = document.getElementById("mobile-drawer");
    const overlay = document.getElementById("drawer-overlay");

    if (!drawer || !overlay) {
        return;
    }

    drawer.classList.toggle("-translate-x-full");
    overlay.classList.toggle("hidden");
}

window.toggleDrawer = toggleDrawer;

document.addEventListener('DOMContentLoaded', () => {
    const toggleBtn = document.getElementById("toggle-sidebar");
    const sidebar = document.getElementById("sidebar");
    const main = document.getElementById("mainContent");

    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener("click", () => {
            sidebar.classList.toggle("hidden");

            if (main) {
                main.classList.toggle("ml-64", !sidebar.classList.contains("hidden"));
            }
        });
    }
});
