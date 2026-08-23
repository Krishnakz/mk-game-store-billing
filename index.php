<?php
session_start();
if(!isset($_SESSION['access'])) {
    header("Location: login.php");
    exit();
}
include 'db.php';

$msg = "";
$msgType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $date = $_POST['date'];
    $inward = $_POST['inward'];
    $outward = $_POST['outward'];
    $category = $_POST['category'];

    $stmt = $conn->prepare("INSERT INTO billingsystem (date, inward, outward, category) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sddd", $date, $inward, $outward, $category);

    if ($stmt->execute()) {
        $msg = "Data Saved Successfully";
        $msgType = "success";
    } else {
        $msg = "Error Saving Data";
        $msgType = "danger";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameKadai.shop - Billing Entry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            background: linear-gradient(135deg, #070b1a, #0d1329, #170b2e);
            color: #fff;
            font-family: Arial, sans-serif;
            overflow-x: hidden;
        }

        .sidebar {
            min-height: 100vh;
            background: rgba(10, 15, 30, 0.95);
            border-right: 1px solid rgba(0, 255, 255, 0.15);
            box-shadow: 0 0 20px rgba(0, 255, 255, 0.08);
        }

        .brand-title {
            color: #00f7ff;
            font-size: 28px;
            font-weight: bold;
            text-shadow: 0 0 10px #00f7ff;
            letter-spacing: 1px;
        }

        .brand-sub {
            color: #ff00ea;
            font-size: 13px;
            letter-spacing: 2px;
        }

        .sidebar .nav-link {
            color: #cbd5e1;
            border-radius: 12px;
            margin-bottom: 8px;
            padding: 12px 14px;
            transition: 0.3s;
            font-size: 15px;
        }

        .sidebar .nav-link i {
            margin-right: 10px;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: #fff;
            background: linear-gradient(90deg, rgba(0,247,255,0.18), rgba(255,0,234,0.16));
            box-shadow: 0 0 10px rgba(0,247,255,0.18);
        }

        .gaming-bg {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 15px;
        }

        .billing-card {
            width: 100%;
            max-width: 520px;
            background: rgba(15, 23, 42, 0.92);
            border: 1px solid rgba(0, 247, 255, 0.35);
            border-radius: 20px;
            box-shadow: 0 0 25px rgba(0, 247, 255, 0.15);
            padding: 30px;
        }

        .logo-title {
            text-align: center;
            font-size: 32px;
            font-weight: bold;
            color: #00f7ff;
            text-shadow: 0 0 10px #00f7ff;
            margin-bottom: 5px;
        }

        .sub-title {
            text-align: center;
            color: #ff00ea;
            font-size: 14px;
            letter-spacing: 2px;
            margin-bottom: 25px;
        }

        .section-title {
            text-align: center;
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 25px;
            color: #ffffff;
        }

        .form-label {
            color: #cbd5e1;
            font-weight: 500;
        }

        .form-control,
        .form-select {
            background: #0f172a;
            border: 1px solid rgba(0, 247, 255, 0.30);
            color: white;
            border-radius: 12px;
            padding: 12px 14px;
        }

        .form-control:focus,
        .form-select:focus {
            background: #0f172a;
            color: white;
            border-color: #00f7ff;
            box-shadow: 0 0 12px rgba(0, 247, 255, 0.25);
        }

        .form-select option {
            background: #0f172a;
            color: white;
        }

        .input-group-text {
            background: #111827;
            color: #00f7ff;
            border: 1px solid rgba(0, 247, 255, 0.30);
            border-radius: 12px 0 0 12px;
        }

        .btn-gaming {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            font-weight: bold;
            border: none;
            border-radius: 12px;
            background: linear-gradient(90deg, #00f7ff, #ff00ea);
            color: white;
            box-shadow: 0 0 15px rgba(0, 247, 255, 0.30);
            transition: 0.3s;
        }

        .btn-gaming:hover {
            transform: translateY(-2px);
            opacity: 0.95;
        }

        .alert {
            border-radius: 12px;
            font-weight: 500;
        }

        .footer-text {
            text-align: center;
            color: #94a3b8;
            font-size: 13px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
<div class="container-fluid">
  <div class="row">

    <!-- Sidebar -->
    <div class="col-lg-2 sidebar p-3">
      <div class="text-center my-3">
        <div class="brand-title">🎮GameKadai.shop</div>
        <div class="brand-sub">STORE PANEL</div>
      </div>

        <nav class="nav flex-column mt-4">
                <a class="nav-link" href="dashboard.php"><i class="bi bi-speedometer2"></i>Dashboard</a>
                <a class="nav-link active" href="index.php"><i class="bi bi-controller"></i>Daily Entry</a>
                <a class="nav-link" href="display.php"><i class="bi bi-bag-check"></i>Display Database</a>
                <a class="nav-link " href="customer.php"><i class="bi bi-people"></i>Customers Entry</a>
                <a class="nav-link" href="customerdate.php"><i class="bi bi-database"></i>Customers Data</a>
                <a class="nav-link" href="invoice.php"><i class="bi bi-receipt"></i>Invoice System</a>
                <a class="nav-link" href="#" onclick="logout()"><i class="bi bi-box-arrow-right"></i>Logout</a>
            </nav>
    </div>

    <div class="col-lg-10 p-0">

<div class="gaming-bg">
    <div class="billing-card">

        <div class="logo-title">GameKadai.shop</div>
        <div class="sub-title">BILLING ENTRY PANEL</div>

        <h3 class="section-title">Billing System</h3>

        <?php if (!empty($msg)) { ?>
            <div class="alert alert-<?php echo $msgType; ?> text-center">
                <?php echo $msg; ?>
            </div>
        <?php } ?>

        <form method="POST" action="">
            
            <div class="mb-3">
                <label for="date" class="form-label">Date</label>
                <input type="date" id="date" name="date" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="inward" class="form-label">Inward Amount</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-arrow-down-circle"></i></span>
                    <input type="number" step="0.01" id="inward" name="inward" class="form-control" placeholder="Enter inward amount" required>
                </div>
            </div>

            <div class="mb-3">
                <label for="outward" class="form-label">Outward Amount</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-arrow-up-circle"></i></span>
                    <input type="number" step="0.01" id="outward" name="outward" class="form-control" placeholder="Enter outward amount" required>
                </div>
            </div>

            <div class="mb-4">
                <label for="category" class="form-label">Category</label>
                <select id="category" name="category" class="form-select" required>
                    <option value="">Select Category</option>
                    <option value="Ads Spent">Ads Spent</option>
                    <option value="Dealer Investment">Dealer Investment</option>
                    <option value="Saving">Saving</option>
                    <option value="Other Expenses">Other Expenses</option>
                </select>
            </div>

            <button type="submit" class="btn-gaming">
                <i class="bi bi-save me-2"></i>Submit Billing Entry
            </button>

        </form>

        <div class="footer-text">
            MK Games Store Admin Billing Page
        </div>

    </div>
</div>

<script>
function logout() {
    if(confirm('Are you sure you want to logout?')) {
        window.location.href = 'logout.php';
    }
}
</script>

</body>
</html>