<?php
  require 'includes/autoload.php';

  if (!isset($_SESSION['student_id']) && $_SESSION['is_verified'] != 1) {
      header('Location: login.php');
      exit;
  }
  $student_id = $_SESSION['student_id'];

  // Automatically clear expired verification codes
  $current_time = date('Y-m-d H:i:s');
  date_default_timezone_set('Africa/Lagos'); // or your location
  $conn->query("
    UPDATE students 
    SET verification_code = NULL, code_expiry = NULL 
    WHERE student_id = $student_id AND code_expiry < NOW()
  ");

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Verify Code</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
  <link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f2f4f8;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 15px;
      min-height: 100vh;
      min-height:100dvh;
      background: url('img/bg.jpeg') no-repeat center center/cover;
    }

    .verify-box {
      background: rgba(255, 255, 255, 0.15);
      border-radius: 16px;
      padding: 40px 25px;
      width: min(95%, 500px);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
      color: #fff;
      position:relative;
      text-align: center;
    }
    p {
      letter-spacing:1.5px;
      padding:10px;
    }

    input {
      width: 95%;
      padding: 12px;
      font-size: 16px;
      margin: 8px auto;
      border: 1px solid #ccc;
      border-radius: 8px;
    }

    button {
      padding: 10px 20px;
      margin-top: 10px;
      font-size: 16px;
      background-color: #007bff;
      border: none;
      color: white;
      border-radius: 6px;
      cursor: pointer;
    }

    button:hover {
      background-color: #0056b3;
    }

    #verifyBtn {
      display: block;
      width: 100%;
      color:white;
    }
    .btn-text {
        /* color:white; */
    }

    #resendBtn {
      background: transparent;
      color: #5fcfebff;
    }
    
    #resendBtn:disabled, button:disabled {
      color: lightgray;
      cursor: not-allowed;
    }
    
    .spinner {
      border: 2px solid white;
      border-top: 2px solid #0056b3;
      border-right: 2px solid #0056b3;
      border-radius: 50%;
      width: 14px;
      height: 14px;
      animation: spin 0.6s linear infinite;
      display: inline-block;
      vertical-align: middle;
      margin-right: 6px;
    }

    @keyframes spin {
      to {
        transform: rotate(360deg);
      }
    }

    @media (max-width: 480px) {
      .verify-box {
        padding: 25px 20px;
      }

      input, button {
        font-size: 15px;
      }
    }
  </style>
</head>
<body>
  <div class="verify-box">
    <h2><i class="las la-envelope"></i> Verify Your Email</h2>
    <p>Enter the 6-digit verification code sent to your registered email.</p>
    <form id="verifyForm">
      <input type="text" name="code" id="code" placeholder="6-digit code" maxlength="6" required><br>
      <button type="submit" id="verifyBtn"><span class="btn-text">Verify</span></button>
      <p>Didn't get verification code?</p>
      <button type="button" name="resend" id="resendBtn" disabled><span class="btn-text">Resend Code (60s)</span></button>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    let resendBtn = document.getElementById("resendBtn");
    let countdown = 60;
    let verifyBtn = document.getElementById("verifyBtn");

    function startCountdown() {
      resendBtn.disabled = true;
      let interval = setInterval(() => {
        countdown--;
        resendBtn.querySelector('.btn-text').innerText = `Resend Code (${countdown}s)`;
        if (countdown <= 0) {
          clearInterval(interval);
          resendBtn.querySelector('.btn-text').innerText = "Resend Code";
          resendBtn.disabled = false;
        }
      }, 1000);
    }

    window.onload = startCountdown;

    document.getElementById('verifyForm').addEventListener('submit', function(e) {
      e.preventDefault();
      const code = document.getElementById('code').value.trim();
      if (!code) return;

      // Show spinner in Verify button
      verifyBtn.disabled = true;
      const originalText = verifyBtn.querySelector('.btn-text').innerText;
      verifyBtn.querySelector('.btn-text').innerHTML = `<span class="spinner"></span>Verifying...`;

      // Delay before actual fetch
      setTimeout(() => {
        fetch('ajax/verify_code.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: new URLSearchParams({ code, action: 'verify' })
        })
        .then(res => res.json())
        .then(data => {
          Swal.fire({
            icon: data.status,
            title: data.message,
            toast: true,
            position: 'top-end',
            timer: 3000,
            showConfirmButton: false
          }).then(() => {
            if (data.status === 'success') {
              window.location.href = 'change_password.php';
            }
          });
        })
        .catch(() => {
          Swal.fire('Error', 'Something went wrong.', 'error');
        })
        .finally(() => {
          verifyBtn.disabled = false;
          verifyBtn.querySelector('.btn-text').innerText = originalText;
        });
      }, 2000);
    });

    resendBtn.addEventListener('click', function() {
      resendBtn.disabled = true;
      const originalText = resendBtn.querySelector('.btn-text').innerText;
      resendBtn.querySelector('.btn-text').innerHTML = `<span class="spinner"></span>Resending code...`;

      fetch('ajax/verify_code.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({ action: 'resend' })
      })
      .then(res => res.json())
      .then(data => {
        Swal.fire({
          icon: data.status,
          title: data.message,
          toast: true,
          position: 'top-end',
          timer: 3000,
          showConfirmButton: false
        });
        countdown = 60;
        startCountdown();
      })
      .catch(() => {
        Swal.fire('Error', 'Failed to resend code.', 'error');
        resendBtn.disabled = false;
        resendBtn.querySelector('.btn-text').innerText = originalText;
      });
    });
</script>
</body>
</html>