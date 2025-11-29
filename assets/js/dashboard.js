
const toggleBtn = document.getElementById('toggleSidebar');
const sidebar = document.getElementById('sidebar');
const backdrop = document.getElementById('sidebarBackdrop');

function toggleSidebar() {
    if (window.innerWidth <= 768) {
        sidebar.classList.toggle('active');
        backdrop.classList.toggle('show');
    } else {
        sidebar.classList.toggle('sidebar-collapsed');
    }
}

toggleBtn.addEventListener('click', toggleSidebar);
backdrop.addEventListener('click', toggleSidebar);

window.addEventListener('resize', () => {
    if (window.innerWidth > 768) {
        sidebar.classList.remove('active');
        backdrop.classList.remove('show');
    }
});
