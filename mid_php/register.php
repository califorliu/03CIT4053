<?php
// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Get the submitted form data
  $username = $_POST['username'];
  $password = $_POST['password'];
  $firstName = $_POST['firstName'];
  $lastName = $_POST['lastName'];
  $address = $_POST['address'];
  $email = $_POST['email'];
  $dob = $_POST['dob'];
  $phone = $_POST['phone'];

  // Create an array to store the user information
  $user_info = array(
    'username' => $username,
    'password' => $password,
    'firstName' => $firstName,
    'lastName' => $lastName,
    'address' => $address,
    'email' => $email,
    'dob' => $dob,
    'phone' => $phone
  );

  // Save user info in local storage
  echo "<script>localStorage.setItem('userInfo', JSON.stringify(" . json_encode($user_info) . "))</script>";

  echo "Registration successful. User information has been stored.";
}
?>