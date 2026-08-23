<?php
session_start();
if(!isset($_SESSION['access'])) {
    header("Location: login.php");
    exit();
}
include 'db.php';

$msg = "";
$msgType = "";
$invoice_no = "INV-" . date("Ymd") . "-" . rand(1000, 9999);
$current_date = date("Y-m-d");

// Generate Invoice
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['generate_invoice'])) {
    $order_id = $_POST['order_id'];
    
    $stmt = $conn->prepare("SELECT * FROM orders WHERE order_id = ?");
    $stmt->bind_param("s", $order_id);
    $stmt->execute();
    $order_result = $stmt->get_result();
    
    if ($order_result->num_rows > 0) {
        $order = $order_result->fetch_assoc();
        
        $check_stmt = $conn->prepare("SELECT * FROM invoices WHERE order_id = ?");
        $check_stmt->bind_param("s", $order_id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows == 0) {
            $insert_stmt = $conn->prepare("INSERT INTO invoices (invoice_no, order_id, customer_name, game_name, amount, status, invoice_date) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $status = "Paid";
            $insert_stmt->bind_param("ssssdss", $invoice_no, $order_id, $order['customer_name'], $order['game_name'], $order['amount'], $status, $current_date);
            
            if ($insert_stmt->execute()) {
                $msg = "Invoice generated successfully! ✅";
                $msgType = "success";
                $invoice_no = "INV-" . date("Ymd") . "-" . rand(1000, 9999);
            } else {
                $msg = "Failed to generate invoice ❌";
                $msgType = "danger";
            }
            $insert_stmt->close();
        } else {
            $msg = "Invoice already exists for this order! 📄";
            $msgType = "warning";
        }
    } else {
        $msg = "Order ID not found! ❌";
        $msgType = "danger";
    }
    $stmt->close();
}

$invoices_query = $conn->query("SELECT * FROM invoices ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameKadai.shop - Invoice System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    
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
            background: rgba(13,19,41,0.95);
            border-bottom: 1px solid rgba(0,247,255,0.3);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .glass-card {
            background: rgba(16,24,48,0.9);
            border: 1px solid rgba(0,247,255,0.2);
            border-radius: 20px;
            box-shadow: 0 0 30px rgba(0,247,255,0.1);
            transition: transform 0.3s;
        }
        .glass-card:hover { transform: translateY(-5px); }
        
        .section-title { font-size: 24px; font-weight: bold; color: #00f7ff; text-shadow: 0 0 5px #00f7ff; }
        
        .btn-gaming {
            background: linear-gradient(135deg, #00f7ff, #ff00ea);
            border: none;
            color: #fff;
            font-weight: bold;
            padding: 12px 30px;
            border-radius: 50px;
            transition: 0.3s;
        }
        .btn-gaming:hover { transform: scale(1.05); box-shadow: 0 0 30px rgba(0,247,255,0.5); }
        
        .search-box {
            background: rgba(10,16,32,0.9);
            border: 1px solid rgba(0,247,255,0.3);
            color: #fff;
            border-radius: 50px;
            padding: 10px 20px;
        }
        .search-box:focus { background: rgba(10,16,32,0.9); color: #fff; border-color: #00f7ff; box-shadow: 0 0 15px rgba(0,247,255,0.3); }
        
        .modal-content {
            background: linear-gradient(135deg, #0f172a, #1a1a2e);
            border: 2px solid #00f7ff;
            border-radius: 20px;
        }
        
        .table-gaming {
            background: rgba(16,24,48,0.6);
            border-radius: 15px;
            overflow: hidden;
        }
        .table-gaming thead th {
            background: linear-gradient(135deg, #00f7ff, #ff00ea);
            color: #fff;
            font-weight: bold;
            padding: 15px;
        }
        .table-gaming tbody tr { border-bottom: 1px solid rgba(0,247,255,0.1); }
        .table-gaming tbody tr:hover { background: rgba(0,247,255,0.1); }
        .table-gaming tbody td { padding: 12px; vertical-align: middle; color: #000000; }
        
        .badge-paid { background: linear-gradient(135deg, #00ff88, #00cc66); padding: 5px 15px; border-radius: 50px; font-weight: bold; }
        
        #invoiceContent {
            font-family: 'Times New Roman', Times, serif !important;
            background: white;
            color: #000000;
            padding: 40px;
            max-width: 800px;
            margin: 0 auto;
            line-height: 1.4;
        }
        
        .floating { animation: float 3s ease-in-out infinite; }
        @keyframes float { 0%,100% { transform: translateY(0px); } 50% { transform: translateY(-10px); } }
        
        @media print {
            .sidebar, .topbar, .btn-gaming, .modal-footer, .no-print, .action-buttons { display: none !important; }
            #invoiceContent { margin: 0; padding: 20px; }
        }
        
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #1a1a2e; }
        ::-webkit-scrollbar-thumb { background: linear-gradient(135deg, #00f7ff, #ff00ea); border-radius: 10px; }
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
                <a class="nav-link" href="customerdate.php"><i class="bi bi-database"></i>Customers Data</a>
                <a class="nav-link active" href="invoice.php"><i class="bi bi-receipt"></i>Invoice System</a>
                <a class="nav-link" href="#" onclick="logout()"><i class="bi bi-box-arrow-right"></i>Logout</a>
            </nav>
        </div>
        
        <div class="col-lg-10 p-0">
            <nav class="navbar topbar px-4 py-3">
                <div class="container-fluid">
                    <div><h4 class="mb-0"><i class="bi bi-receipt"></i> Invoice Management System</h4></div>
                    <div><span class="text-info"><i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($_SESSION['access']); ?></span></div>
                </div>
            </nav>
            
            <div class="p-4">
                <?php if (!empty($msg)) { ?>
                    <div class="alert alert-<?php echo $msgType; ?> alert-dismissible fade show">
                        <?php echo $msg; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php } ?>
                
                <div class="glass-card p-4 mb-4 floating">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h3 class="section-title mb-3"><i class="bi bi-file-earmark-text"></i> Generate New Invoice</h3>
                            <p class="text-secondary">Enter Order ID to generate invoice</p>
                        </div>
                        <div class="col-md-6">
                            <form method="POST" class="d-flex gap-2">
                                <input type="text" name="order_id" class="form-control search-box" placeholder="Enter Order ID (e.g., MK123456)" required>
                                <button type="submit" name="generate_invoice" class="btn-gaming">Generate</button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <div class="glass-card p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h3 class="section-title"><i class="bi bi-archive"></i> Invoice Archive</h3>
                            <p class="text-secondary mt-2">Total Invoices: <?php echo $invoices_query->num_rows; ?></p>
                        </div>
                        <input type="text" id="searchInvoice" class="form-control search-box" placeholder="Search invoice..." style="width: 250px;">
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-gaming" id="invoiceTable">
                            <thead>
                                <tr><th>Invoice #</th><th>Order ID</th><th>Customer Name</th><th>Game Name</th><th>Amount</th><th>Status</th><th>Date</th><th>Actions</th></tr>
                            </thead>
                            <tbody>
                                <?php if ($invoices_query->num_rows > 0) { ?>
                                    <?php while ($inv = $invoices_query->fetch_assoc()) { ?>
                                        <tr>
                                            <td><?php echo $inv['invoice_no']; ?></td>
                                            <td><?php echo $inv['order_id']; ?></td>
                                            <td><?php echo htmlspecialchars($inv['customer_name']); ?></td>
                                            <td><?php echo htmlspecialchars($inv['game_name']); ?></td>
                                            <td>₹<?php echo number_format($inv['amount'], 2); ?></td>
                                            <td><span class="badge-paid"><?php echo $inv['status']; ?></span></td>
                                            <td><?php echo date('d-m-Y', strtotime($inv['invoice_date'])); ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-info viewInvoice" data-invoice='<?php echo json_encode($inv); ?>' data-bs-toggle="modal" data-bs-target="#viewInvoiceModal"><i class="bi bi-eye"></i> View</button>
                                                <button class="btn btn-sm btn-success downloadInvoice" data-invoice='<?php echo json_encode($inv); ?>'><i class="bi bi-download"></i> Download</button>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                <?php } else { ?>
                                    <tr><td colspan="8" class="text-center py-5">No invoices found. Generate your first invoice!</td></tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- View Invoice Modal -->
<div class="modal fade" id="viewInvoiceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Invoice Preview</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="invoicePreview"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn-gaming" onclick="downloadCurrentInvoice()">Download PDF</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
let currentInvoice = null;

document.getElementById('searchInvoice').addEventListener('keyup', function() {
    let searchValue = this.value.toLowerCase();
    let rows = document.querySelectorAll('#invoiceTable tbody tr');
    rows.forEach(row => {
        let text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchValue) ? '' : 'none';
    });
});

document.querySelectorAll('.viewInvoice').forEach(btn => {
    btn.addEventListener('click', function() {
        currentInvoice = JSON.parse(this.getAttribute('data-invoice'));
        displayInvoice(currentInvoice);
    });
});

function displayInvoice(invoice) {
    let total = parseFloat(invoice.amount);
    
    let html = `
        <div id="invoiceContent" style="font-family: 'Times New Roman', Times, serif; background: white; color: black; padding: 40px;">
            <div style="text-align: center; border-bottom: 2px solid #000; padding-bottom: 20px; margin-bottom: 20px;">
                <h1 style="margin: 0; font-size: 28px;">MK GAMES STORE</h1>
                <p style="margin: 0;">Phone: +91 9600664942 | Email: mkgamesstore@gmail.com</p>
                <h2 style="margin: 15px 0 0 0;">TAX INVOICE</h2>
            </div>
            
            <table style="width: 100%; margin-bottom: 20px;">
                <tr>
                    <td style="width: 50%;">
                        <strong>Invoice No:</strong> ${invoice.invoice_no}<br>
                        <strong>Invoice Date:</strong> ${new Date(invoice.invoice_date).toLocaleDateString()}<br>
                        <strong>Order ID:</strong> ${invoice.order_id}
                    </td>
                    <td style="width: 50%;">
                        <strong>Customer Number:</strong> ${invoice.customer_number}<br>

                        <strong>Customer Name:</strong> ${invoice.customer_name}<br>
                        <strong>Payment Status:</strong> ${invoice.status}
                    </td>
                </tr>
            </table>
            
            <table style="width: 100%; border-collapse: collapse; border: 1px solid #000; margin-bottom: 20px;">
                <thead>
                    <tr style="background: #f0f0f0;">
                        <th style="border: 1px solid #000; padding: 10px; text-align: left;">Sl.No</th>
                        <th style="border: 1px solid #000; padding: 10px; text-align: left;">Description</th>
                        <th style="border: 1px solid #000; padding: 10px; text-align: right;">Quantity</th>
                        <th style="border: 1px solid #000; padding: 10px; text-align: right;">Unit Price (₹)</th>
                        <th style="border: 1px solid #000; padding: 10px; text-align: right;">Total (₹)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="border: 1px solid #000; padding: 10px; text-align: left;">1</td>
                        <td style="border: 1px solid #000; padding: 10px; text-align: left;">
                            <strong>${invoice.game_name}</strong><br>
                            <small>Digital Download - Lifetime License</small>
                        </td>
                        <td style="border: 1px solid #000; padding: 10px; text-align: right;">1</td>
                        <td style="border: 1px solid #000; padding: 10px; text-align: right;">${total.toFixed(2)}</td>
                        <td style="border: 1px solid #000; padding: 10px; text-align: right;">${total.toFixed(2)}</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr style="background: #f0f0f0;">
                        <td colspan="4" style="border: 1px solid #000; padding: 10px; text-align: right;"><strong>GRAND TOTAL:</strong></td>
                        <td style="border: 1px solid #000; padding: 10px; text-align: right;"><strong>₹${total.toFixed(2)}</strong></td>
                    </tr>
                </tfoot>
            </table>
            
            <div style="margin-top: 30px;">
                <p><strong>Amount in words:</strong> ${numberToWords(Math.floor(total))} Rupees Only</p>
                <p><strong>Terms & Conditions:</strong></p>
                <ul style="font-size: 12px;">
                    <li>This is a computer generated invoice and requires no signature.</li>
                    <li>Goods once sold will not be taken back or exchanged.</li>
                    <li>All disputes subject to Cyber City jurisdiction.</li>
                </ul>
            </div>
            
            <div style="margin-top: 30px; text-align: center; border-top: 1px solid #000; padding-top: 20px;">
                <p>Thank you for shopping with MK GAMES STORE !</p>
                <p>For support, contact: mkgamesstore@gmail.com</p>
            </div>
        </div>
    `;
    
    document.getElementById('invoicePreview').innerHTML = html;
}

function numberToWords(num) {
    if (num === 0) return 'Zero';
    const ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine'];
    const tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];
    const teens = ['Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
    
    function convert(n) {
        if (n < 10) return ones[n];
        if (n < 20) return teens[n - 10];
        if (n < 100) return tens[Math.floor(n / 10)] + (n % 10 ? ' ' + ones[n % 10] : '');
        if (n < 1000) return ones[Math.floor(n / 100)] + ' Hundred' + (n % 100 ? ' ' + convert(n % 100) : '');
        if (n < 100000) return convert(Math.floor(n / 1000)) + ' Thousand' + (n % 1000 ? ' ' + convert(n % 1000) : '');
        return convert(Math.floor(n / 100000)) + ' Lakh' + (n % 100000 ? ' ' + convert(n % 100000) : '');
    }
    return convert(num);
}

function downloadCurrentInvoice() {
    if(currentInvoice) {
        const element = document.getElementById('invoiceContent');
        html2pdf().set({
            margin: [0.5, 0.5, 0.5, 0.5],
            filename: `Invoice_${currentInvoice.invoice_no}.pdf`,
            image: { type: 'jpeg', quality: 0.98 },
            html2canvas: { scale: 2 },
            jsPDF: { unit: 'in', format: 'a4', orientation: 'portrait' }
        }).from(element).save();
    }
}

document.querySelectorAll('.downloadInvoice').forEach(btn => {
    btn.addEventListener('click', function() {
        let invoice = JSON.parse(this.getAttribute('data-invoice'));
        displayInvoice(invoice);
        setTimeout(() => {
            const element = document.getElementById('invoiceContent');
            html2pdf().set({
                filename: `Invoice_${invoice.invoice_no}.pdf`,
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2 },
                jsPDF: { unit: 'in', format: 'a4', orientation: 'portrait' }
            }).from(element).save();
        }, 500);
    });
});

function logout() {
    if(confirm('Are you sure you want to logout?')) {
        window.location.href = 'logout.php';
    }
}
</script>
</body>
</html>