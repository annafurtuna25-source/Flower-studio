<?php

require_once __DIR__ . '/backend/src/config/database.php';
require_once __DIR__ . '/backend/src/middleware/AuthMiddleware.php';

// Verificarea autentificarii

try {

    $profileUser = AuthMiddleware::requireAuth(
        getConnection()
    );

} catch (RuntimeException $e) {

    if ((int) $e->getCode() === 401) {

        header('Location: login.php');
        exit;

    }

    throw $e;
}

header('Cache-Control: no-store');

// Protejarea datelor afisate

function profileEscape($value): string
{
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

?>

<!DOCTYPE html>
<html lang="ro">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Profilul meu - Flower Studio</title>

    <link rel="stylesheet" href="css/style.css">

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #F8F3ED;
            color: #435640;
            font-family: Georgia, serif;
        }

        .profile-hero {
            background: #F2E1E3;
            text-align: center;
            padding: 65px 20px;
        }

        .profile-hero span {
            letter-spacing: 4px;
            font-size: 12px;
        }

        .profile-hero h1 {
            font-size: 46px;
            font-weight: normal;
            margin: 20px 0;
        }

        .profile-container {
            max-width: 1250px;
            margin: 60px auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 30px;
        }

        .profile-sidebar,
        .profile-content {
            background: white;
            border-radius: 12px;
            padding: 30px;
        }

        .profile-sidebar {
            text-align: center;
            align-self: start;
        }

        .profile-avatar {
            width: 90px;
            height: 90px;
            background: #DCE6D7;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: auto;
            font-size: 35px;
        }

        .profile-menu {
            margin-top: 30px;
        }

        .profile-menu button {
            display: block;
            width: 100%;
            text-align: left;
            padding: 15px;
            border: none;
            background: transparent;
            color: #435640;
            font-family: Georgia, serif;
            cursor: pointer;
            margin-bottom: 8px;
            border-radius: 5px;
        }

        .profile-menu button.active {
            background: #DCE6D7;
        }

        .profile-menu button:hover {
            background: #F8F3ED;
        }

        .profile-section {
            display: none;
        }

        .profile-section.active {
            display: block;
        }

        .profile-content h2 {
            font-size: 32px;
            font-weight: normal;
            margin-top: 0;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
        }

        .form-group input {
            width: 100%;
            padding: 14px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background: #FAF8F6;
            font-family: Georgia, serif;
            color: #435640;
        }

        .form-group input[readonly] {
            cursor: default;
        }

        .save-btn {
            display: inline-block;
            background: #435640;
            color: white;
            border: none;
            padding: 15px 25px;
            border-radius: 5px;
            cursor: pointer;
            font-family: Georgia, serif;
            text-decoration: none;
        }

        .profile-info {
            background: #DCE6D7;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
            line-height: 1.6;
        }

        .profile-table {
            width: 100%;
            border-collapse: collapse;
        }

        .profile-table th,
        .profile-table td {
            padding: 15px 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .profile-table th {
            background: #DCE6D7;
        }

        #logoutButton {
            color: #B84040;
            border-top: 1px solid #ddd;
            margin-top: 15px;
        }

        #logoutError {
            color: #B84040;
            font-size: 13px;
        }

        @media (max-width: 750px) {

            .profile-container,
            .form-grid {
                grid-template-columns: 1fr;
            }

            .profile-content {
                overflow-x: auto;
            }

        }

    </style>

</head>

<body>

<?php require __DIR__ . '/src/components/header.php'; ?>

<section class="profile-hero">

    <span>CONTUL MEU</span>

    <h1>Profilul meu</h1>

    <p>Gestionează datele personale și comenzile tale.</p>

</section>

<div class="profile-container">

    <aside class="profile-sidebar">

        <div class="profile-avatar">♙</div>

        <h2 id="profileName">

            <?= profileEscape($profileUser['prenume']) ?>

            <?= profileEscape($profileUser['nume']) ?>

        </h2>

        <p>

            <?= $profileUser['rol'] === 'admin'
                ? 'Administrator Flower Studio'
                : 'Client Flower Studio' ?>

        </p>

        <div class="profile-menu">

            <button type="button"
                    class="active"
                    data-tab="date">

                Date personale

            </button>

            <button type="button"
                    data-tab="istoric">

                Comenzile mele

            </button>

            <button type="button"
                    data-tab="favorite">

                Favorite

            </button>

            <!-- Buton disponibil doar administratorului -->

            <?php if ($profileUser['rol'] === 'admin'): ?>

                <button type="button"
                        onclick="window.location.href='admin.php'">

                    Panou administrativ

                </button>

            <?php endif; ?>

            <!-- Deconectare -->

            <button type="button"
                    id="logoutButton">

                Deconectare

            </button>

            <p id="logoutError" role="alert"></p>

        </div>

    </aside>

    <main class="profile-content">

        <!-- DATE PERSONALE -->

        <section id="date"
                 class="profile-section active">

            <h2>Date personale</h2>

            <form id="profileForm" novalidate>

                <div class="form-grid">

                    <div class="form-group">

                        <label for="prenume">
                            Prenume
                        </label>

                        <input type="text"
                               id="prenume"
                               value="<?= profileEscape($profileUser['prenume']) ?>"
                               readonly>

                    </div>

                    <div class="form-group">

                        <label for="nume">
                            Nume
                        </label>

                        <input type="text"
                               id="nume"
                               value="<?= profileEscape($profileUser['nume']) ?>"
                               readonly>

                    </div>

                    <div class="form-group">

                        <label for="email">
                            E-mail
                        </label>

                        <input type="email"
                               id="email"
                               value="<?= profileEscape($profileUser['email']) ?>"
                               readonly>

                    </div>

                    <div class="form-group">

                        <label for="telefon">
                            Telefon
                        </label>

                        <input type="tel"
                               id="telefon"
                               value="<?= profileEscape($profileUser['telefon']) ?>"
                               readonly>

                    </div>

                </div>

                <div class="form-group">

                    <label for="adresa">
                        Adresa de livrare
                    </label>

                    <input type="text"
                           id="adresa"
                           value="<?= profileEscape($profileUser['adresa']) ?>"
                           placeholder="Adresa nu a fost completată"
                           readonly>

                </div>

                <div class="form-grid">

                    <div class="form-group">

                        <label>Tipul contului</label>

                        <input type="text"
                               value="<?= $profileUser['rol'] === 'admin'
                                   ? 'Administrator'
                                   : 'Client' ?>"
                               readonly>

                    </div>

                    <div class="form-group">

                        <label>Starea contului</label>

                        <input type="text"
                               value="<?= (int) $profileUser['activ'] === 1
                                   ? 'Activ'
                                   : 'Inactiv' ?>"
                               readonly>

                    </div>

                </div>

                <div class="profile-info">

                    Datele sunt preluate din contul tău
                    Flower Studio.

                    Editarea datelor personale va fi
                    disponibilă ulterior.

                </div>

            </form>

        </section>

        <!-- COMENZILE MELE -->

        <section id="istoric"
                 class="profile-section">

            <h2>Comenzile mele</h2>

            <table class="profile-table">

                <thead>

                    <tr>
                        <th>Comandă</th>
                        <th>Produs</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>

                </thead>

                <tbody>

                    <tr>

                        <td colspan="4">

                            Istoricul comenzilor nu este
                            încă conectat.

                        </td>

                    </tr>

                </tbody>

            </table>

            <br>

            <a href="catalog.php" class="save-btn">

                Descoperă catalogul

            </a>

        </section>

        <!-- FAVORITE -->

        <section id="favorite"
                 class="profile-section">

            <h2>Produse favorite</h2>

            <p>

                Funcționalitatea produselor favorite
                nu este încă conectată.

            </p>

            <a href="catalog.php" class="save-btn">

                Descoperă colecția

            </a>

        </section>

    </main>

</div>

<?php require __DIR__ . '/src/components/footer.php'; ?>

<script>

    // Navigarea intre sectiunile profilului

    const tabs = document.querySelectorAll(
        '.profile-menu button[data-tab]'
    );

    tabs.forEach(button => {

        button.addEventListener('click', () => {

            tabs.forEach(tab => {

                tab.classList.remove('active');

            });

            document.querySelectorAll('.profile-section')
                .forEach(section => {

                    section.classList.remove('active');

                });

            button.classList.add('active');

            document.getElementById(
                button.dataset.tab
            ).classList.add('active');

        });

    });

    // Prevenirea trimiterii formularului

    document.getElementById('profileForm')
        .addEventListener('submit', event => {

            event.preventDefault();

        });

    // Deconectarea utilizatorului

    const logoutButton =
        document.getElementById('logoutButton');

    const logoutError =
        document.getElementById('logoutError');

    logoutButton.addEventListener('click', async () => {

        logoutButton.disabled = true;

        logoutButton.textContent = 'Se deconectează...';

        logoutError.textContent = '';

        try {

            const response = await fetch(

                '/Flower-studio/backend/auth/logout',

                {
                    method: 'POST',
                    credentials: 'same-origin'
                }

            );

            if (response.ok) {

                window.location.replace('login.php');

            } else {

                logoutError.textContent =
                    'Deconectarea a eșuat.';

            }

        } catch (error) {

            logoutError.textContent =
                'Eroare de conexiune cu serverul.';

        } finally {

            logoutButton.disabled = false;

            logoutButton.textContent = 'Deconectare';

        }

    });

</script>

</body>

</html>