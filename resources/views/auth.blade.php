<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlipPlay - Account</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background: #101010;
            color: white;
            font-family: Arial, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .auth-container {
            width: 100%;
            max-width: 430px;
            background: #1b1b1b;
            padding: 38px;
            border-radius: 14px;
            border: 1px solid #333;
        }

        .logo {
            color: #ff8a24;
            font-size: 30px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 28px;
        }

        h2 {
            text-align: center;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #999;
            font-size: 14px;
            margin-bottom: 28px;
        }

        .tabs {
            display: flex;
            margin-bottom: 25px;
            border-bottom: 1px solid #444;
        }

        .tabs a {
            width: 50%;
            text-align: center;
            padding: 13px;
            color: #999;
            text-decoration: none;
        }

        .tabs a.active {
            color: #ff8a24;
            border-bottom: 2px solid #ff8a24;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 13px;
            border-radius: 7px;
            border: 1px solid #444;
            background: #101010;
            color: white;
            outline: none;
        }

        input:focus {
            border-color: #ff8a24;
        }

        .submit-btn {
            width: 100%;
            padding: 14px;
            background: #ff8a24;
            border: none;
            border-radius: 7px;
            color: #111;
            font-weight: bold;
            font-size: 15px;
            cursor: pointer;
            margin-top: 10px;
        }

        .submit-btn:disabled {
            opacity: .6;
            cursor: not-allowed;
        }

        .message {
            display: none;
            padding: 12px;
            margin-bottom: 18px;
            border-radius: 6px;
            font-size: 13px;
            line-height: 1.5;
        }

        .error {
            display: block;
            color: #ff7777;
            background: #351919;
        }

        .success {
            display: block;
            color: #79dc9a;
            background: #173522;
        }

        .back-link {
            display: block;
            text-align: center;
            color: #aaa;
            margin-top: 25px;
            text-decoration: none;
            font-size: 13px;
        }

        .back-link:hover {
            color: #ff8a24;
        }
    </style>
</head>

<body>

    <div class="auth-container">

        <div class="logo">FLIPPLAY.</div>

        <h2 id="page-title">Welcome Back!</h2>

        <p class="subtitle" id="page-subtitle">
            Login untuk melanjutkan pengalaman FlipPlay.
        </p>

        <div class="tabs">
            <a href="/login" id="login-tab">Login</a>
            <a href="/register" id="register-tab">Register</a>
        </div>

        <div id="message" class="message"></div>

        <form id="auth-form">

            <div class="form-group" id="name-group">
                <label for="name">Nama Lengkap</label>
                <input
                    type="text"
                    id="name"
                    placeholder="Masukkan nama lengkap"
                >
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    placeholder="Masukkan email"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <button type="submit" class="submit-btn" id="submit-btn">
                Login
            </button>

        </form>

        <a href="/" class="back-link">
            ← Kembali ke Homepage
        </a>

    </div>

    <script>
        const isRegister = window.location.pathname === '/register';

        const form = document.getElementById('auth-form');
        const nameGroup = document.getElementById('name-group');
        const nameInput = document.getElementById('name');
        const submitButton = document.getElementById('submit-btn');
        const messageBox = document.getElementById('message');

        if (isRegister) {
            document.getElementById('page-title').textContent = 'Create Account';
            document.getElementById('page-subtitle').textContent =
                'Daftar dan mulai menjelajahi FlipPlay.';
            document.getElementById('register-tab').classList.add('active');
            nameGroup.style.display = 'block';
            nameInput.required = true;
            submitButton.textContent = 'Create Account';
        } else {
            document.getElementById('page-title').textContent = 'Welcome Back!';
            document.getElementById('page-subtitle').textContent =
                'Login untuk melanjutkan pengalaman FlipPlay.';
            document.getElementById('login-tab').classList.add('active');
            nameGroup.style.display = 'none';
            nameInput.required = false;
        }

        function showMessage(message, type) {
            messageBox.textContent = message;
            messageBox.className = 'message ' + type;
        }

        function clearMessage() {
            messageBox.textContent = '';
            messageBox.className = 'message';
        }

        form.addEventListener('submit', async function(event) {
            event.preventDefault();

            clearMessage();

            submitButton.disabled = true;
            submitButton.textContent = 'Memproses...';

            const payload = {
                email: document.getElementById('email').value,
                password: document.getElementById('password').value
            };

            if (isRegister) {
                payload.name = nameInput.value;
            }

            const endpoint = isRegister
                ? '/api/auth/register'
                : '/api/auth/login';

            try {
                const response = await fetch(endpoint, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });

                const result = await response.json();

                if (!response.ok) {
                    if (result.errors) {
                        const errors = Object.values(result.errors)
                            .flat()
                            .join(' ');
                        throw new Error(errors);
                    }

                    throw new Error(
                        result.message || 'Terjadi kesalahan.'
                    );
                }

                localStorage.setItem('flipplay_token', result.token);
                localStorage.setItem('flipplay_user', JSON.stringify(result.user));
                localStorage.setItem('flipplay_role', result.user.role);

                showMessage(
                    isRegister
                        ? 'Registrasi berhasil! Mengalihkan ke homepage...'
                        : 'Login berhasil! Mengalihkan ke homepage...',
                    'success'
                );

                setTimeout(() => {
                    window.location.href = '/';
                }, 1000);

            } catch (error) {
                showMessage(error.message, 'error');
            } finally {
                submitButton.disabled = false;
                submitButton.textContent = isRegister
                    ? 'Create Account'
                    : 'Login';
            }
        });
    </script>

</body>
</html>
