<?php
session_start();
if (!isset($_SESSION['access'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Billing Display</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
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
        
        .table {
            background: rgba(255, 255, 255, 0.9);
            color: #000000;
            border-radius: 15px;
            overflow: hidden;
        }
        
        .table thead th {
            background: #00f7ff;
            color: #000000;
            font-weight: bold;
        }
        
        .modal-content {
            background: #0f172a;
            color: #fff;
        }
        
        .btn-close {
            filter: invert(1);
        }
    </style>

    <script>
        function msg(id) {
            var ans = confirm("Are You Sure You Want to Delete This Row?");
            if (ans) {
                window.location.assign("delete.php?id=" + id);
            }
        }
        
        function logout() {
            if(confirm('Are you sure you want to logout?')) {
                window.location.href = 'logout.php';
            }
        }
    </script>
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
                <a class="nav-link active" href="display.php"><i class="bi bi-bag-check"></i>Display Database</a>
                <a class="nav-link" href="customer.php"><i class="bi bi-people"></i>Customers Entry</a>
                <a class="nav-link" href="customerdate.php"><i class="bi bi-database"></i>Customers Data</a>
                <a class="nav-link" href="invoice.php"><i class="bi bi-receipt"></i>Invoice System</a>
                <a class="nav-link" href="#" onclick="logout()"><i class="bi bi-box-arrow-right"></i>Logout</a>
            </nav>
</div>

    <div class="col-lg-10 p-0">
        <div class="container mt-4">
            <h2 class="mb-4">Billing Records</h2>
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Date</th>
                            <th>Inward</th>
                            <th>Outward</th>
                            <th>Category</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>

<?php

include 'db.php';

$query = "SELECT * FROM billingsystem ORDER BY id DESC";

if ($result = $conn->query($query)) {
    while ($row = $result->fetch_assoc()) {
?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['date']; ?></td>
                            <td>₹<?php echo number_format($row['inward'], 2); ?></td>
                            <td>₹<?php echo number_format($row['outward'], 2); ?></td>
                            <td><?php echo $row['category']; ?></td>
                            <td>
                                <button 
                                    type="button"
                                    class="btn btn-warning btn-sm btnx"
                                    data-bs-toggle="modal"
                                    data-bs-target="#exampleModal"
                                    data-id="<?php echo $row['id']; ?>"
                                    data-date="<?php echo $row['date']; ?>"
                                    data-inward="<?php echo $row['inward']; ?>"
                                    data-outward="<?php echo $row['outward']; ?>"
                                    data-category="<?php echo $row['category']; ?>"
                                >
                                    <i class="bi bi-pencil"></i> Edit
                                </button>

                                <button class="btn btn-danger btn-sm" type="button" onclick="msg(<?php echo $row['id']; ?>)">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </td>
                        </tr>
<?php
    }
    $result->free();
}
$conn->close();
?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
  </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Edit Billing Record</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form method="post" action="">
                <div class="modal-body">
                    
                    <div class="mb-3">
                        <label class="form-label">ID</label>
                        <input type="text" class="form-control" id="id" name="id" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" class="form-control" id="date" name="date" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Inward Amount</label>
                        <input type="number" step="0.01" class="form-control" id="inward" name="inward" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Outward Amount</label>
                        <input type="number" step="0.01" class="form-control" id="outward" name="outward" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select class="form-select" id="category" name="category" required>
                            <option value="Ads Spent">Ads Spent</option>
                            <option value="Dealer Investment">Dealer Investment</option>
                            <option value="Saving">Saving</option>
                            <option value="Other Expenses">Other Expenses</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" name="usubmit">Update</button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const editButtons = document.querySelectorAll(".btnx");

    editButtons.forEach(function(button) {
        button.addEventListener("click", function() {
            document.getElementById("id").value = this.getAttribute("data-id");
            document.getElementById("date").value = this.getAttribute("data-date");
            document.getElementById("inward").value = this.getAttribute("data-inward");
            document.getElementById("outward").value = this.getAttribute("data-outward");
            document.getElementById("category").value = this.getAttribute("data-category");
        });
    });
});
</script>

<?php
if (isset($_POST["usubmit"])) {
    include 'db.php';
    
    $id       = $_POST['id'];
    $date     = $_POST['date'];
    $inward   = $_POST['inward'];
    $outward  = $_POST['outward'];
    $category = $_POST['category'];

    $stmt = $conn->prepare("UPDATE billingsystem SET date=?, inward=?, outward=?, category=? WHERE id=?");
    $stmt->bind_param("sddss", $date, $inward, $outward, $category, $id);

    if ($stmt->execute()) {
        echo "<script>alert('Updated Successfully'); window.location.href='display.php';</script>";
    } else {
        echo "<script>alert('Update Failed');</script>";
    }

    $stmt->close();
    $conn->close();
}
?>

</body>
</html>