<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinique Médicale</title>

    <!-- CSS -->
    <link rel="stylesheet" href="css/style.css">

    <!-- BOXICONS -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>

<body class="login-body">

    <div class="login-container">

        <!-- LEFT -->

        <div class="login-left">

            <h1>Clinique Médicale</h1>

            <p>
                Système moderne de gestion des médecins,
                patients et rendez-vous.
            </p>

        </div>

        <!-- RIGHT -->

        <div class="login-right">

            <!-- FORM -->

            <form
                action="backend/login.php"
                method="POST"
                class="login-form">

                <h2>Connexion</h2>

                <!-- USERNAME -->

                <div class="input-box">

                    <i class='bx bx-user'></i>

                    <input
                        type="text"
                        name="username"
                        placeholder="Nom utilisateur"
                        required>

                </div>

                <!-- PASSWORD -->

                <div class="input-box">

                    <i class='bx bx-lock-alt'></i>

                    <input
                        type="password"
                        name="password"
                        placeholder="Mot de passe"
                        required>

                </div>

                <div id="loginFeedback" class="login-feedback" aria-live="polite"></div>

                <!-- BUTTON -->

                <button type="submit" class="btn-login">
                    Se connecter
                </button>

            </form>

        </div>

    </div>

</body>

</html>
<script>
    const loginForm = document.querySelector('.login-form');
    const loginFeedback = document.getElementById('loginFeedback');
    const loginButton = document.querySelector('.btn-login');

    if (loginForm && loginFeedback) {
        loginForm.addEventListener('submit', async function (event) {
            event.preventDefault();
            loginFeedback.textContent = '';
            loginFeedback.className = 'login-feedback';
            loginButton.disabled = true;
            loginButton.textContent = 'Connexion...';

            const formData = new FormData(loginForm);

            try {
                const response = await fetch(loginForm.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                const data = await response.json();
                loginFeedback.textContent = data.message || 'Erreur inattendue';
                loginFeedback.classList.add(data.success ? 'success' : 'error', 'show');
                loginForm.classList.remove('shake');

                if (data.success) {
                    loginButton.textContent = 'Connexion réussie';
                    setTimeout(() => {
                        window.location.href = data.redirect || 'dashboard.php';
                    }, 900);
                } else {
                    loginForm.classList.add('shake');
                    loginButton.textContent = 'Se connecter';
                    loginButton.disabled = false;
                }
            } catch (error) {
                loginFeedback.textContent = 'Impossible de se connecter. Vérifiez la connexion.';
                loginFeedback.classList.add('error', 'show');
                loginForm.classList.add('shake');
                loginButton.textContent = 'Se connecter';
                loginButton.disabled = false;
            }
        });
    }
</script>