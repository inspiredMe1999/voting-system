<?php
  require 'includes/autoload.php';

  if (!isset($_SESSION['student_id']) && $_SESSION['is_verified'] != 1) {
      header('Location: login.php');
      exit;
  }

  $student_id = $_SESSION['student_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Set New Password</title>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
  <style>
    body {
      font-family: Arial;
      background: #f2f2f2;
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      min-height: 100dvh;
      padding:15px;
      background: url('img/bg.jpeg') no-repeat center center/cover;
    }
    p {
      letter-spacing:2px;
      padding:10px;
    }
    form {
      background: rgba(255, 255, 255, 0.15);
      border-radius: 16px;
      padding: 40px 25px;
      width: min(95%, 500px);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
      color: #fff;
      position:relative;
    }
    
    input {
      width: 95%;
      padding: 12px;
      margin-top: 10px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 8px;
    }
    button {
      padding: 12px;
      margin-top: 10px;
      width: 100%;
      background: #007bff;
      color: white;
      border: none;
      border-radius: 4px;
      font-weight: bold;
      cursor: pointer;
    }
    button:disabled {
      background: #aaa;
      cursor: not-allowed;
    }
  </style>
</head>
<body>
  <form id="passwordForm">
    <h2><i class="las la-lock"></i> Set Your Password</h2>
    <p>Set a new password to avoid easy access to your account.</p>
    <label>New Password:</label>
    <input type="password" name="new_password" id="new_password" placeholder="New password" required>
    <label>Confirm Password:</label>
    <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm password" required>
    <button type="submit">Save Password</button>
  </form>

  <script>
    /* Password submission form */
    document.getElementById("passwordForm").addEventListener("submit", function(e) {
      e.preventDefault();

      const newPassword = document.getElementById("new_password").value;
      const confirmPassword = document.getElementById("confirm_password").value;

      if (newPassword.length < 6) {
        
        Swal.fire({
            icon: 'error',
            title: "Password must be at least 6 characters",
            toast: true,
            position: 'top-end',
            timer: 3000,
            showConfirmButton: false
          });
        return;
      }

      if (newPassword !== confirmPassword) {
        
        Swal.fire({
            icon: 'error',
            title: "Passwords do not match",
            toast: true,
            position: 'top-end',
            timer: 3000,
            showConfirmButton: false
          });
        return;
      }

      fetch('ajax/save_password.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: `new_password=${encodeURIComponent(newPassword)}&confirm_password=${encodeURIComponent(confirmPassword)}`
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          Swal.fire({
            icon: 'success',
            title: data.message,
            toast: true,
            position: 'top-end',
            timer: 3000,
            showConfirmButton: false
          }).then(() => {
            window.location.href = "index.php";
          });
        } else {
          Swal.fire({
            icon: 'error',
            title: data.message,
            toast: true,
            position: 'top-end',
            timer: 3000,
            showConfirmButton: false
          });
        }
      })
      .catch(err => {
        console.error(err);
        Swal.fire("Error", "Something went wrong", "error");
      });
    });
  </script>
</body>
</html>