<?php
session_start();

// Default to login view
$activeTab = "login";  
$error = "";

// Connect to the database (example connection)
$conn = new mysqli("localhost", "root", "", "techieez_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Process Registration Form
    if (isset($_POST['register'])) {
        $username = trim($_POST['reg_username']);
        $email    = trim($_POST['reg_email']);
        $password = $_POST['reg_password'];

        // Check for duplicates
        $sql = "SELECT * FROM users WHERE username='$username' OR email='$email'";
        $result = $conn->query($sql);
        if ($result && $result->num_rows > 0) {
            $error = "Username or Email already exists.";
            $activeTab = "register";  // Stay on registration view on error
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$hashed_password')";
            if ($conn->query($sql) === TRUE) {
                $_SESSION["username"] = $username;
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Registration failed: " . $conn->error;
                $activeTab = "register";
            }
        }
    }

    // Process Login Form
    if (isset($_POST['login'])) {
        $username = trim($_POST['login_username']);
        $password = $_POST['login_password'];

        $sql = "SELECT * FROM users WHERE username='$username'";
        $result = $conn->query($sql);
        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user["password"])) {
                $_SESSION["username"] = $user["username"];
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Invalid password.";
                $activeTab = "login";
            }
        } else {
            $error = "User not found.";
            $activeTab = "login";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Techieez</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
        <div class="navbar">
            <div class="logo">
                <a href="index.html"><img src="Images/logo.png" width="125px"></a>
            </div>
            <nav>
                <ul id="menuItems">
                    <li><a href="index.html">Home</a></li>
                    <li><a href="aboutus.html">About Us</a></li>
                    <li><a href="products.php">Products</a></li>
                    <li><a href="contactus.html">Contact Us</a></li>
                    <li><a href="account.php">Account</a></li>
                    <li><a href="admin_login.php">Admin Login</a></li>
                </ul>
            </nav>
            <a href="cart.php"><img src="Images/cart.png" width="30px" height="30px"></a>
            <img src="Images/menu.png" class="menu-icon" onclick="menutoggle()">
        </div>

  <!-- Account Page -->
  <div class="account-page">
      <div class="container">
          <div class="row">
              <div class="col-2">
                  <div class="form-container">
                      <div class="form-btn">
                          <span onclick="login()">Login</span>
                          <span onclick="register()">Register</span>
                          <hr id="Indicator">
                      </div>

                      <!-- Display error messages -->
                      <?php if (!empty($error)): ?>
                          <p style="color:red; text-align:center;"><?php echo $error; ?></p>
                      <?php endif; ?>

                      <!-- Login Form -->
                      <form id="LoginForm" action="" method="POST">
                          <input type="text" name="login_username" placeholder="Username" required>
                          <input type="password" name="login_password" placeholder="Password" required>
                          <button type="submit" class="btn" name="login">Login</button><br>
                          <a href="#">Forgot password?</a>
                      </form>

                      <!-- Register Form -->
                      <form id="RegForm" action="" method="POST">
                          <input type="text" name="reg_username" placeholder="Username" required>
                          <input type="email" name="reg_email" placeholder="Email" required>
                          <input type="password" name="reg_password" placeholder="Password" required>
                          <button type="submit" class="btn" name="register">Register</button>
                      </form>
                  </div>
              </div>
          </div>
      </div>
  </div>

  <script>
      // MENU TOGGLE FUNCTION
      var menuItems = document.getElementById("menuItems");
      if (menuItems) {
          menuItems.style.maxHeight = "0px";
          function menutoggle() {
              if (menuItems.style.maxHeight === "0px") {
                  menuItems.style.maxHeight = "200px";
              } else {
                  menuItems.style.maxHeight = "0px";
              }
          }
      }

      // FORM UI HANDLING
      var LoginForm = document.getElementById("LoginForm");
      var RegForm = document.getElementById("RegForm");
      var Indicator = document.getElementById("Indicator");

      function register() {
          RegForm.style.transition = "transform 0.3s ease";
          LoginForm.style.transition = "transform 0.3s ease";
          Indicator.style.transition = "transform 0.3s ease";

          RegForm.style.transform = "translateX(0px)";
          LoginForm.style.transform = "translateX(0px)";
          Indicator.style.transform = "translateX(100px)";
      }

      function login() {
          RegForm.style.transition = "transform 0.3s ease";
          LoginForm.style.transition = "transform 0.3s ease";
          Indicator.style.transition = "transform 0.3s ease";

          RegForm.style.transform = "translateX(500px)";
          LoginForm.style.transform = "translateX(500px)";
          Indicator.style.transform = "translateX(0px)";
      }

      function resetToLogin() {
          RegForm.style.transition = "none";
          LoginForm.style.transition = "none";
          Indicator.style.transition = "none";

          RegForm.style.transform = "translateX(500px)";
          LoginForm.style.transform = "translateX(500px)";
          Indicator.style.transform = "translateX(0px)";

          void LoginForm.offsetWidth;

          setTimeout(function(){
              RegForm.style.transition = "transform 0.3s ease";
              LoginForm.style.transition = "transform 0.3s ease";
              Indicator.style.transition = "transform 0.3s ease";
          }, 10);
      }

      function logout() {
          resetToLogin();
          alert("You have been logged out.");
      }

      window.onload = function () {
          <?php
              if (isset($activeTab) && $activeTab === "register") {
                  echo "register();";
              } else {
                  echo "resetToLogin();";
              }
          ?>
      };
  </script>

</body>
</html>
