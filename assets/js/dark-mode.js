const body = document.body;
const toggle = document.getElementById('darkToggle');
const icon = toggle.querySelector('i');

// load preference
if (localStorage.getItem('heckers-dark') === 'true') {
    body.classList.remove('light');
    body.classList.add('dark');
    icon.classList.remove('fa-moon');
    icon.classList.add('fa-sun');
}

// toggle
toggle.addEventListener('click', () => {
    body.classList.toggle('dark');
    body.classList.toggle('light');
    const isDark = body.classList.contains('dark');
    localStorage.setItem('heckers-dark', isDark);
    icon.classList.toggle('fa-moon', !isDark);
    icon.classList.toggle('fa-sun', isDark);
});