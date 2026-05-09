<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Student Login</title>
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    /* Reset some default styling */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body, html {
      height: 100%;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* Fullscreen Background Image */
    .background {
      background: url('img/bg.jpeg') no-repeat center center/cover;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: -1;
    }
    /* Overlay to dim the background */
    .overlay {
      position: fixed;
      top: 0;
      left: 0;
      height: 100%;
      width: 100%;
      background-color: rgba(0, 0, 0, 0.2); /* Adjust opacity here */
      z-index: -1;
    }

    /* Center the form container */
    .login-container {
      height: 100vh;
      height:100dvh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }

    /* Glassmorphism style */
    .login-form {
      background: rgba(255, 255, 255, 0.15);
      border-radius: 16px;
      padding: 40px 20px;
      width: min(95%, 500px);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
      color: #fff;
      position:relative;
    }
    .img {
        width:70px;
        height:70px;
        border-radius:50%;
        position:absolute;
        left:50%;
        top:-35px;
        transform:translateX(-50%);
    }
    .img img {
        width:100%;
        height:100%;
        border-radius:inherit;
        object-fit:cover;
    }

    .login-form h2 {
      text-align: center;
      margin-bottom: 30px;
      color: #fff;
      letter-spacing:2px;
    }
    .login-form p {
        text-align: center;
      margin-bottom: 10px;
      color: #e3d8c3;
      color:white;
      letter-spacing:1px;
      font-size:14px;
    }

    .login-form input {
      width: 100%;
      padding: 14px;
      margin: 10px 0;
      border: none;
      border-radius: 8px;
      background: rgba(255, 255, 255, 0.2);
      color: #fff;
      font-size: 16px;
    }

    .login-form input::placeholder {
      color: #e0e0e0;
    }

    .login-form button {
      width: 100%;
      padding: 14px;
      border: none;
      border-radius: 8px;
      background-color: #f8c7b9;
      background-color: #fff;
      color: #333;
      font-size: 16px;
      margin-top: 10px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .login-form button:hover {
      /* background-color: #29b6f6; */
    }

    .signup-link {
      text-align: center;
      margin-top: 15px;
      color: #fff;
    }

    .signup-link a {
      color: #ffeb3b;
      text-decoration: none;
    }

    .btn-loader {
      border: 3px solid gray;
      border-top: 3px solid white;
      border-radius: 50%;
      width: 16px;
      height: 16px;
      margin-left: 10px;
      display: inline-block;
      vertical-align: middle;
      animation: spin 0.8s linear infinite;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
</style>
</head>
<body>
  <div class="background"></div>
  <div class="overlay"></div>

  <div class="login-container">
  
    <form class="login-form" id="loginForm">
      <div class="img">
        <img src="img/auchilogo.png">
      </div>
      <h2><i class="las la-user-alt"></i> Student Login</h2>
      <p>Login to vote your preferred candidates.</p>
      <input type="text" placeholder="Matric Number..." name="mat_no" required />
      <input type="password" placeholder="Password..." name="password" required />
      <!--<button type="submit" id="loginBtn">Login </button>-->
      <button type="submit" id="loginBtn">
        <span class="btn-text">Login</span>
        <span class="btn-loader" style="display: none;"></span>
      </button>
    </form>
  </div>
  
  <script>
    document.getElementById("loginForm").onsubmit = function(e) {
      e.preventDefault();

      const loginBtn = document.getElementById("loginBtn");
      const btnText = loginBtn.querySelector(".btn-text");
      const btnLoader = loginBtn.querySelector(".btn-loader");

      // Show loader
      btnText.textContent = "Logging in...";
      btnLoader.style.display = "inline-block";
      loginBtn.disabled = true;

      const form = new FormData(this);

      setTimeout(() => {
        fetch("ajax/handle_login.php", {
          method: "POST",
          body: form
        })
        .then(res => res.json())
        .then(data => {
          // Reset button
          btnText.textContent = "Login";
          btnLoader.style.display = "none";
          loginBtn.disabled = false;

          Swal.fire({
            icon: (data.status === "success" || data.status === "verify" || data.status === "change_password") ? "success" : "error",
            title: data.message,
            toast: true,
            position: 'top-end',
            timer: 3000,
            showConfirmButton: false
          });

          if (data.status === "verify") {
            setTimeout(() => location.href = "verify_code.php", 1500);
          } else if (data.status === "success") {
            setTimeout(() => location.href = "index.php", 1500);
          } else if (data.status === "change_password") {
            setTimeout(() => location.href = "change_password.php", 1500);
          }
        })
        .catch(() => {
          // Reset button
          btnText.textContent = "Login";
          btnLoader.style.display = "none";
          loginBtn.disabled = false;

          Swal.fire("Error", "Network error occurred. Please try again.", "error");
        });
      }, 1000);
    };
</script>
</body>
</html>