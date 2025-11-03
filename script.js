document.addEventListener('DOMContentLoaded', () => {
    const hamburger = document.querySelector('.hamburger');
    const navLinks = document.querySelector('.nav-links');

    hamburger.addEventListener('click', () => {
        navLinks.classList.toggle('active');
    });

    const forms = document.querySelectorAll('#contact-form, .login form, .register form, .crud-form');
    forms.forEach(form => {
        form.addEventListener('submit', (e) => {
            const inputs = form.querySelectorAll('input, textarea, select');
            let valid = true;

            inputs.forEach(input => {
                if (!input.value) {
                    valid = false;
                    alert('Please fill in all fields.');
                    e.preventDefault();
                }
            });

            if (form.id === 'contact-form' || form.classList.contains('crud-form')) {
                const email = form.querySelector('input[type="email"]');
                if (email && !/^\S+@\S+\.\S+$/.test(email.value)) {
                    alert('Please enter a valid email address.');
                    e.preventDefault();
                    valid = false;
                }
            }
        });
    });
});