// app.js - comportamiento del dashboard

document.addEventListener('DOMContentLoaded', () => {
    const toggleBtn = document.getElementById('toggle-btn');
    const sidebar = document.getElementById('sidebar');
    const darkBtn = document.getElementById('darkMode');

    // Cargar estado del modo oscuro desde localStorage
    if (localStorage.getItem('medisys_dark') === '1') {
        document.body.classList.add('dark');
    }

    // Toggle sidebar
    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
            // Move toggle button position when collapsed
            if (sidebar.classList.contains('collapsed')) {
                toggleBtn.style.left = '40px';
            } else {
                toggleBtn.style.left = '250px';
            }
        });
    } else {
        console.log('toggleBtn o sidebar no encontrado');
    }

    // Dark mode toggle
    if (darkBtn) {
        darkBtn.addEventListener('click', () => {
            document.body.classList.toggle('dark');
            const isDark = document.body.classList.contains('dark');
            localStorage.setItem('medisys_dark', isDark ? '1' : '0');
        });
    } else {
        console.log('darkMode button no encontrado');
    }

    // Simple entry animation for cards
    const cards = document.querySelectorAll('.card');
    cards.forEach((card, idx) => {
        card.style.opacity = 0;
        card.style.transform = 'translateY(12px)';
        setTimeout(() => {
            card.style.transition = 'all 400ms cubic-bezier(.2,.8,.2,1)';
            card.style.opacity = 1;
            card.style.transform = 'translateY(0)';
        }, 120 * idx);
    });
});