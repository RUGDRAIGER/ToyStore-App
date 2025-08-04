document.addEventListener('DOMContentLoaded', () => {
    const passwordInput = document.getElementById('contrasena');
    if (passwordInput) {
        passwordInput.addEventListener('input', () => {
            const password = passwordInput.value;
            const passwordStrengthMessage = document.getElementById('password-strength');
            if (!passwordStrengthMessage) return;

            let strength = 0;
            if (password.length >= 8) {
                strength += 1;
            }
            if (password.match(/[a-z]/) && password.match(/[A-Z]/)) {
                strength += 1;
            }
            if (password.match(/\d/)) {
                strength += 1;
            }
            if (password.match(/[^a-zA-Z\d]/)) {
                strength += 1;
            }

            let message = '';
            let color = '';
            switch(strength) {
                case 0:
                case 1:
                    message = 'Contraseña débil';
                    color = 'red';
                    break;
                case 2:
                    message = 'Contraseña media';
                    color = 'orange';
                    break;
                case 3:
                case 4:
                    message = 'Contraseña fuerte';
                    color = 'green';
                    break;
            }
            passwordStrengthMessage.textContent = message;
            passwordStrengthMessage.style.color = color;
        });
    }

    // Validación de email en tiempo real en el formulario de login
    const emailInputLogin = document.getElementById('email-login');
    if(emailInputLogin) {
        emailInputLogin.addEventListener('input', () => {
            const email = emailInputLogin.value;
            const emailMessage = document.getElementById('email-message');
            if (emailMessage) {
                if (!email.includes('@') || email.length < 5) {
                    emailMessage.textContent = 'El email debe ser válido.';
                    emailMessage.style.color = 'red';
                } else {
                    emailMessage.textContent = '';
                }
            }
        });
    }
});