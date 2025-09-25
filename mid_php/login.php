<?php
// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Get the submitted form data
  $username = $_POST['username'];
  $password = $_POST['password'];

  // Check if the username exists and the password matches
  if ($username === $storedUsername && $password === $storedPassword) {
    // Successful login
    echo "Login successful. Welcome, $username!";
  } else {
    // Invalid username or password
    echo "Invalid username or password.";
  }
}
?>