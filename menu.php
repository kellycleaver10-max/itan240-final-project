<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evergreen Café Menu</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-green-50 text-gray-800 font-sans">

    <header class="bg-green-800 text-white text-center py-8 shadow">
        <h1 class="text-4xl font-bold">Evergreen Café</h1>
        <p class="mt-2 text-lg">Add and View Menu Items</p>
        <p class="mt-1 text-sm">Kelly Cleaver</p>
    </header>

    <main class="max-w-5xl mx-auto p-6">

        <section class="bg-white rounded-lg shadow p-6 mb-8">
            <h2 class="text-2xl font-bold text-green-800 mb-4">Add a New Menu Item</h2>

            <form method="post" action="update_result.php" class="space-y-4">
                <div>
                    <label class="block font-semibold mb-1">Item Name:</label>
                    <input type="text" name="item" required class="w-full border border-gray-300 rounded px-3 py-2">
                </div>

                <div>
                    <label class="block font-semibold mb-1">Size:</label>
                    <input type="text" name="size" required class="w-full border border-gray-300 rounded px-3 py-2">
                </div>

                <div>
                    <label class="block font-semibold mb-1">Price ($):</label>
                    <input type="number" name="price" step="0.01" min="0" required class="w-full border border-gray-300 rounded px-3 py-2">
                </div>

                <button type="submit" class="bg-green-700 text-white px-5 py-2 rounded hover:bg-green-900">
                    Add Item
                </button>
            </form>
        </section>

        <section class="bg-white rounded-lg shadow p-6">
            <h2 class="text-2xl font-bold text-green-800 mb-4">Current Menu</h2>

            <table class="w-full border-collapse">
                <tr class="bg-green-700 text-white">
                    <th class="border px-4 py-2">ID</th>
                    <th class="border px-4 py-2">Item</th>
                    <th class="border px-4 py-2">Size</th>
                    <th class="border px-4 py-2">Price</th>
                </tr>

                <?php
                $conn = new mysqli("localhost", "root", "", "evergreen");

                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }

                $result = $conn->query("SELECT id, item, size, price FROM menu ORDER BY id");

                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr class='hover:bg-green-100'>";
                        echo "<td class='border px-4 py-2'>" . $row["id"] . "</td>";
                        echo "<td class='border px-4 py-2'>" . htmlspecialchars($row["item"]) . "</td>";
                        echo "<td class='border px-4 py-2'>" . htmlspecialchars($row["size"]) . "</td>";
                        echo "<td class='border px-4 py-2'>$" . number_format($row["price"], 2) . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4' class='border px-4 py-2 text-center'>No items in the menu yet.</td></tr>";
                }

                $conn->close();
                ?>
            </table>
        </section>

    </main>

    <footer class="text-center text-sm text-gray-600 py-6">
        Kelly Cleaver | Evergreen Café Final Project
    </footer>

</body>
</html>