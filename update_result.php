<?php
$conn = new mysqli("localhost", "root", "", "evergreen");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$item = $conn->real_escape_string($_POST["item"]);
$size = $conn->real_escape_string($_POST["size"]);
$price = (float)$_POST["price"];

$sql = "INSERT INTO menu (item, size, price)
        VALUES ('$item', '$size', $price)";

$success = false;
$message = "";

if ($conn->query($sql) === TRUE) {
    $success = true;
    $message = "Success! $item was added to the menu.";
} else {
    $message = "Error: " . $conn->error;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Result</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-green-50 text-gray-800 font-sans">

    <header class="bg-green-800 text-white text-center py-8 shadow">
        <h1 class="text-4xl font-bold">Evergreen Café</h1>
        <p class="mt-2 text-lg">Menu Update Result</p>
        <p class="mt-1 text-sm">Kelly Cleaver</p>
    </header>

    <main class="max-w-2xl mx-auto p-6">
        <section class="bg-white rounded-lg shadow p-6 text-center">
            <?php if ($success): ?>
                <p class="text-green-700 font-bold text-xl mb-4">
                    <?php echo htmlspecialchars($message); ?>
                </p>
            <?php else: ?>
                <p class="text-red-700 font-bold text-xl mb-4">
                    <?php echo htmlspecialchars($message); ?>
                </p>
            <?php endif; ?>

            <a href="menu.php" class="inline-block bg-green-700 text-white px-5 py-2 rounded hover:bg-green-900">
                &larr; Back to Menu
            </a>
        </section>
    </main>

    <footer class="text-center text-sm text-gray-600 py-6">
        Kelly Cleaver | Evergreen Café Final Project
    </footer>

</body>
</html>