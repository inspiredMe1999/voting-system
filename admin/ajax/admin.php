<?php
    session_start();
    include '../includes/config.php';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = $_POST['username'];
        $password = $_POST['password'];

        $sql = "SELECT * FROM admins WHERE username = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $admin = $result->fetch_assoc();
            if (password_verify($password, $admin['password'])) {
                $_SESSION['admin'] = $admin['username'];
                echo json_encode(['status' => 'success', 'message' => 'Login Successful']);
                exit();
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Incorrect username or password!']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Incorrect username or password!']);
        }
    }

    $conn->close();
?>