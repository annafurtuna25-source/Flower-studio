<?php

require_once __DIR__ . '/../../backend/src/config/database.php';
require_once __DIR__ . '/../../backend/src/middleware/AuthMiddleware.php';

$headerUser = null;

// Verificarea utilizatorului autentificat

try {

    $headerUser = AuthMiddleware::requireAuth(
        getConnection()
    );

} catch (RuntimeException $e) {

    if ((int) $e->getCode() !== 401) {
        throw $e;
    }

    $headerUser = null;
}

?>

<header class="header">

    <a href="index.php" class="logo">
        ❀ Flower Studio
    </a>

    <nav class="navigation">

        <a href="index.php">Acasă</a>

        <a href="catalog.php">Catalog</a>

        <a href="about.php">Despre noi</a>

        <a href="contact.php">Contact</a>

        <?php if ($headerUser === null): ?>

            <!-- Vizitator neautentificat -->

            <a href="login.php">Autentificare</a>

            <a href="register.php">Înregistrare</a>

        <?php else: ?>

            <!-- Utilizator autentificat -->

            <a href="profile.php">Profilul meu</a>

            <?php if ($headerUser['rol'] === 'admin'): ?>

                <!-- Acces doar pentru administrator -->

                <a href="admin.php">Administrare</a>

            <?php endif; ?>

            <a href="#"
               id="headerLogout"
               style="color: #B84040;">

                Deconectare

            </a>

        <?php endif; ?>

    </nav>

</header>

<script>

const headerLogout = document.getElementById('headerLogout');

if (headerLogout) {

    headerLogout.addEventListener('click', async function(event) {

        event.preventDefault();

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

                alert('Deconectarea a eșuat.');

            }

        } catch (error) {

            alert('Eroare de conexiune cu serverul.');

        }

    });

}

</script>