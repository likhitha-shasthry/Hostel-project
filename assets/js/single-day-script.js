function toggleDrawer() {
    const drawer = document.getElementById("mobile-drawer");
    const overlay = document.getElementById("drawer-overlay");

    drawer.classList.toggle("-translate-x-full");
    overlay.classList.toggle("hidden");
}