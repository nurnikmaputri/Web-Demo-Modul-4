<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlipPlay - Creator Studio</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #101010;
            color: white;
            font-family: Arial, sans-serif;
        }

        header {
            min-height: 75px;
            padding: 15px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #171717;
            border-bottom: 1px solid #333;
        }

        .logo {
            color: #ff8a24;
            font-size: 27px;
            font-weight: bold;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        nav a {
            color: #ddd;
            text-decoration: none;
        }

        nav a:hover {
            color: #ff8a24;
        }

        button {
            cursor: pointer;
        }

        .logout-btn, .primary-btn {
            background: #ff8a24;
            color: #111;
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            font-weight: bold;
        }

        .container {
            max-width: 1150px;
            margin: auto;
            padding: 40px 5%;
        }

        .heading {
            margin-bottom: 30px;
        }

        .heading h1 {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .heading p {
            color: #999;
        }

        .panel {
            background: #1b1b1b;
            border: 1px solid #333;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 35px;
        }

        .panel h2 {
            margin-bottom: 22px;
            font-size: 21px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
        }

        input, select, textarea {
            width: 100%;
            padding: 13px;
            background: #101010;
            color: white;
            border: 1px solid #444;
            border-radius: 6px;
            outline: none;
            font-family: Arial, sans-serif;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #ff8a24;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        input[type="file"] {
            padding: 10px;
        }

        .field-error {
            display: block;
            color: #ff7777;
            font-size: 12px;
            margin-top: 7px;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .secondary-btn {
            background: #333;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
        }

        button:disabled {
            opacity: .6;
            cursor: not-allowed;
        }

        .message {
            display: none;
            padding: 13px;
            margin-bottom: 18px;
            border-radius: 6px;
            font-size: 14px;
            line-height: 1.5;
        }

        .message.success {
            display: block;
            background: #173522;
            color: #80e3a0;
        }

        .message.error {
            display: block;
            background: #351919;
            color: #ff8585;
        }

        .media-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
        }

        .media-card {
            background: #1b1b1b;
            border: 1px solid #333;
            border-radius: 9px;
            overflow: hidden;
        }

        .media-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            background: #292929;
        }

        .media-info {
            padding: 15px;
        }

        .media-info h3 {
            margin-bottom: 8px;
        }

        .category {
            color: #ff8a24;
            font-size: 12px;
            margin-bottom: 9px;
            text-transform: uppercase;
        }

        .description {
            color: #aaa;
            font-size: 13px;
            line-height: 1.5;
            margin-bottom: 15px;
        }

        .card-actions {
            display: flex;
            gap: 8px;
        }

        .edit-btn, .delete-btn {
            flex: 1;
            border: none;
            border-radius: 5px;
            padding: 9px;
            font-weight: bold;
        }

        .edit-btn {
            background: #ff8a24;
            color: #111;
        }

        .delete-btn {
            background: #8e2525;
            color: white;
        }

        .empty-state {
            color: #999;
            padding: 20px 0;
        }

        @media(max-width: 600px) {
            header {
                gap: 15px;
                flex-wrap: wrap;
            }

            nav {
                gap: 12px;
            }

            .heading h1 {
                font-size: 27px;
            }

            .panel {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="logo">FLIPPLAY.</div>

    <nav>
        <a href="/">Home</a>
        <span style="color:#ff8a24">Creator Studio</span>
        <button class="logout-btn" onclick="logout()">Logout</button>
    </nav>
</header>

<main class="container">

    <section class="heading">
        <h1>Creator Studio</h1>
        <p>Kelola dan publikasikan konten FlipPlay kamu.</p>
    </section>

    <section class="panel">

        <h2 id="form-title">Tambah Konten Baru</h2>

        <div id="message" class="message"></div>

        <form id="media-form">

            <div class="form-group">
                <label for="title">Judul Konten *</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    placeholder="Contoh: Demon Slayer"
                    required
                >
                <span class="field-error" id="error-title"></span>
            </div>

            <div class="form-group">
                <label for="type">Jenis Konten *</label>
                <select id="type" name="type" required>
                    <option value="">Pilih jenis konten</option>
                    <option value="anime">Anime</option>
                    <option value="manga">Manga</option>
                    <option value="drama">Drama</option>
                    <option value="light novel">Light Novel</option>
                </select>
                <span class="field-error" id="error-type"></span>
            </div>

            <div class="form-group">
                <label for="genre">Genre</label>
                <input
                    type="text"
                    id="genre"
                    name="genre"
                    placeholder="Contoh: Action, Fantasy"
                >
                <span class="field-error" id="error-genre"></span>
            </div>

            <div class="form-group">
                <label for="description">Deskripsi</label>
                <textarea
                    id="description"
                    name="description"
                    placeholder="Masukkan deskripsi konten..."
                ></textarea>
                <span class="field-error" id="error-description"></span>
            </div>

            <div class="form-group">
                <label for="image">Cover / Gambar</label>
                <input
                    type="file"
                    id="image"
                    name="image"
                    accept=".jpg,.jpeg,.png,.webp"
                >
                <small style="color:#999;display:block;margin-top:8px">
                    Format JPG, JPEG, PNG, WEBP. Maksimal 10 MB.
                    Saat mengedit, gambar boleh dikosongkan jika tidak ingin menggantinya.
                </small>
                <span class="field-error" id="error-image"></span>
            </div>

            <div class="form-actions">
                <button type="submit" class="primary-btn" id="submit-btn">
                    Tambah Konten
                </button>

                <button
                    type="button"
                    class="secondary-btn"
                    id="cancel-btn"
                    onclick="resetForm()"
                    style="display:none"
                >
                    Batal Edit
                </button>
            </div>

        </form>

    </section>

    <section>
        <h2 style="margin-bottom:22px">Daftar Konten FlipPlay</h2>

        <div id="media-list" class="media-list">
            <p class="empty-state">Memuat konten...</p>
        </div>
    </section>

</main>

<script>
    const API_URL = '/api';
    const token = localStorage.getItem('flipplay_token');

    let editingId = null;

    const form = document.getElementById('media-form');
    const submitButton = document.getElementById('submit-btn');
    const messageBox = document.getElementById('message');

    function showMessage(message, type) {
        messageBox.textContent = message;
        messageBox.className = 'message ' + type;
    }

    function clearMessage() {
        messageBox.textContent = '';
        messageBox.className = 'message';
    }

    function clearErrors() {
        document.querySelectorAll('.field-error').forEach(element => {
            element.textContent = '';
        });
    }

    function showValidationErrors(errors) {
        clearErrors();

        Object.keys(errors).forEach(field => {
            const errorElement = document.getElementById('error-' + field);

            if (errorElement) {
                errorElement.textContent = errors[field][0];
            }
        });
    }

    async function apiRequest(url, options = {}) {
        const response = await fetch(url, {
            ...options,
            headers: {
                'Accept': 'application/json',
                'Authorization': 'Bearer ' + token,
                ...(options.headers || {})
            }
        });

        let result = {};

        try {
            result = await response.json();
        } catch (error) {
            result = {};
        }

        if (response.status === 401) {
            localStorage.removeItem('flipplay_token');
            localStorage.removeItem('flipplay_user');
            localStorage.removeItem('flipplay_role');

            window.location.href =
                '/login?message=' + encodeURIComponent('Sesi berakhir. Silakan login kembali.');

            throw new Error('Sesi login telah berakhir.');
        }

        if (response.status === 403) {
            throw new Error(
                result.message || 'Kamu tidak memiliki akses ke fitur ini.'
            );
        }

        if (!response.ok) {
            const error = new Error(
                result.message || 'Terjadi kesalahan pada server.'
            );

            error.validationErrors = result.errors || null;

            throw error;
        }

        return result;
    }

    // Memastikan pengguna benar-benar creator
    async function checkCreatorAccess() {
        if (!token) {
            window.location.href = '/login';
            return false;
        }

        try {
            const result = await apiRequest(`${API_URL}/auth/me`);

            if (!result.user || result.user.role !== 'creator') {
                document.body.innerHTML = `
                    <div style="padding:70px 20px;text-align:center;color:white;background:#101010;min-height:100vh">
                        <h1 style="color:#ff8a24;margin-bottom:15px">403 - Access Denied</h1>
                        <p style="color:#aaa;margin-bottom:25px">
                            Halaman ini hanya dapat diakses oleh Creator.
                        </p>
                        <a href="/" style="color:#ff8a24">Kembali ke Homepage</a>
                    </div>
                `;

                return false;
            }

            return true;

        } catch (error) {
            if (error.message !== 'Sesi login telah berakhir.') {
                console.error(error);
                window.location.href = '/';
            }

            return false;
        }
    }

    // Mengambil semua media
    async function loadMedia() {
        const mediaList = document.getElementById('media-list');

        try {
            mediaList.innerHTML =
                '<p class="empty-state">Memuat konten...</p>';

            const result = await apiRequest(`${API_URL}/media`);

            mediaList.innerHTML = '';

            if (!result.data || result.data.length === 0) {
                mediaList.innerHTML =
                    '<p class="empty-state">Belum ada konten tersedia.</p>';
                return;
            }

            result.data.forEach(media => {
                const card = document.createElement('article');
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
                    media.type + ' / ' + (media.genre || 'Tanpa genre');

                const description = document.createElement('p');
                description.className = 'description';
                description.textContent =
                    media.description || 'Tidak ada deskripsi.';

                const actions = document.createElement('div');
                actions.className = 'card-actions';

                const editButton = document.createElement('button');
                editButton.className = 'edit-btn';
                editButton.textContent = 'Edit';
                editButton.onclick = () => editMedia(media);

                const deleteButton = document.createElement('button');
                deleteButton.className = 'delete-btn';
                deleteButton.textContent = 'Hapus';
                deleteButton.onclick = () => deleteMedia(media.id);

                actions.append(editButton, deleteButton);
                info.append(title, category, description, actions);
                card.append(image, info);

                mediaList.appendChild(card);
            });

        } catch (error) {
            console.error(error);

            if (error.message !== 'Sesi login telah berakhir.') {
                mediaList.innerHTML = '';

                const message = document.createElement('p');
                message.className = 'empty-state';
                message.textContent = error.message;

                mediaList.appendChild(message);
            }
        }
    }

    // Tambah atau edit media
    form.addEventListener('submit', async function(event) {
        event.preventDefault();

        clearMessage();
        clearErrors();

        const formData = new FormData(form);

        let url = `${API_URL}/media`;
        let method = 'POST';

        if (editingId !== null) {
            url = `${API_URL}/media/${editingId}`;
            formData.append('_method', 'PUT');
        }

        submitButton.disabled = true;
        submitButton.textContent = 'Menyimpan...';

        try {
            await apiRequest(url, {
                method,
                body: formData
            });

            showMessage(
                editingId !== null
                    ? 'Konten berhasil diperbarui!'
                    : 'Konten berhasil ditambahkan!',
                'success'
            );

            resetForm(false);
            await loadMedia();

        } catch (error) {
            console.error(error);

            if (error.validationErrors) {
                showValidationErrors(error.validationErrors);
                showMessage('Periksa kembali data yang kamu masukkan.', 'error');
            } else if (error.message !== 'Sesi login telah berakhir.') {
                showMessage(error.message, 'error');
            }

        } finally {
            submitButton.disabled = false;
            submitButton.textContent =
                editingId !== null ? 'Simpan Perubahan' : 'Tambah Konten';
        }
    });

    // Mengisi form untuk edit
    function editMedia(media) {
        editingId = media.id;

        document.getElementById('title').value = media.title || '';
        document.getElementById('type').value = media.type || '';
        document.getElementById('genre').value = media.genre || '';
        document.getElementById('description').value =
            media.description || '';

        document.getElementById('form-title').textContent =
            'Edit Konten: ' + media.title;

        submitButton.textContent = 'Simpan Perubahan';

        document.getElementById('cancel-btn').style.display = 'inline-block';

        clearErrors();
        clearMessage();

        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }

    // Reset form
    function resetForm(showStatus = true) {
        form.reset();
        editingId = null;

        document.getElementById('form-title').textContent =
            'Tambah Konten Baru';

        submitButton.textContent = 'Tambah Konten';

        document.getElementById('cancel-btn').style.display = 'none';

        clearErrors();

        if (showStatus) {
            clearMessage();
        }
    }

    // Hapus media
    async function deleteMedia(id) {
        const confirmed = confirm(
            'Apakah kamu yakin ingin menghapus konten ini?'
        );

        if (!confirmed) return;

        try {
            await apiRequest(`${API_URL}/media/${id}`, {
                method: 'DELETE'
            });

            showMessage('Konten berhasil dihapus.', 'success');

            if (editingId === id) {
                resetForm(false);
            }

            await loadMedia();

        } catch (error) {
            if (error.message !== 'Sesi login telah berakhir.') {
                showMessage(error.message, 'error');
            }
        }
    }

    // Logout
    async function logout() {
        const button = document.querySelector('.logout-btn');
        button.disabled = true;
        button.textContent = 'Logging out...';

        try {
            await apiRequest(`${API_URL}/auth/logout`, {
                method: 'POST'
            });

            localStorage.removeItem('flipplay_token');
            localStorage.removeItem('flipplay_user');
            localStorage.removeItem('flipplay_role');

            window.location.href = '/';

        } catch (error) {
            if (error.message !== 'Sesi login telah berakhir.') {
                alert(error.message);
                button.disabled = false;
                button.textContent = 'Logout';
            }
        }
    }

    // Jalankan halaman
    document.addEventListener('DOMContentLoaded', async function() {
        const allowed = await checkCreatorAccess();

        if (allowed) {
            await loadMedia();
        }
    });
</script>

</body>
</html>
