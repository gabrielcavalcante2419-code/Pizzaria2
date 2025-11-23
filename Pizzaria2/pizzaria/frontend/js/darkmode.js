
// darkmode.js

document.addEventListener('DOMContentLoaded', () => {
    const toggleBtn = document.createElement('button');
    toggleBtn.id = 'darkModeToggle';

    const setIcon = () => {
        toggleBtn.textContent = document.body.classList.contains('light-mode') ? '🌞' : '🌙';
    };

    // Aplicar modo salvo anteriormente
    if (localStorage.getItem('darkMode') === 'light') {
        document.body.classList.add('light-mode');
        document.querySelector('header')?.classList.add('light-mode');
    }

    setIcon();
    document.body.appendChild(toggleBtn);

    toggleBtn.addEventListener('click', () => {
        document.body.classList.toggle('light-mode');
        document.querySelector('header')?.classList.toggle('light-mode');
        
        // Salvar preferência
        const isLight = document.body.classList.contains('light-mode');
        localStorage.setItem('darkMode', isLight ? 'light' : 'dark');
        setIcon();
    });
});


// Função para mudar fonte
function changeFontSize(delta) {
    const body = document.body;
    const current = parseFloat(getComputedStyle(body).getPropertyValue('font-size'));
    const newSize = Math.min(Math.max(current + delta, 12), 24); // limite entre 12px e 24px
    body.style.fontSize = newSize + 'px';
    localStorage.setItem('fontSize', newSize);
}

// Restaurar tamanho salvo
window.addEventListener('DOMContentLoaded', () => {
    const savedSize = localStorage.getItem('fontSize');
    if (savedSize) {
        document.body.style.fontSize = savedSize + 'px';
    }

    document.getElementById('increase-font')?.addEventListener('click', () => changeFontSize(2));
    document.getElementById('decrease-font')?.addEventListener('click', () => changeFontSize(-2));
});
