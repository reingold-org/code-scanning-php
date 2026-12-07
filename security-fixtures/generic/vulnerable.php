<?php

// Deliberately vulnerable. Scan fixture only; never deploy.

$db = new mysqli('localhost', 'user', 'pass', 'app');

// SQL injection: request input concatenated into a query.
$result = mysqli_query($db, "SELECT * FROM orders WHERE id = " . $_GET['id']);

// Command injection: request input passed to the shell.
system('ping -c 1 ' . $_GET['host']);

// Code injection: request input evaluated as PHP.
eval($_POST['code']);

// Cross-site scripting: request input echoed without escaping.
echo '<p>Hello ' . $_GET['name'] . '</p>';

// Unsafe deserialisation of request input.
$prefs = unserialize($_COOKIE['prefs']);
