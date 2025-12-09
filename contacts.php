<?php

session_start();
require_once 'includes/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Adds new contacts
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_contact'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $user_id = $_SESSION['user_id'];

    $stmt = $pdo->prepare("INSERT INTO contacts (user_id, name, email, phone)
    VALUES(?, ?, ?, ?)");
    $stmt->execute([$user_id, $name, $email, $phone]);
}

// Edits Contacts
if (isset($_GET['edit'])) {
    $contact_id = $_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM contacts WHERE id = ? AND user_id = ?");
    $stmt->execute([$contact_id, $_SESSION['user_id']]);
    $contact = $stmt->fetch();
}

// Updates Contacts
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_contact'])) {
    $contact_id = $_POST['contact_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $stmt = $pdo->prepare("UPDATE contacts SET name = ?, email = ?, phone = ? WHERE id = ? AND user_id = ?");
    $stmt->execute([$name, $email, $phone, $contact_id, $_SESSION['user_id']]);
    header("Location: contacts.php");
}

// Deletes Contacts
if (isset($_GET['delete'])) {
    $contact_id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM contacts WHERE id = ? AND user_id = ?");
    $stmt->execute([$contact_id, $_SESSION['user_id']]);
    header("Location: contacts.php");
}

// Fetch contacts
$stmt = $pdo->prepare("SELECT * FROM contacts WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$contacts = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacts</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="text">
        <h1 class="head">Contact Manager</h1>
    </header>
    <main class="container">
        <div id="text">
            <h2 class="head-two">Add / Edit Contact</h2>

            <form action="" method="POST">
                <input type="hidden" name="contact_id" value="<?php echo isset($contact) ? $contact['id'] : ''; ?>"> <br> <br>

                <input type="text" name="name" placeholder="Enter Name" required value="<?php echo isset($contact) ? htmlspecialchars($contact['name']) : ''; ?>"> <br> <br>

                <input type="email" name="email" placeholder="Enter a Valid Email" value="<?php echo isset($contact) ? htmlspecialchars($contact['email']) : ''; ?>"> <br> <br>

                <input type="text" name="phone" placeholder="Enter a Phone Number" value="<?php echo isset($contact) ? htmlspecialchars($contact['phone']) : ''; ?>"> <br> <br>
                
                <button type="submit" name="<?php echo isset($contact) ? 'update_contact' : 'add_contact'; ?>">
                    <?php echo isset($contact) ? 'Update Contact' : 'Add Contact'; ?>
                </button>
            </form>

            <h2 class="head-two">Your Contacts</h2>
            <ul>
                <?php foreach ($contacts as $contact): ?>
                    <li>
                        <span><?php echo htmlspecialchars($contact['name']); ?></span>
                        <div>
                            <a href="?edit=<?php echo $contact['id']; ?>">Edit</a>
                            <a href="?delete=<?php echo $contact['id']; ?>">Delete</a>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </main>
</body>
</html>