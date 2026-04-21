<?php
session_start();
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login utente</title>
    <link rel="stylesheet" href="css.css">
</head>
<body class="auth-page">
    <!-- Layout dedicato alla pagina di accesso. -->
    <main class="container auth-main">
        <section class="form-card auth-card">
            <h1>Login</h1>

            <!-- Messaggio mostrato se l'accesso fallisce. -->
            <?php if (isset($_SESSION['error'])): ?>
                <div class="msg-error"><?= htmlspecialchars($_SESSION['error']) ?></div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <!-- Form di autenticazione. -->
            <form action="login.php" method="post">
                <label for="username">Username o email</label>
                <input type="text" id="username" name="username" placeholder="Username o email" required>

                <label for="pasword">Password</label>
                <input type="password" id="pasword" name="pasword" placeholder="Password" required>

                <button class="btn btn-primary" type="submit">Accedi</button>
            </form>

            <p>Non sei registrato? Registrati <a class="back-link" href="register_form.php">qui</a></p>
        </section>
    </main>
</body>
</html>
