<?php
$pageTitle = "Autentificare - Flower Studio";
ob_start();
?>

<link rel="stylesheet" href="css/forms.css">

<section class="form-section">

    <div class="form-card">

        <h1>Bine ai revenit!</h1>

        <p class="form-subtitle">
            Autentifică-te în contul tău Flower Studio.
        </p>

        <form id="loginForm" novalidate>

            <div class="form-group">
                <label for="email">E-mail</label>

                <input type="email"
                       id="email"
                       name="email"
                       placeholder="exemplu@email.com"
                       autocomplete="email"
                       required>

                <small class="field-error"
                       id="emailError"></small>
            </div>

            <div class="form-group">
                <label for="password">Parolă</label>

                <input type="password"
                       id="password"
                       name="password"
                       placeholder="Introdu parola"
                       autocomplete="current-password"
                       required>

                <small class="field-error"
                       id="passwordError"></small>
            </div>

            <button type="submit"
                    class="form-button"
                    id="loginButton">
                Autentificare
            </button>

            <div class="form-success"
                 id="loginSuccess"
                 role="status"
                 hidden>
            </div>

            <div id="loginError"
                 role="alert"
                 style="color: #b42318;
                        margin-top: 15px;
                        text-align: center;"
                 hidden>
            </div>

        </form>

        <p class="form-link">
            Nu ai un cont?
            <a href="register.php">Creează un cont</a>
        </p>

    </div>

</section>

<script>

const loginForm = document.getElementById('loginForm');
const loginButton = document.getElementById('loginButton');

loginForm.addEventListener('submit', async function(event) {

    event.preventDefault();

    const email = document.getElementById('email').value.trim();
    const parola = document.getElementById('password').value;

    const emailError = document.getElementById('emailError');
    const passwordError = document.getElementById('passwordError');
    const loginError = document.getElementById('loginError');
    const loginSuccess = document.getElementById('loginSuccess');

    emailError.textContent = '';
    passwordError.textContent = '';

    loginError.hidden = true;
    loginSuccess.hidden = true;

    let valid = true;

    // Validarea emailului

    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {

        emailError.textContent =
            'Introdu o adresă de email validă.';

        valid = false;
    }

    // Validarea parolei

    if (parola.length === 0) {

        passwordError.textContent =
            'Introdu parola.';

        valid = false;
    }

    if (!valid) {
        return;
    }

    loginButton.disabled = true;
    loginButton.textContent = 'Se autentifică...';

    try {

        const response = await fetch(
            '/Flower-studio/backend/auth/login',
            {
                method: 'POST',

                headers: {
                    'Content-Type': 'application/json'
                },

                credentials: 'same-origin',

                body: JSON.stringify({
                    email: email,
                    parola: parola
                })
            }
        );

        const data = await response.json();

        if (!response.ok) {

            loginError.textContent =
                data.error?.message ||
                'Autentificarea a eșuat.';

            loginError.hidden = false;

            return;
        }

        loginSuccess.textContent =
            'Autentificare reușită!';

        loginSuccess.hidden = false;

        // Redirectionare in functie de rol

        setTimeout(function() {

            if (data.user.rol === 'admin') {

                window.location.href = 'admin.php';

            } else {

                window.location.href = 'profile.php';

            }

        }, 1000);

    } catch (error) {

        loginError.textContent =
            'Nu s-a putut realiza conexiunea cu serverul.';

        loginError.hidden = false;

    } finally {

        loginButton.disabled = false;
        loginButton.textContent = 'Autentificare';

    }

});

</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/src/app/layout.php';
?>