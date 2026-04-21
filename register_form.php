<?php
session_start();
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrazione utente</title>
    <link rel="stylesheet" href="css.css">
</head>
<body class="auth-page">
    <!-- Layout dedicato alla pagina di registrazione. -->
    <main class="container auth-main">
        <section class="form-card auth-card">
            <h1>Registrati</h1>

            <!-- Messaggio di errore se username o email non sono validi. -->
            <?php if (isset($_SESSION['error'])): ?>
                <div class="msg-error"><?= htmlspecialchars($_SESSION['error']) ?></div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <!-- Form per creare un nuovo account. -->
            <form action="register.php" method="post">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Username" required>

                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Email" required>

                <label for="pass">Password</label>
                <input type="password" id="pass" name="pass" placeholder="Password" required>

                <button class="btn btn-success" type="submit">Registrati</button>
            </form>

            <p>Gia registrato? Effettua il login <a class="back-link" href="index_form.php">qui</a></p>
        </section>
    </main>
</body>
</html>
