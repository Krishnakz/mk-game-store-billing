<?php  session_start();
if(isset($_SESSION['access'])){
  header('location:dashboard.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>MK Games Store - Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    min-height: 100vh;
    background: linear-gradient(135deg, #0a0a1a, #1a0a2e, #0a1a2e);
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    position: relative;
}

body::before {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image: 
        repeating-linear-gradient(0deg, transparent, transparent 2px, rgba(0,247,255,0.03) 2px, rgba(0,247,255,0.03) 4px),
        repeating-linear-gradient(90deg, transparent, transparent 2px, rgba(255,0,234,0.03) 2px, rgba(255,0,234,0.03) 4px);
    pointer-events: none;
    z-index: 0;
}

.main-box{
    min-height: 100vh;
    position: relative;
    z-index: 1;
}

.card {
    background: rgba(10, 10, 25, 0.92);
    border: 1px solid rgba(0,247,255,0.3);
    border-radius: 18px;
    box-shadow: 0 0 30px rgba(0,247,255,0.1), 0 0 20px rgba(255,0,234,0.05);
    backdrop-filter: blur(10px);
    transition: transform 0.3s, box-shadow 0.3s;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 0 40px rgba(0,247,255,0.15);
}

.gaming-icon {
    text-align: center;
    margin-bottom: 20px;
}

.gaming-icon i {
    font-size: 55px;
    background: linear-gradient(135deg, #00f7ff, #ff00ea);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

.title {
    font-size: 32px;
    font-weight: bold;
    text-align: center;
    color: #ffffff;
    text-shadow: 0 0 10px rgba(0,247,255,0.5);
    letter-spacing: 1px;
}

.sub-text{
    text-align: center;
    color: #cbd5f5;
    margin-bottom: 25px;
    font-size: 14px;
}

#MY{
    font-size: 14px;
    color: #00f7ff;
    font-weight: 600;
    margin-bottom: 8px;
    display: block;
}

.form-control {
    background: rgba(2, 6, 23, 0.95);
    border: 1px solid rgba(0,247,255,0.3);
    color: #fff;
    border-radius: 10px;
    padding: 12px 15px;
    font-size: 14px;
    transition: all 0.3s;
}

.form-control::placeholder{
    color: #6b7280;
}

.form-control:focus {
    background: rgba(2, 6, 23, 0.95);
    border-color: #00f7ff;
    box-shadow: 0 0 10px rgba(0,247,255,0.3);
    color: white;
    outline: none;
}

.btn-gaming {
    background: linear-gradient(135deg, #00f7ff, #ff00ea);
    border: none;
    color: white;
    font-weight: bold;
    border-radius: 10px;
    padding: 12px;
    transition: 0.3s ease-in-out;
    box-shadow: 0 0 15px rgba(0,247,255,0.3);
    font-size: 16px;
    cursor: pointer;
}

.btn-gaming:hover {
    transform: translateY(-2px);
    box-shadow: 0 0 25px rgba(0,247,255,0.5);
    background: linear-gradient(135deg, #00e6ff, #ff00cc);
}

.neon-line{
    height: 2px;
    background: linear-gradient(to right, transparent, #00f7ff, #ff00ea, transparent);
    margin: 15px 0 25px;
}

.alert {
    background: rgba(0, 0, 0, 0.8);
    border: 1px solid #ff4444;
    border-radius: 10px;
    color: #ff8888;
    font-size: 13px;
    text-align: center;
}

.gaming-stats {
    display: flex;
    justify-content: space-between;
    margin-top: 25px;
    padding-top: 20px;
    border-top: 1px solid rgba(0,247,255,0.15);
}

.stat-item {
    text-align: center;
    flex: 1;
}

.stat-value {
    font-size: 16px;
    font-weight: bold;
    color: #00f7ff;
}

.stat-label {
    font-size: 11px;
    color: #9ca3af;
    margin-top: 5px;
}

.key-hint {
    display: inline-block;
    background: rgba(255,255,255,0.1);
    border: 1px solid rgba(0,247,255,0.3);
    border-radius: 5px;
    padding: 2px 8px;
    font-size: 11px;
    font-family: monospace;
}

@media (max-width: 768px) {
    .title{
        font-size: 26px;
    }
    .card {
        margin: 20px;
    }
}

.input-group-text {
    background: rgba(2, 6, 23, 0.95);
    border: 1px solid rgba(0,247,255,0.3);
    border-right: none;
    color: #00f7ff;
}

.input-group .form-control {
    border-left: none;
}

.input-group .form-control:focus {
    border-left: none;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.card {
    animation: fadeIn 0.5s ease-out;
}
</style>
</head>
<body>

<div class="container main-box d-flex align-items-center">
    <div class="row justify-content-center align-items-center w-100 g-4">
        
        <div class="col-md-5 col-lg-4">
            <div class="card p-4 p-md-5">
                
                <div class="gaming-icon">
                    <i class="bi bi-controller"></i>
                </div>
                
                <h3 class="title">MK Games Store</h3>
                <div class="neon-line"></div>
                <p class="sub-text">
                    <i class="bi bi-shield-lock"></i> Admin Access Only
                </p>

                <?php if(isset($_SESSION['login_error'])): ?>
                    <div class="alert alert-danger text-center">
                        <i class="bi bi-exclamation-triangle-fill"></i> 
                        <?php echo $_SESSION['login_error']; unset($_SESSION['login_error']); ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label" id="MY">
                            <i class="bi bi-envelope"></i> Email Address
                        </label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
                            <input type="email" name="email" class="form-control" placeholder="admin@mkgames.com" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label" id="MY">
                            <i class="bi bi-key"></i> Password
                        </label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                            <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-gaming w-100" name="login">
                        <i class="bi bi-box-arrow-in-right"></i> Login Now 
                        <i class="bi bi-arrow-right"></i>
                    </button>
                </form>
                
                <div class="gaming-stats">
                    <div class="stat-item">
                        <div class="stat-value">
                            <i class="bi bi-people"></i> 500+
                        </div>
                        <div class="stat-label">Happy Customers</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value">
                            <i class="bi bi-joystick"></i> 200+
                        </div>
                        <div class="stat-label">Games Available</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value">
                            <i class="bi bi-headset"></i> 24/7
                        </div>
                        <div class="stat-label">Support</div>
                    </div>
                </div>
                
                <div class="text-center mt-3">
                    <small class="text-secondary">
                        <i class="bi bi-shield-check"></i> Secure Login | 
                        Press <span class="key-hint">Enter</span> to continue
                    </small>
                </div>
            </div>
        </div>

    </div>
</div>

<?php

include 'db.php';
if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

   $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $row = $result->fetch_assoc();

        // Plain-text password check
        if ($password == $row['password']) {

            $_SESSION['access'] = $email;
             
            echo "<script>window.open('dashboard.php','_self')</script>";

        } else {

            $_SESSION['login_error'] = "Invalid Password";
           echo "<script>window.open('login.php','_self')</script>";

        }

    } else {

        $_SESSION['login_error'] = "Invalid Email";
     echo "<script>window.open('login.php','_self')</script>";

    }

    $stmt->close();
    $conn->close();

   
}
?>
</body>
</html>