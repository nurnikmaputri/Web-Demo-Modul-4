<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlipPlay - Discover Your Next Story</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #101010;
            color: #fff;
            font-family: Arial, sans-serif;
        }

        header {
            min-height: 75px;
            padding: 12px 5%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #171717;
            border-bottom: 1px solid #292929;
        }

        .logo {
            color: #ff8a24;
            font-size: 28px;
            font-weight: bold;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        nav a {
            color: #ddd;
            text-decoration: none;
        }

        nav a:hover {
            color: #ff8a24;
        }

        .login-btn, .logout-btn {
            background: #ff8a24;
            color: #111;
            border: none;
            border-radius: 7px;
            padding: 13px 25px;
            font-weight: bold;
            cursor: pointer;
        }

        .logout-btn {
            background: #333;
            color: white;
        }

        .hero {
            min-height: 510px;
            padding: 90px 5%;
            display: flex;
            align-items: center;
            background:
                linear-gradient(90deg, #101010 15%, rgba(16,16,16,.85) 60%, rgba(16,16,16,.3)),
                linear-gradient(0deg, #101010, transparent),
                url('https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?w=1600')
                center/cover;
        }

        .hero-content {
            max-width: 680px;
        }

        .tag {
            color: #ff8a24;
            font-size: 14px;
            font-weight: bold;
            letter-spacing: 3px;
        }

        .hero h1 {
            font-size: 58px;
            line-height: 1.2;
            margin: 20px 0;
        }

        .hero p {
            color: #ccc;
            font-size: 19px;
            line-height: 1.7;
            margin-bottom: 30px;
        }

        .hero-btn {
            display: inline-block;
            background: #ff8a24;
            color: #111;
            padding: 16px 30px;
            border-radius: 7px;
            text-decoration: none;
            font-weight: bold;
        }

        .content {
            padding: 45px 5%;
        }

        .section-title {
            font-size: 27px;
            margin-bottom: 28px;
        }

        .media-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 22px;
        }

        .media-card {
            background: #1c1c1c;
            border-radius: 9px;
            overflow: hidden;
            transition: transform .2s;
        }

        .media-card:hover {
            transform: translateY(-5px);
        }

        .media-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            background: #292929;
        }

        .media-info {
            padding: 15px;
        }

        .media-info h3 {
            font-size: 17px;
            margin-bottom: 9px;
        }

        .media-info .category {
            color: #ff8a24;
            font-size: 12px;
            text-transform: uppercase;
            margin-bottom: 9px;
        }

        .media-info .description {
            color: #aaa;
            font-size: 13px;
            line-height: 1.5;
        }

        .empty-state {
            color: #999;
            padding: 25px 0;
        }

        .welcome-user {
            color: #ff8a24;
            font-size: 13px;
        }

        .message {
            color: #ff8a24;
            font-size: 13px;
            padding: 8px 5%;
        }

        footer {
            padding: 30px 5%;
            border-top: 1px solid #292929;
            color: #777;
            text-align: center;
            margin-top: 30px;
        }

        @media(max-width: 600px) {
            header {
                padding: 12px 5%;
            }

            nav {
                gap: 12px;
                flex-wrap: wrap;
                justify-content: flex-end;
            }

            nav a {
                font-size: 13px;
            }

            .logo {
                font-size: 21px;
            }

            .hero {
                padding: 70px 5%;
                min-height: 420px;
            }

            .hero h1 {
                font-size: 38px;
            }

            .hero p {
                font-size: 15px;
            }

            .content {
                padding: 30px 5%;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <header>
        <div class="logo">FLIPPLAY.</div>

        <nav id="navigation">
            <a href="/">Home</a>
            <a href="#movies">Movies</a>

            <a href="/login" class="login-btn">Login</a>
            <a href="/register">Register</a>
        </nav>
    </header>

    <div id="status-message" class="message"></div>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-content">

            <div class="tag">WELCOME TO FLIPPLAY</div>

            <h1>
                Unlimited Movies.
                Unlimited Stories.
            </h1>

            <p>
                Temukan berbagai film dan hiburan favoritmu
                dalam satu tempat. Nikmati pengalaman menonton
                yang lebih seru bersama FlipPlay.
            </p>

            <a href="#movies" class="hero-btn">
                Explore Movies
            </a>

        </div>
    </section>

    <!-- MOVIES -->
    <section class="content" id="movies">

        <h2 class="section-title">Popular Movies</h2>

        <div id="media-list" class="media-list">
            <p class="empty-state">Memuat konten FlipPlay...</p>
        </div>

    </section>

    <!-- FOOTER -->
    <footer>
        © 2026 FlipPlay. All Rights Reserved.
    </footer>

    <script>
        const API_URL = '/api';

        // Menghapus data login
        function clearLogin() {
            localStorage.removeItem('flipplay_token');
            localStorage.removeItem('flipplay_user');
            localStorage.removeItem('flipplay_role');
        }

        // Mengatur navigasi berdasarkan role
        function renderNavigation(user) {
            const navigation = document.getElementById('navigation');

            navigation.innerHTML = `
                <a href="/">Home</a>
                <a href="#movies">Movies</a>
            `;

            if (!user) {
                navigation.innerHTML += `
                    <a href="/login" class="login-btn">Login</a>
                    <a href="/register">Register</a>
                `;
                return;
            }

            const welcome = document.createElement('span');
            welcome.className = 'welcome-user';
            welcome.textContent = 'Hi, ' + user.name;

            navigation.appendChild(welcome);

            if (user.role === 'creator') {
                const creatorLink = document.createElement('a');
                creatorLink.href = '/creator-studio';
                creatorLink.textContent = 'Creator Studio';
                navigation.appendChild(creatorLink);
            }

            const logoutButton = document.createElement('button');
            logoutButton.className = 'logout-btn';
            logoutButton.textContent = 'Logout';
            logoutButton.onclick = logout;

            navigation.appendChild(logoutButton);
        }

        // Memeriksa token dan identitas pengguna ke backend
        async function checkLogin() {
            const token = localStorage.getItem('flipplay_token');

            if (!token) {
                renderNavigation(null);
                return;
            }

            try {
                const response = await fetch(`${API_URL}/auth/me`, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${token}`
                    }
                });

                if (response.status === 401) {
                    clearLogin();
                    renderNavigation(null);

                    document.getElementById('status-message').textContent =
                        'Sesi kamu telah berakhir. Silakan login kembali.';

                    return;
                }

                if (!response.ok) {
                    throw new Error('Gagal memeriksa akun.');
                }

                const result = await response.json();
                const user = result.user;

                localStorage.setItem('flipplay_user', JSON.stringify(user));
                localStorage.setItem('flipplay_role', user.role);

                renderNavigation(user);

            } catch (error) {
                console.error('Auth error:', error);

                const savedUser = localStorage.getItem('flipplay_user');

                if (savedUser) {
                    renderNavigation(JSON.parse(savedUser));
                } else {
                    renderNavigation(null);
                }
            }
        }

        // Logout melalui endpoint JWT
        async function logout() {
            const token = localStorage.getItem('flipplay_token');

            if (!token) {
                clearLogin();
                window.location.href = '/';
                return;
            }

            const logoutButton = document.querySelector('.logout-btn');

            if (logoutButton) {
                logoutButton.disabled = true;
                logoutButton.textContent = 'Logging out...';
            }

            try {
                const response = await fetch(`${API_URL}/auth/logout`, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${token}`
                    }
                });

                if (!response.ok) {
                    if (response.status !== 401) {
                        throw new Error('Logout gagal. Silakan coba lagi.');
                    }
                }

                clearLogin();
                window.location.href = '/';

            } catch (error) {
                console.error(error);

                if (logoutButton) {
                    logoutButton.disabled = false;
                    logoutButton.textContent = 'Logout';
                }

                alert(error.message);
            }
        }

        // Mengambil data media dari API
        async function loadMedia() {
            const mediaList = document.getElementById('media-list');

            try {
                mediaList.innerHTML =
                    '<p class="empty-state">Memuat konten...</p>';

                const response = await fetch(`${API_URL}/media`, {
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error('Gagal mengambil data media.');
                }

                const result = await response.json();

                mediaList.innerHTML = '';

                if (!result.data || result.data.length === 0) {
                    mediaList.innerHTML =
                        '<p class="empty-state">Belum ada konten tersedia.</p>';
                    return;
                }

                result.data.forEach(media => {
                    const card = document.createElement('div');
                    card.className = 'media-card';

                    const image = document.createElement('img');
                    image.src = media.image || '';
                    image.alt = media.title;

                    image.onerror = function () {
                        this.style.display = 'none';
                    };

                    const info = document.createElement('div');
                    info.className = 'media-info';

                    const title = document.createElement('h3');
                    title.textContent = media.title;

                    const category = document.createElement('p');
                    category.className = 'category';
                    category.textContent =
                        media.type + ' / ' + media.genre;

                    const description = document.createElement('p');
                    description.className = 'description';
                    description.textContent = media.description;

                    info.append(title, category, description);
                    card.append(image, info);
                    mediaList.appendChild(card);
                });

            } catch (error) {
                console.error(error);

                mediaList.innerHTML =
                    '<p class="empty-state">Gagal memuat konten FlipPlay. Silakan refresh halaman.</p>';
            }
        }

        // Jalankan saat halaman dibuka
        document.addEventListener('DOMContentLoaded', async function () {
            await checkLogin();
            await loadMedia();
        });
    </script>

</body>
</html>
