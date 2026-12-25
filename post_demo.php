<form method="post">
    <label> Username: </label>
    <input type="text" name="username">
    <button type="submit">Submit</button>
</form>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['username'] ?? '');
    echo "Hello, " . htmlspecialchars($name);
}

