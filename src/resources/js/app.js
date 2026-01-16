import './bootstrap';

window.onload = function() {
    const alertBox = document.getElementById('alert-box');
    if (alertBox) {
        setTimeout(() => {
            alertBox.style.display = 'none';
        }, 3000); // Hide after 3 seconds
    }
}
