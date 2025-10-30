// Theme toggle logic
function toggleTheme() {
    document.body.classList.toggle('dark-mode');
    localStorage.setItem('theme', document.body.classList.contains('dark-mode') ? 'dark' : 'light');
    if (document.getElementById('theme-icon')) {
        document.getElementById('theme-icon').textContent = document.body.classList.contains('dark-mode') ? '☀️' : '🌙';
    }
}
window.onload = function() {
    if(localStorage.getItem('theme') === 'dark') {
        document.body.classList.add('dark-mode');
        if (document.getElementById('theme-icon')) {
            document.getElementById('theme-icon').textContent = '☀️';
        }
    }
}
