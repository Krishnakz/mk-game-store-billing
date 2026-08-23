<?php
session_start();
if(!isset($_SESSION['access'])) {
    header("Location: login.php");
    exit();
}
include 'db.php';

$msg = "";
$msgType = "";
$from_date = "";
$to_date   = "";

/* DELETE */
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);

    $del = $conn->prepare("DELETE FROM customersdate WHERE id = ?");
    $del->bind_param("i", $delete_id);

    if ($del->execute()) {
        $msg = "Record deleted successfully ✅";
        $msgType = "success";
    } else {
        $msg = "Delete failed ❌";
        $msgType = "danger";
    }
}

/* UPDATE */
if (isset($_POST['update'])) {
    $id            = intval($_POST['id']);
    $order_id      = $_POST['order_id'];
    $customer_name = $_POST['customer_name'];
    $game_name     = $_POST['game_name'];
    $amount        = $_POST['amount'];
    $status        = $_POST['status'];
    $date          = $_POST['date'];

    $upd = $conn->prepare("UPDATE customersdate SET order_id=?, customer_name=?, game_name=?, amount=?, status=?, date=? WHERE id=?");
    $upd->bind_param("ssssssi", $order_id, $customer_name, $game_name, $amount, $status, $date, $id);

    if ($upd->execute()) {
        $msg = "Record updated successfully ✅";
        $msgType = "success";
    } else {
        $msg = "Update failed ❌";
        $msgType = "danger";
    }
    $upd->close();
}

/* FILTER */
$sql = "SELECT * FROM customersdate";
$params = [];
$types = "";

if (isset($_GET['filter']) && ($_GET['from_date'] != "" || $_GET['to_date'] != "")) {
    $from_date = $_GET['from_date'] ?? "";
    $to_date   = $_GET['to_date'] ?? "";

    if (!empty($from_date) && !empty($to_date)) {
        $sql .= " WHERE date BETWEEN ? AND ?";
        $params[] = $from_date;
        $params[] = $to_date;
        $types .= "ss";
    } elseif (!empty($from_date)) {
        $sql .= " WHERE date >= ?";
        $params[] = $from_date;
        $types .= "s";
    } elseif (!empty($to_date)) {
        $sql .= " WHERE date <= ?";
        $params[] = $to_date;
        $types .= "s";
    }
}

$sql .= " ORDER BY id DESC";

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameKadai.shop - Customer Data</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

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

        .topbar {
            background: rgba(13, 19, 41, 0.95);
            border-bottom: 1px solid rgba(0,255,255,0.12);
        }

        .glass-card {
            background: rgba(16, 24, 48, 0.88);
            border: 1px solid rgba(0,255,255,0.12);
            border-radius: 18px;
            box-shadow: 0 0 18px rgba(0,255,255,0.08);
            color: #fff;
        }

        .section-title {
            font-size: 22px;
            font-weight: 600;
        }

        .form-control,
        .form-select {
            background: #0a1020;
            border: 1px solid rgba(0,255,255,0.2);
            color: #fff;
            border-radius: 12px;
        }

        .form-control:focus,
        .form-select:focus {
            background: #0a1020;
            color: #fff;
            border-color: #00f7ff;
            box-shadow: 0 0 10px rgba(0,247,255,0.25);
        }

        .form-label {
            color: #cbd5e1;
        }

        .btn-neon {
            background: linear-gradient(90deg, #00f7ff, #ff00cc);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            box-shadow: 0 0 12px rgba(0,247,255,0.3);
            transition: 0.3s;
        }

        .btn-neon:hover {
            color: #fff;
            opacity: 0.95;
            transform: translateY(-2px);
        }

        .btn-info {
            background: linear-gradient(90deg, #0dcaf0, #0b9bc0);
            border: none;
            color: #fff;
        }

        .btn-danger {
            background: linear-gradient(90deg, #dc3545, #b02a37);
            border: none;
        }

        .table {
            color: #fff;
            margin-bottom: 0;
        }

        .table thead th {
            background: #0d1428;
            color: #00f7ff;
            border-bottom: 1px solid rgba(0,255,255,0.2);
            white-space: nowrap;
        }

        .table tbody td {
            border-color: rgba(148,163,184,0.12);
            vertical-align: middle;
        }

        .table tbody tr:hover {
            background: rgba(0,255,255,0.05);
        }

        .badge-status {
            padding: 8px 14px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }

        .bg-success-soft {
            background: rgba(0, 200, 83, 0.18);
            color: #4ade80;
        }

        .bg-warning-soft {
            background: rgba(255, 152, 0, 0.18);
            color: #fbbf24;
        }

        .bg-danger-soft {
            background: rgba(255, 23, 68, 0.18);
            color: #fb7185;
        }

        .bg-secondary-soft {
            background: rgba(108, 117, 125, 0.18);
            color: #9ca3af;
        }

        .action-btns .btn {
            border-radius: 8px;
            padding: 6px 12px;
            margin: 0 3px;
        }

        .modal-content {
            background: #0f172a;
            color: #fff;
            border-radius: 16px;
            border: 1px solid rgba(0,255,255,0.15);
        }

        .modal-header,
        .modal-footer {
            border-color: rgba(255,255,255,0.08);
        }

        .btn-close {
            filter: invert(1);
        }

        .alert {
            border-radius: 12px;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <div class="col-lg-2 sidebar p-3">
            <div class="text-center my-3">
                <div class="brand-title">🎮GameKadai.shop</div>
                <div class="brand-sub">STORE PANEL</div>
            </div>

               <nav class="nav flex-column mt-4">
                <a class="nav-link" href="dashboard.php"><i class="bi bi-speedometer2"></i>Dashboard</a>
                <a class="nav-link" href="index.php"><i class="bi bi-controller"></i>Daily Entry</a>
                <a class="nav-link" href="display.php"><i class="bi bi-bag-check"></i>Display Database</a>
                <a class="nav-link " href="customer.php"><i class="bi bi-people"></i>Customers Entry</a>
                <a class="nav-link active" href="customerdate.php"><i class="bi bi-database"></i>Customers Data</a>
                <a class="nav-link" href="invoice.php"><i class="bi bi-receipt"></i>Invoice System</a>
                <a class="nav-link" href="#" onclick="logout()"><i class="bi bi-box-arrow-right"></i>Logout</a>
            </nav>
        </div>

        <div class="col-lg-10 p-0">
            <nav class="navbar topbar px-4 py-3">
                <div class="container-fluid">
                    <div>
                        <h4 class="mb-0">MK Games Store Database</h4>
                        <small class="text-secondary">Filter by date and view records</small>
                    </div>
                    <div>
                        <span class="text-info">Welcome, <?php echo htmlspecialchars($_SESSION['access']); ?></span>
                    </div>
                </div>
            </nav>

            <div class="p-4">

                <?php if (!empty($msg)) { ?>
                    <div class="alert alert-<?php echo $msgType; ?> alert-dismissible fade show" role="alert">
                        <?php echo $msg; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php } ?>

                <div class="glass-card p-4 mb-4">
                    <div class="section-title mb-3">📅 Filter by Date</div>

                    <form method="GET" class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label">From Date</label>
                            <input type="date" name="from_date" class="form-control" value="<?php echo htmlspecialchars($from_date); ?>">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">To Date</label>
                            <input type="date" name="to_date" class="form-control" value="<?php echo htmlspecialchars($to_date); ?>">
                        </div>

                        <div class="col-md-4 d-flex gap-2">
                            <button type="submit" name="filter" class="btn btn-neon w-100">🔍 Filter</button>
                            <a href="customerdate.php" class="btn btn-outline-light w-100">🔄 Reset</a>
                        </div>
                    </form>
                </div>

                <div class="glass-card p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                        <div class="section-title">📋 Customer Data</div>
                        <div class="badge bg-info fs-6">Total Rows: <?php echo $result->num_rows; ?></div>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Order ID</th>
                                    <th>Customer Name</th>
                                    <th>Game Name</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($result->num_rows > 0) { ?>
                                    <?php while ($row = $result->fetch_assoc()) { ?>
                                        <tr id="row_<?php echo $row['id']; ?>">
                                            <td><?php echo $row['id']; ?></td>
                                            <td><?php echo htmlspecialchars($row['order_id']); ?></td>
                                            <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                                            <td><?php echo htmlspecialchars($row['game_name']); ?></td>
                                            <td>₹<?php echo number_format($row['amount'], 2); ?></td>
                                            <td>
                                                <?php
                                                if ($row['status'] == 'Completed') {
                                                    echo '<span class="badge-status bg-success-soft"><i class="bi bi-check-circle"></i> Completed</span>';
                                                } elseif ($row['status'] == 'Pending') {
                                                    echo '<span class="badge-status bg-warning-soft"><i class="bi bi-clock"></i> Pending</span>';
                                                } elseif ($row['status'] == 'Processing') {
                                                    echo '<span class="badge-status bg-secondary-soft"><i class="bi bi-arrow-repeat"></i> Processing</span>';
                                                } else {
                                                    echo '<span class="badge-status bg-danger-soft"><i class="bi bi-x-circle"></i> ' . htmlspecialchars($row['status']) . '</span>';
                                                }
                                                ?>
                                            </td>
                                            <td><?php echo date('d-m-Y', strtotime($row['date'])); ?></td>
                                            <td>
                                                <div class="d-flex gap-2 action-btns">
                                                    <button
                                                        type="button"
                                                        class="btn btn-info btn-sm editBtn"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editModal"
                                                        data-id="<?php echo $row['id']; ?>"
                                                        data-order_id="<?php echo htmlspecialchars($row['order_id']); ?>"
                                                        data-customer_name="<?php echo htmlspecialchars($row['customer_name']); ?>"
                                                        data-game_name="<?php echo htmlspecialchars($row['game_name']); ?>"
                                                        data-amount="<?php echo $row['amount']; ?>"
                                                        data-status="<?php echo htmlspecialchars($row['status']); ?>"
                                                        data-date="<?php echo $row['date']; ?>"
                                                    >
                                                        <i class="bi bi-pencil-square"></i> Edit
                                                    </button>

                                                    <button
                                                        type="button"
                                                        class="btn btn-danger btn-sm deleteBtn"
                                                        data-id="<?php echo $row['id']; ?>"
                                                    >
                                                        <i class="bi bi-trash"></i> Delete
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                <?php } else { ?>
                                    <tr>
                                        <td colspan="8" class="text-center py-5">
                                            <i class="bi bi-inbox fs-1"></i>
                                            <p class="mt-2">No data found</p>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>

                </div>

            </div>
        </div>

    </div>
</div>

<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" id="updateForm">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-pencil-square"></i> Update Customer Data</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Order ID</label>
                            <input type="text" name="order_id" id="edit_order_id" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Customer Name</label>
                            <input type="text" name="customer_name" id="edit_customer_name" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Game Name</label>
                            <input type="text" name="game_name" id="edit_game_name" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Amount (₹)</label>
                            <input type="number" step="0.01" name="amount" id="edit_amount" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" id="edit_status" class="form-select" required>
                                <option value="Completed">✅ Completed</option>
                                <option value="Pending">⏳ Pending</option>
                                <option value="Processing">🔄 Processing</option>
                                <option value="Cancelled">❌ Cancelled</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date</label>
                            <input type="date" name="date" id="edit_date" class="form-control" required>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="update" class="btn btn-neon">💾 Update Now</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger"><i class="bi bi-exclamation-triangle"></i> Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this record?</p>
                <p class="text-danger">This action cannot be undone!</p>
                <input type="hidden" id="delete_id" value="">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Cancel</button>
                <a href="#" id="confirmDeleteBtn" class="btn btn-danger">Delete Permanently</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.querySelectorAll('.editBtn').forEach(button => {
    button.addEventListener('click', function () {
        document.getElementById('edit_id').value = this.getAttribute('data-id');
        document.getElementById('edit_order_id').value = this.getAttribute('data-order_id');
        document.getElementById('edit_customer_name').value = this.getAttribute('data-customer_name');
        document.getElementById('edit_game_name').value = this.getAttribute('data-game_name');
        document.getElementById('edit_amount').value = this.getAttribute('data-amount');
        document.getElementById('edit_status').value = this.getAttribute('data-status');
        document.getElementById('edit_date').value = this.getAttribute('data-date');
    });
});

const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');

document.querySelectorAll('.deleteBtn').forEach(button => {
    button.addEventListener('click', function () {
        const id = this.getAttribute('data-id');
        document.getElementById('delete_id').value = id;
        confirmDeleteBtn.href = 'customerdate.php?delete_id=' + id;
        deleteModal.show();
    });
});

setTimeout(function() {
    let alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        let bsAlert = new bootstrap.Alert(alert);
        bsAlert.close();
    });
}, 5000);

function logout() {
    if(confirm('Are you sure you want to logout?')) {
        window.location.href = 'logout.php';
    }
}
</script>

</body>
</html>