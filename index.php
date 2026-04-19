<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinica Medicală</title>
    <script src="https://cdn.tailwindcss.com"></script>
        <!--template css pentru formatare mai usoara-->
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .hero-bg
        {
            background-image: linear-gradient(to bottom, rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('https://www.shutterstock.com/image-photo/stethoscope-on-light-blue-table-260nw-1947435760.jpg');
        }
        .page {
            display: none;
        }

        .page.active {
            display: block;
            }

        .error {
            color: red;
            font-size: 0.875rem;
        }
    </style>
</head>
<body class="bg-gray-100">
<?php
session_start();
$isLoggedIn = isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true;
?>
<!-- NAvigation Bar -->
    <nav class="bg-blue-600 text-white p-4">
        <ul class="flex space-x-6 justify-center">
            <li><a href="#" class="nav-link" data-page="home">Acasă</a></li>
            <li><a href="#" class="nav-link" data-page="services">Servicii Medicale</a></li>
            <li><a href="#" class="nav-link" data-page="doctors">Medici</a></li>
            <li><a href="#" class="nav-link" data-page="gallery">Galerie</a></li>
            <li><a href="#" class="nav-link" data-page="contact">Contact</a></li>
            <li><a href="#" class="nav-link" data-page="admin">Administrare</a></li>
        </ul>
    </nav>

 <!-- Pagina de acasa -->
    <div id="home" class="page active pt-16">
    <!-- sectiune de bun venit -->
        <section class="hero-bg text-white py-24">
            <div class="container mx-auto px-6 text-center">
                <h1 class="text-5xl font-bold mb-4">Bine ați venit la Clinica Medicală</h1>
                <p class="text-xl mb-6">Oferim servicii medicale de înaltă calitate cu o echipă dedicată sănătății dumneavoastră.</p>
                
                <a href="#" class="nav-link bg-blue-600 text-white px-6 py-3 rounded-full font-semibold hover:bg-blue-700" data-page="services">Descoperă Serviciile Noastre</a>
            </div>
        </section>

    <!-- Sectiunea despre noi -->
        <section class="bg-white py-12">
            <div class="container mx-auto px-6">
                <h2 class="text-3xl font-semibold text-center mb-8">Despre Noi</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="flex items-center">
                        <img src="https://t4.ftcdn.net/jpg/03/72/38/93/360_F_372389334_ALenDHD00b5X6KRp8KRvx5GLrhvJWnCX.jpg" alt="Echipa Medicală" class="w-full rounded-lg shadow-md">
                    </div>
                    <div class="flex flex-col justify-center">
                        <p class="text-lg mb-4">Clinica noastră este dedicată sănătății și bunăstării pacienților noștri. Cu o echipă de profesioniști experimentați și tehnologie modernă, oferim tratamente personalizate pentru nevoile dumneavoastră.</p>
                        <p class="text-lg">Ne mândrim cu abordarea noastră empatică și cu angajamentul de a vă ajuta să trăiți o viață sănătoasă.</p>
                    </div>
                </div>
            </div>
        </section>

    <!-- Sectiunea Contact Info-->
        <section class="bg-gray-100 py-12">
            <div class="container mx-auto px-6">
                <h2 class="text-3xl font-semibold text-center mb-8">Contactați-ne</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white p-6 rounded-lg shadow-md text-center">
                    <!-- formatare iconite -->
                        <svg class="w-12 h-12 mx-auto mb-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <h3 class="text-xl font-semibold mb-2">Adresa</h3>
                        <p>Str. Sănătății Nr. 123, București</p>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow-md text-center">
                     <!-- formatare iconite -->
                        <svg class="w-12 h-12 mx-auto mb-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        <h3 class="text-xl font-semibold mb-2">Telefon</h3>
                        <p>012 3456 7890</p>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow-md text-center">
                     <!-- formatare iconite -->
                        <svg class="w-12 h-12 mx-auto mb-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        <h3 class="text-xl font-semibold mb-2">Email</h3>
                        <p>contact@clinicamedicala.ro</p>
                    </div>
                </div>
            </div>
        </section>
    </div>

<!-- Pagina servicii-->
    <div id="services" class="page container mx-auto p-6">
        <h1 class="text-3xl font-bold mb-4">Servicii Medicale</h1>
        <div id="services-list">
            <?php
            ini_set('display_errors', 1);
            ini_set('display_startup_errors', 1);
            error_reporting(E_ALL);
            $conn = new mysqli("localhost", "root", "", "clinica_medicala");
            if ($conn->connect_error) {
            echo "<p class='text-red-500'>Eroare de conexiune la baza de date: " . htmlspecialchars($conn->connect_error) . "</p>";
            } else {
            $result = $conn->query("SELECT s.nume AS specializare, m.nume AS serviciu, m.descriere, m.pret
            FROM specializari s
            LEFT JOIN servicii_medicale m ON s.id = m.specializare_id
            ORDER BY s.nume, m.nume");
            if ($result === false) {
            echo "<p class='text-red-500'>Eroare la interogare: " . htmlspecialchars($conn->error) . "</p>";
            } elseif ($result->num_rows > 0) {
            $current_specializare = "";
            while ($row = $result->fetch_assoc()) {
            if ($row['specializare'] != $current_specializare) {
            if ($current_specializare != "") {
            echo "</ul>";
            }
            $current_specializare = $row['specializare'];
            echo "<h2 class='text-2xl font-semibold mt-4'>" . htmlspecialchars($current_specializare) . "</h2>";
            echo "<ul class='list-disc pl-6'>
                ";
                }
                echo "
                <li>" . htmlspecialchars($row['serviciu']) . " - " . htmlspecialchars($row['descriere']) . " (Preț: " . number_format($row['pret'], 2) . " RON)</li>";
                }
                if ($current_specializare != "") {
                echo "
            </ul>";
            }
            } else {
            echo "<p class='text-gray-500'>Nu există servicii disponibile.</p>";
            }
            $conn->close();
            }
            ?>
        </div>
    </div>

<!-- Pagina doctori-->
    <div id="doctors" class="page container mx-auto p-6">
        <h1 class="text-3xl font-bold mb-4">Echipa Medicală</h1>
        <div id="doctors-list" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <?php
            ini_set('display_errors', 1);
            ini_set('display_startup_errors', 1);
            error_reporting(E_ALL);
            $conn = new mysqli("localhost", "root", "", "clinica_medicala");
            if ($conn->connect_error) {
            echo "<p class='text-red-500'>Eroare de conexiune la baza de date: " . htmlspecialchars($conn->connect_error) . "</p>";
            } else {
            $result = $conn->query("SELECT nume, specializare, descriere FROM medici ORDER BY nume");
            if ($result === false) {
            echo "<p class='text-red-500'>Eroare la interogare: " . htmlspecialchars($conn->error) . "</p>";
            } elseif ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
            echo "<div class='bg-white p-4 rounded shadow'>
                ";
                echo "<h3 class='text-xl font-semibold'>" . htmlspecialchars($row['nume']) . "</h3>";
                echo "<p><strong>Specializare:</strong> " . htmlspecialchars($row['specializare']) . "</p>";
                echo "<p>" . htmlspecialchars($row['descriere']) . "</p>";
                echo "
            </div>";
            }
            } else {
            echo "<p class='text-gray-500'>Nu există medici disponibili.</p>";
            }
            $conn->close();
            }
            ?>
        </div>
    </div>

<!-- Pagina galerie-->
    <div id="gallery" class="page container mx-auto p-6">
        <h1 class="text-3xl font-bold mb-4">Galerie</h1>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <img src="https://www.dental-med.ro/wp-content/uploads/2021/11/Poza_CDGjpg-1.jpg" alt="Clinica 1" class="rounded">
            <img src="https://www.dental-med.ro/wp-content/uploads/2021/09/RD22212.jpg" alt="Clinica 2" class="rounded">
            <img src="https://fourdesign.ro/wp-content/uploads/2022/05/Poza-coperta-1024x640.jpg" alt="Clinica 3" class="rounded">
         </div>
    </div>

<!-- Pagina contact, nu se salveza nicaieri, doar va afisa un mesaj-->    
    <div id="contact" class="page container mx-auto p-6">
        <h1 class="text-3xl font-bold mb-4">Contact</h1>
        <form id="contact-form" action="contact.php" method="POST">
            <div class="mb-4">
                <label for="name" class="block">Nume:</label>
                <input type="text" id="name" name="name" class="w-full p-2 border rounded">
                <span id="name-error" class="error"></span>
            </div>
            <div class="mb-4">
                <label for="email" class="block">Email:</label>
                <input type="email" id="email" name="email" class="w-full p-2 border rounded">
                <span id="email-error" class="error"></span>
            </div>
            <div class="mb-4">
                <label for="message" class="block">Mesaj:</label>
                <textarea id="message" name="message" class="w-full p-2 border rounded"></textarea>
                <span id="message-error" class="error"></span>
            </div>
            <button type="submit" class="bg-blue-600 text-white p-2 rounded">Trimite</button>
        </form>
    </div>


<!-- Pagina administrare -->
    <div id="admin" class="page container mx-auto p-6">
        <h1 class="text-3xl font-bold mb-4">Administrare</h1>
        <div id="login-form" class="<?php echo $isLoggedIn ? 'hidden' : ''; ?>">
            <h2 class="text-2xl">Autentificare</h2>
            <form id="admin-login-form" action="admin_login.php" method="POST">
                <div class="mb-4">
                    <label for="username" class="block">Utilizator:</label>
                    <input type="text" id="username" name="username" class="w-full p-2 border rounded">
                    <span id="username-error" class="error"></span>
                </div>
                <div class="mb-4">
                    <label for="password" class="block">Parolă:</label>
                    <input type="password" id="password" name="password" class="w-full p-2 border rounded">
                    <span id="password-error" class="error"></span>
                </div>
                <button type="submit" class="bg-blue-600 text-white p-2 rounded">Autentificare</button>
            </form>
        </div>
        <div id="admin-panel" class="<?php echo $isLoggedIn ? '' : 'hidden'; ?>">
            <?php if ($isLoggedIn) include 'admin_panel.php'; ?>
        </div>
    </div>

    <script>
        // Page Navigation
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                document.querySelectorAll('.page').forEach(page => page.classList.remove('active'));
                document.querySelector(`#${link.dataset.page}`).classList.add('active');
            });
        });

        // Show admin page if URL has #admin
        if (window.location.hash === '#admin') {
            document.querySelectorAll('.page').forEach(page => page.classList.remove('active'));
            document.querySelector('#admin').classList.add('active');
        }

        // Contact Form Validation
        document.getElementById('contact-form').addEventListener('submit', (e) => {
            e.preventDefault();
            let valid = true;
            const name = document.getElementById('name');
            const email = document.getElementById('email');
            const message = document.getElementById('message');

            document.getElementById('name-error').textContent = '';
            document.getElementById('email-error').textContent = '';
            document.getElementById('message-error').textContent = '';

            if (!name.value.trim()) {
                document.getElementById('name-error').textContent = 'Numele este obligatori';
                valid = false;
            }
            if (!email.value.match(/^[^\s@]+@[^\s@]+\.[^\s@]+$/)) {
                document.getElementById('email-error').textContent = 'Email invalid';
                valid = false;
            }
            if (!message.value.trim()) {
                document.getElementById('message-error').textContent = 'Mesajul este obligatoriu';
                valid = false;
            }

            if (valid) e.target.submit();
        });

        // Admin Login Form Validation
        document.getElementById('admin-login-form').addEventListener('submit', (e) => {
            e.preventDefault();
            let valid = true;
            const username = document.getElementById('username');
            const password = document.getElementById('password');

            document.getElementById('username-error').textContent = '';
            document.getElementById('password-error').textContent = '';

            if (!username.value.trim()) {
                document.getElementById('username-error').textContent = 'Utilizatorul este obligatoriu';
                valid = false;
            }
            if (!password.value.trim()) {
                document.getElementById('password-error').textContent = 'Parola este obligatorie';
                valid = false;
            }

            if (valid) {
                // AJAX login
                const formData = new FormData(e.target);
                fetch('admin_login.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.text())
                .then(data => {
                    if (data === 'success') {
                        // Load admin panel
                        fetch('admin_panel.php')
                        .then(response => response.text())
                        .then(html => {
                            document.getElementById('login-form').classList.add('hidden');
                            document.getElementById('admin-panel').classList.remove('hidden');
                            document.getElementById('admin-panel').innerHTML = html;
                        });
                    } else {
                        alert(data);
                    }
                });
            }
        });
    </script>
</body>
</html>