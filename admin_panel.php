<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: index.php#admin");
    exit;
}

$conn = new mysqli("localhost", "root", "", "clinica_medicala");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Output just the admin panel content
?>
        <h1 class="text-3xl font-bold mb-4">Panou Administrare</h1>
        <a href="logout.php" class="bg-red-600 text-white p-2 rounded mb-4 inline-block">Deconectare</a>

        <!-- Manage Specializations -->
        <h2 class="text-2xl font-semibold mt-6">Gestiune Specializări</h2>
        <form action="manage_specializari.php" method="POST" class="mb-4">
            <input type="hidden" name="action" value="add">
            <div class="mb-4">
                <label for="nume" class="block">Nume Specializare:</label>
                <input type="text" id="nume" name="nume" class="w-full p-2 border rounded">
                <span id="nume-error" class="error"></span>
            </div>
            <button type="submit" class="bg-blue-600 text-white p-2 rounded">Adaugă</button>
        </form>
        <table class="w-full border-collapse border">
            <tr><th class="border p-2">Nume</th><th class="border p-2">Acțiuni</th></tr>
            <?php
            $result = $conn->query("SELECT * FROM specializari");
            while ($row = $result->fetch_assoc()) {
                echo "<tr><td class='border p-2'>{$row['nume']}</td>";
                echo "<td class='border p-2'>";
                echo "<form action='manage_specializari.php' method='POST' class='inline'>";
                echo "<input type='hidden' name='action' value='edit'>";
                echo "<input type='hidden' name='id' value='{$row['id']}'>";
                echo "<input type='text' name='nume' value='{$row['nume']}' class='p-1 border rounded'>";
                echo "<button type='submit' class='bg-yellow-600 text-white p-1 rounded ml-2'>Editează</button>";
                echo "</form>";
                echo "<form action='manage_specializari.php' method='POST' class='inline ml-2'>";
                echo "<input type='hidden' name='action' value='delete'>";
                echo "<input type='hidden' name='id' value='{$row['id']}'>";
                echo "<button type='submit' class='bg-red-600 text-white p-1 rounded'>Șterge</button>";
                echo "</form></td></tr>";
            }
            ?>
        </table>

        <!-- Manage Services -->
        <h2 class="text-2xl font-semibold mt-6">Gestiune Servicii Medicale</h2>
        <form action="manage_servicii.php" method="POST" class="mb-4">
            <input type="hidden" name="action" value="add">
            <div class="mb-4">
                <label for="specializare_id" class="block">Specializare:</label>
                <select id="specializare_id" name="specializare_id" class="w-full p-2 border rounded">
                    <?php
                    $result = $conn->query("SELECT * FROM specializari");
                    while ($row = $result->fetch_assoc()) {
                        echo "<option value='{$row['id']}'>{$row['nume']}</option>";
                    }
                    ?>
                </select>
                <span id="specializare_id-error" class="error"></span>
            </div>
            <div class="mb-4">
                <label for="nume_serviciu" class="block">Nume Serviciu:</label>
                <input type="text" id="nume_serviciu" name="nume" class="w-full p-2 border rounded">
                <span id="nume_serviciu-error" class="error"></span>
            </div>
            <div class="mb-4">
                <label for="descriere" class="block">Descriere:</label>
                <textarea id="descriere" name="descriere" class="w-full p-2 border rounded"></textarea>
            </div>
            <div class="mb-4">
                <label for="pret" class="block">Preț (RON):</label>
                <input type="number" id="pret" name="pret" step="0.01" class="w-full p-2 border rounded">
                <span id="pret-error" class="error"></span>
            </div>
            <button type="submit" class="bg-blue-600 text-white p-2 rounded">Adaugă</button>
        </form>
        <table class="w-full border-collapse border">
            <tr><th class="border p-2">Specializare</th><th class="border p-2">Nume</th><th class="border p-2">Descriere</th><th class="border p-2">Preț</th><th class="border p-2">Acțiuni</th></tr>
            <?php
            $result = $conn->query("SELECT m.id, s.nume AS specializare, m.nume, m.descriere, m.pret FROM servicii_medicale m JOIN specializari s ON m.specializare_id = s.id");
            while ($row = $result->fetch_assoc()) {
                echo "<tr><td class='border p-2'>{$row['specializare']}</td><td class='border p-2'>{$row['nume']}</td><td class='border p-2'>{$row['descriere']}</td><td class='border p-2'>{$row['pret']}</td>";
                echo "<td class='border p-2'>";
                echo "<form action='manage_servicii.php' method='POST' class='inline'>";
                echo "<input type='hidden' name='action' value='edit'>";
                echo "<input type='hidden' name='id' value='{$row['id']}'>";
                echo "<select name='specializare_id' class='p-1 border rounded'>";
                $spec_result = $conn->query("SELECT * FROM specializari");
                while ($spec = $spec_result->fetch_assoc()) {
                    $selected = $spec['nume'] == $row['specializare'] ? 'selected' : '';
                    echo "<option value='{$spec['id']}' $selected>{$spec['nume']}</option>";
                }
                echo "</select>";
                echo "<input type='text' name='nume' value='{$row['nume']}' class='p-1 border rounded'>";
                echo "<input type='text' name='descriere' value='{$row['descriere']}' class='p-1 border rounded'>";
                echo "<input type='number' name='pret' value='{$row['pret']}' step='0.01' class='p-1 border rounded'>";
                echo "<button type='submit' class='bg-yellow-600 text-white p-1 rounded ml-2'>Editează</button>";
                echo "</form>";
                echo "<form action='manage_servicii.php' method='POST' class='inline ml-2'>";
                echo "<input type='hidden' name='action' value='delete'>";
                echo "<input type='hidden' name='id' value='{$row['id']}'>";
                echo "<button type='submit' class='bg-red-600 text-white p-1 rounded'>Șterge</button>";
                echo "</form></td></tr>";
            }
            ?>
        </table>

        <!-- Manage Doctors -->
        <h2 class="text-2xl font-semibold mt-6">Gestiune Medici</h2>
        <form action="manage_medici.php" method="POST" class="mb-4">
            <input type="hidden" name="action" value="add">
            <div class="mb-4">
                <label for="nume_medic" class="block">Nume:</label>
                <input type="text" id="nume_medic" name="nume" class="w-full p-2 border rounded">
                <span id="nume_medic-error" class="error"></span>
            </div>
            <div class="mb-4">
                <label for="specializare_medic" class="block">Specializare:</label>
                <input type="text" id="specializare_medic" name="specializare" class="w-full p-2 border rounded">
                <span id="specializare_medic-error" class="error"></span>
            </div>
            <div class="mb-4">
                <label for="descriere_medic" class="block">Descriere:</label>
                <textarea id="descriere_medic" name="descriere" class="w-full p-2 border rounded"></textarea>
            </div>
            <button type="submit" class="bg-blue-600 text-white p-2 rounded">Adaugă</button>
        </form>
        <table class="w-full border-collapse border">
            <tr><th class="border p-2">Nume</th><th class="border p-2">Specializare</th><th class="border p-2">Descriere</th><th class="border p-2">Acțiuni</th></tr>
            <?php
            $result = $conn->query("SELECT * FROM medici");
            while ($row = $result->fetch_assoc()) {
                echo "<tr><td class='border p-2'>{$row['nume']}</td><td class='border p-2'>{$row['specializare']}</td><td class='border p-2'>{$row['descriere']}</td>";
                echo "<td class='border p-2'>";
                echo "<form action='manage_medici.php' method='POST' class='inline'>";
                echo "<input type='hidden' name='action' value='edit'>";
                echo "<input type='hidden' name='id' value='{$row['id']}'>";
                echo "<input type='text' name='nume' value='{$row['nume']}' class='p-1 border rounded'>";
                echo "<input type='text' name='specializare' value='{$row['specializare']}' class='p-1 border rounded'>";
                echo "<input type='text' name='descriere' value='{$row['descriere']}' class='p-1 border rounded'>";
                echo "<button type='submit' class='bg-yellow-600 text-white p-1 rounded ml-2'>Editează</button>";
                echo "</form>";
                echo "<form action='manage_medici.php' method='POST' class='inline ml-2'>";
                echo "<input type='hidden' name='action' value='delete'>";
                echo "<input type='hidden' name='id' value='{$row['id']}'>";
                echo "<button type='submit' class='bg-red-600 text-white p-1 rounded'>Șterge</button>";
                echo "</form></td></tr>";
            }
            $conn->close();
            ?>
        </table>