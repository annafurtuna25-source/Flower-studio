<?php
$pageTitle = "Înregistrare - Flower Studio";
ob_start();
?>

<link rel="stylesheet" href="css/forms.css">

<section class="form-section">

    <div class="form-card">

        <h1>Creează un cont</h1>

        <p class="form-subtitle">
            Descoperă universul Flower Studio.
        </p>

        <form id="registerForm" novalidate>

            <div class="form-group">
                <label for="prenume">Prenume</label>

                <input type="text"
                       id="prenume"
                       name="prenume"
                       placeholder="Prenumele tău"
                       required>

                <small class="field-error"
                       id="prenumeError"></small>
            </div>

            <div class="form-group">
                <label for="nume">Nume</label>

                <input type="text"
                       id="nume"
                       name="nume"
                       placeholder="Numele tău"
                       required>

                <small class="field-error"
                       id="numeError"></small>
            </div>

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
                <label for="telefon">Telefon</label>

                <input type="tel"
                       id="telefon"
                       name="telefon"
                       placeholder="+373"
                       autocomplete="tel">

                <small class="field-error"
                       id="telefonError"></small>
            </div>

            <div class="form-group">
                <label for="password">Parolă</label>

                <input type="password"
                       id="password"
                       name="password"
                       placeholder="Minimum 8 caractere"
                       autocomplete="new-password"
                       required>

                <small class="field-error"
                       id="passwordError"></small>
            </div>

            <div class="form-group">
                <label for="confirm_password">
                    Confirmă parola
                </label>

                <input type="password"
                       id="confirm_password"
                       name="confirm_password"
                       placeholder="Repetă parola"
                       autocomplete="new-password"
                       required>

                <small class="field-error"
                       id="confirmError"></small>
            </div>

            <button type="submit"
                    class="form-button"
                    id="registerButton">
                Creează contul
            </button>

            <div class="form-success"
                 id="registerSuccess"
                 role="status"
                 hidden>
            </div>

            <div id="registerError"
                 role="alert"
                 style="color: #b42318;
                        margin-top: 15px;
                        text-align: center;"
                 hidden>
            </div>

        </form>

        <p class="form-link">
            Ai deja un cont?
            <a href="login.php">Autentifică-te</a>
        </p>

    </div>

</section>

<script>

const registerForm =
    document.getElementById('registerForm');

const registerButton =
    document.getElementById('registerButton');

registerForm.addEventListener('submit', async function(event) {

    event.preventDefault();

    const prenume =
        document.getElementById('prenume').value.trim();

    const nume =
        document.getElementById('nume').value.trim();

    const email =
        document.getElementById('email').value.trim();

    const telefon =
        document.getElementById('telefon').value.trim();

    const parola =
        document.getElementById('password').value;

    const confirmParola =
        document.getElementById('confirm_password').value;

    const registerError =
        document.getElementById('registerError');

    const registerSuccess =
        document.getElementById('registerSuccess');

    // Stergerea mesajelor anterioare

    document.querySelectorAll('#registerForm .field-error')
        .forEach(function(element) {
            element.textContent = '';
        });

    registerError.hidden = true;
    registerSuccess.hidden = true;

    let valid = true;

    // Validarea prenumelui

    if (prenume.length < 2 ||
        new TextEncoder().encode(prenume).length > 100) {

        document.getElementById('prenumeError').textContent =
            'Introdu un prenume valid.';

        valid = false;
    }

    // Validarea numelui

    if (nume.length < 2 ||
        new TextEncoder().encode(nume).length > 100) {

        document.getElementById('numeError').textContent =
            'Introdu un nume valid.';

        valid = false;
    }

    // Validarea emailului

    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)
        || email.length > 150) {

        document.getElementById('emailError').textContent =
            'Introdu o adresă de email validă.';

        valid = false;
    }

    // Validarea telefonului

    if (telefon !== '' &&
        !/^\+?[0-9\s()-]{7,19}$/.test(telefon)) {

        document.getElementById('telefonError').textContent =
            'Introdu un număr de telefon valid.';

        valid = false;
    }

    // Validarea parolei

    if (parola.length < 8 ||
        new TextEncoder().encode(parola).length > 72) {

        document.getElementById('passwordError').textContent =
            'Parola trebuie să aibă minimum 8 caractere și maximum 72 de octeți.';

        valid = false;
    }

    // Confirmarea parolei

    if (parola !== confirmParola) {

        document.getElementById('confirmError').textContent =
            'Parolele nu coincid.';

        valid = false;
    }

    if (!valid) {
        return;
    }

    registerButton.disabled = true;
    registerButton.textContent = 'Se creează contul...';

    let registered = false;

    try {

        const response = await fetch(
            '/Flower-studio/backend/auth/register',
            {
                method: 'POST',

                headers: {
                    'Content-Type': 'application/json'
                },

                credentials: 'same-origin',

                body: JSON.stringify({
                    prenume: prenume,
                    nume: nume,
                    email: email,
                    telefon: telefon || null,
                    parola: parola
                })
            }
        );

        const data = await response.json();

        if (!response.ok) {

            registerError.textContent =
                data.error?.message ||
                'Înregistrarea a eșuat.';

            registerError.hidden = false;

            return;
        }

        registered = true;

        registerSuccess.textContent =
            'Contul a fost creat cu succes! Vei fi redirecționat către autentificare.';

        registerSuccess.hidden = false;

        registerForm.reset();

        // Redirectionare catre login

        setTimeout(function() {

            window.location.href = 'login.php';

        }, 2000);

    } catch (error) {

        registerError.textContent =
            'Nu s-a putut realiza conexiunea cu serverul.';

        registerError.hidden = false;

    } finally {

        if (!registered) {

            registerButton.disabled = false;
            registerButton.textContent = 'Creează contul';

        }
    }

});

</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/src/app/layout.php';
?>