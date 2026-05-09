<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta name="viewport" content="width=device-width,initial-scale=1">
      <link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
      <title>Admin Login</title>
      
      <link rel="stylesheet" href="css/adminLogin.css">
      <link rel="preconnect" href="https://fonts.gstatic.com">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
      <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">
      <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
      <style>
        body {
  font-family: Arial, sans-serif;
  background: #f4f6f8;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
  height: 100dvh;
  background: url("../img/bg.jpeg") no-repeat center center/cover;
}
.login-container {
  background: rgba(255, 255, 255, 0.15);
  border-radius: 16px;
  padding: 40px 20px;
  width: min(95%, 500px);
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
  box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
  color: #fff;
  position: relative;
}
h2 {
  text-align: center;
  margin-bottom: 1.5rem;
}
label {
  margin: 10px 0;
}
input[type="text"],
input[type="password"] {
  width: 95%;
  padding: 0.7rem;
  margin-bottom: 1rem;
  margin-top: 10px;
  border: 1px solid #ccc;
  border-radius: 4px;
}
button {
  width: 100%;
  padding: 0.7rem;
  background-color: #007bff;
  border: none;
  color: white;
  font-size: 1rem;
  border-radius: 4px;
  cursor: pointer;
}
.error {
  color: red;
  margin-bottom: 1rem;
  text-align: center;
}

      </style>
    </head>
    <body>
      <div class="login-container">
        <form id="adminLogin">
            <h2>Admin Login </h2>

            <label for="username">Username</label>
            <input type="text" placeholder="Username" name="username" id="username" required>

            <label for="password">Password</label>
            <input type="password" placeholder="Password" name="password" id="password" required>

            <button type="submit">Log In</button>
        </form>
      </div>
    
      <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
      <script>
        document.getElementById('adminLogin').addEventListener('submit', function(e) {
          e.preventDefault();
          const form = document.getElementById('adminLogin');
          const formData = new FormData(form);

          fetch('ajax/admin.php', {
              method: 'POST',
              body: formData
          })
          .then(res => res.json())
          .then(data => {
              Swal.fire({
                  toast: true,
                  icon: data.status,
                  title: data.message,
                  position: 'top-end',
                  showConfirmButton: false,
                  timer: 3000
              });

              if (data.status === 'success') {
                  form.reset();
                  setTimeout(() => window.location.href = "index.php" , 1500);
              }
            })
            .catch(err => {
              Swal.fire({
                toast: true,
                icon: 'error',
                title: 'An error occurred',
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
              });
            });
          });
      </script>
    </body>
  </html>
