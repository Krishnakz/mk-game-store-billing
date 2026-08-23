<?php  session_start();
if(!isset($_SESSION['access'])){
  header('location:login.php');
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GameKadai.shop Dashboard</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
    .topbar {
      background: rgba(13, 19, 41, 0.95);
      border-bottom: 1px solid rgba(0,255,255,0.12);
      box-shadow: 0 0 10px rgba(0,255,255,0.05);
    }
    .glass-card {
      background: rgba(16, 24, 48, 0.88);
      border: 1px solid rgba(0,255,255,0.12);
      border-radius: 18px;
      box-shadow: 0 0 18px rgba(0,255,255,0.08);
      color: #fff;
    }
    .stat-card {
      padding: 20px;
      border-radius: 18px;
      background: rgba(16, 24, 48, 0.9);
      border: 1px solid rgba(0,255,255,0.12);
      box-shadow: 0 0 18px rgba(0,255,255,0.08);
      transition: 0.3s;
    }
    .stat-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 0 25px rgba(0,255,255,0.14);
    }
    .stat-icon {
      width: 55px;
      height: 55px;
      border-radius: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 24px;
      color: #fff;
    }
    .icon1 { background: linear-gradient(135deg, #00f7ff, #007bff); }
    .icon2 { background: linear-gradient(135deg, #ff00ea, #c2185b); }
    .icon3 { background: linear-gradient(135deg, #00ff99, #00c853); }
    .icon4 { background: linear-gradient(135deg, #ff9800, #ff5722); }
    .small-text {
      color: #94a3b8;
      font-size: 14px;
    }
    .search-box {
      background: #0a1020;
      border: 1px solid rgba(0,255,255,0.2);
      color: #fff;
      border-radius: 12px;
    }
    .search-box:focus {
      background: #0a1020;
      color: #fff;
      border-color: #00f7ff;
      box-shadow: 0 0 10px rgba(0,247,255,0.25);
    }
    .btn-neon {
      background: linear-gradient(90deg, #00f7ff, #ff00ea);
      color: #fff;
      border: none;
      border-radius: 12px;
      font-weight: 600;
      box-shadow: 0 0 12px rgba(0,247,255,0.3);
    }
    .btn-neon:hover {
      color: #fff;
      opacity: 0.95;
    }
    .table {
      color: #fff;
      margin-bottom: 0;
    }
    .table thead th {
      color: #00f7ff;
      border-bottom: 1px solid rgba(0,255,255,0.2);
      background: #0d1428;
    }
    .table tbody td {
      border-color: rgba(148,163,184,0.15);
    }
    .table tbody tr:hover {
      background: rgba(0,255,255,0.05);
    }
    .badge-status {
      padding: 8px 12px;
      border-radius: 30px;
      font-size: 12px;
      display: inline-block;
    }
    .bg-success-soft { background: rgba(0,200,83,0.18); color: #4ade80; }
    .bg-warning-soft { background: rgba(255,152,0,0.18); color: #fbbf24; }
    .bg-danger-soft { background: rgba(255,23,68,0.18); color: #fb7185; }
    .product-item,
    .activity-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 12px 0;
      border-bottom: 1px solid rgba(148,163,184,0.12);
    }
    .product-item:last-child,
    .activity-item:last-child {
      border-bottom: none;
    }
    .canvas-wrap {
      position: relative;
      height: 320px;
    }
    .canvas-wrap.small {
      height: 280px;
    }
    .section-title {
      font-size: 18px;
      font-weight: 600;
    }
    .live-dot {
      width: 10px;
      height: 10px;
      background: #00ff99;
      border-radius: 50%;
      display: inline-block;
      box-shadow: 0 0 10px #00ff99;
      margin-right: 8px;
    }
    .user-badge {
      width: 38px;
      height: 38px;
      border-radius: 50%;
      background: linear-gradient(135deg, #00f7ff, #ff00ea);
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: bold;
      color: #fff;
    }
    .progress {
      height: 10px;
      background: #0a1020;
    }
    @media (max-width: 991px) {
      .sidebar {
        min-height: auto;
      }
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
                <a class="nav-link active" href="dashboard.php"><i class="bi bi-speedometer2"></i>Dashboard</a>
                <a class="nav-link " href="index.php"><i class="bi bi-controller"></i>Daily Entry</a>
                <a class="nav-link " href="display.php"><i class="bi bi-bag-check"></i>Display Database</a>
                <a class="nav-link " href="customer.php"><i class="bi bi-people"></i>Customers Entry</a>
                <a class="nav-link " href="customerdate.php"><i class="bi bi-database"></i>Customers Data</a>
                <a class="nav-link " href="invoice.php"><i class="bi bi-receipt"></i>Invoice System</a>
                <a class="nav-link " href="#" onclick="logout()"><i class="bi bi-box-arrow-right"></i>Logout</a>
            </nav>
    </div>

    <div class="col-lg-10 p-0">
      <nav class="navbar topbar px-4 py-3">
        <div class="container-fluid">
          <div>
            <h4 class="mb-0">GameKadai Dashboard</h4>
            <small class="small-text"><span class="live-dot"></span>Live store analytics</small>
          </div>

          <div class="d-flex align-items-center gap-3">
            <input type="text" class="form-control search-box" id="searchInput" placeholder="Search products, orders, users..." style="width: 270px;">
            <button class="btn btn-neon px-4" onclick="window.location.href='customer.php'"><i class="bi bi-plus-circle me-2"></i>Add Order</button>
            <div class="user-badge"><?php echo substr($_SESSION['access'], 0, 2); ?></div>
          </div>
        </div>
      </nav>

      <div class="p-4">

        <div class="row g-4 mb-4">
          <div class="col-md-6 col-xl-3">
            <div class="stat-card">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <div class="small-text">Total Products</div>
                  <h2 class="mt-2 mb-1" id="totalProducts">0</h2>
                  <small class="text-success">Live update</small>
                </div>
                <div class="stat-icon icon1"><i class="bi bi-controller"></i></div>
              </div>
            </div>
          </div>

          <div class="col-md-6 col-xl-3">
            <div class="stat-card">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <div class="small-text">Total Orders</div>
                  <h2 class="mt-2 mb-1" id="totalOrders">0</h2>
                  <small class="text-info">Live update</small>
                </div>
                <div class="stat-icon icon2"><i class="bi bi-cart-check"></i></div>
              </div>
            </div>
          </div>

          <div class="col-md-6 col-xl-3">
            <div class="stat-card">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <div class="small-text">Customers</div>
                  <h2 class="mt-2 mb-1" id="totalCustomers">0</h2>
                  <small class="text-warning">Live update</small>
                </div>
                <div class="stat-icon icon3"><i class="bi bi-people-fill"></i></div>
              </div>
            </div>
          </div>

          <div class="col-md-6 col-xl-3">
            <div class="stat-card">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <div class="small-text">Revenue</div>
                  <h2 class="mt-2 mb-1" id="totalRevenue">₹0</h2>
                  <small class="text-danger">Live update</small>
                </div>
                <div class="stat-icon icon4"><i class="bi bi-currency-rupee"></i></div>
              </div>
            </div>
          </div>
        </div>

        <div class="row g-4 mb-4">
          <div class="col-lg-8">
            <div class="glass-card p-4">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="section-title">Monthly Sales Overview</div>
                <select class="form-select search-box w-auto" id="yearSelect">
                  <option value="2025">2025</option>
                  <option value="2026" selected>2026</option>
                </select>
              </div>
              <div class="canvas-wrap">
                <canvas id="salesChart"></canvas>
              </div>
            </div>
          </div>

          <div class="col-lg-4">
            <div class="glass-card p-4 h-100">
              <div class="section-title mb-3">Game Category Sales</div>
              <div class="canvas-wrap small">
                <canvas id="categoryChart"></canvas>
              </div>
            </div>
          </div>
        </div>

        <div class="row g-4 mb-4">
          <div class="col-lg-8">
            <div class="glass-card p-4">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="section-title">Recent Orders</div>
                <button class="btn btn-sm btn-neon" onclick="window.location.href='customerdate.php'">View All</button>
              </div>

              <div class="table-responsive">
                <table class="table align-middle">
                  <thead>
                    <tr>
                      <th>Order ID</th>
                      <th>Customer</th>
                      <th>Game</th>
                      <th>Amount</th>
                      <th>Status</th>
                      <th>Date</th>
                    </tr>
                  </thead>
                  <tbody id="recentOrdersBody"></tbody>
                </table>
              </div>
            </div>
          </div>

          <div class="col-lg-4">
            <div class="glass-card p-4 h-100">
              <div class="section-title mb-3">Top Selling Games</div>
              <div id="topGamesList"></div>
            </div>
          </div>
        </div>

        <div class="row g-4">
          <div class="col-lg-4">
            <div class="glass-card p-4 h-100">
              <div class="section-title mb-3">Recent Activity</div>
              <div id="activityList"></div>
            </div>
          </div>

          <div class="col-lg-4">
            <div class="glass-card p-4 h-100">
              <div class="section-title mb-3">Store Performance</div>

              <div class="mb-3">
                <div class="d-flex justify-content-between mb-1">
                  <span>Completed Orders</span>
                  <span id="completedPercentText">0%</span>
                </div>
                <div class="progress">
                  <div class="progress-bar" id="completedBar" style="width:0%; background:linear-gradient(90deg,#00f7ff,#007bff);"></div>
                </div>
              </div>

              <div class="mb-3">
                <div class="d-flex justify-content-between mb-1">
                  <span>Pending Orders</span>
                  <span id="pendingPercentText">0%</span>
                </div>
                <div class="progress">
                  <div class="progress-bar" id="pendingBar" style="width:0%; background:linear-gradient(90deg,#ff9800,#ff5722);"></div>
                </div>
              </div>

              <div class="mb-3">
                <div class="d-flex justify-content-between mb-1">
                  <span>Customer Satisfaction</span>
                  <span id="customerSatisfactionText">0%</span>
                </div>
                <div class="progress">
                  <div class="progress-bar" id="customerBar" style="width:0%; background:linear-gradient(90deg,#00ff99,#00c853);"></div>
                </div>
              </div>

              <div class="mb-0">
                <div class="d-flex justify-content-between mb-1">
                  <span>Cancelled Orders</span>
                  <span id="cancelledPercentText">0%</span>
                </div>
                <div class="progress">
                  <div class="progress-bar" id="cancelledBar" style="width:0%; background:linear-gradient(90deg,#ff00ea,#c2185b);"></div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-4">
            <div class="glass-card p-4 h-100">
              <div class="section-title mb-3">Quick Actions</div>
              <div class="d-grid gap-3">
                <button class="btn btn-neon py-2" onclick="window.location.href='customer.php'"><i class="bi bi-plus-circle me-2"></i>Add New Game Order</button>
                <button class="btn btn-outline-info py-2" onclick="window.location.href='customer.php'"><i class="bi bi-cart-plus me-2"></i>Create Order</button>
                <button class="btn btn-outline-warning py-2" onclick="window.location.href='invoice.php'"><i class="bi bi-receipt me-2"></i>Generate Invoice</button>
                <button class="btn btn-outline-success py-2" onclick="window.location.href='customerdate.php'"><i class="bi bi-credit-card me-2"></i>View Payments</button>
                <button class="btn btn-outline-light py-2" onclick="window.location.href='customerdate.php'"><i class="bi bi-people me-2"></i>Manage Users</button>
                <button class="btn btn-outline-danger py-2"><i class="bi bi-gear me-2"></i>Store Settings</button>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>

<script>
let salesChart;
let categoryChart;

function getStatusBadge(status) {
    if (status === "Completed") {
        return `<span class="badge-status bg-success-soft"><i class="bi bi-check-circle"></i> Completed</span>`;
    } else if (status === "Pending") {
        return `<span class="badge-status bg-warning-soft"><i class="bi bi-clock"></i> Pending</span>`;
    } else if (status === "Processing") {
        return `<span class="badge-status bg-info-soft"><i class="bi bi-arrow-repeat"></i> Processing</span>`;
    } else {
        return `<span class="badge-status bg-danger-soft"><i class="bi bi-x-circle"></i> ${status}</span>`;
    }
}

function formatCurrency(amount) {
    return "₹" + new Intl.NumberFormat("en-IN").format(amount);
}

function loadDashboard() {
    fetch("dashboard_data.php")
        .then(response => response.json())
        .then(data => {
            document.getElementById("totalProducts").innerText = data.totalProducts;
            document.getElementById("totalOrders").innerText = data.totalOrders;
            document.getElementById("totalCustomers").innerText = data.totalCustomers;
            document.getElementById("totalRevenue").innerHTML = formatCurrency(data.totalRevenue);

            let recentOrdersHtml = "";
            if(data.recentOrders && data.recentOrders.length > 0) {
                data.recentOrders.forEach(order => {
                    recentOrdersHtml += `
                        <tr>
                            <td>${order.order_id}</td>
                            <td>${order.customer_name}</td>
                            <td>${order.game_name}</td>
                            <td>${formatCurrency(order.amount)}</td>
                            <td>${getStatusBadge(order.status)}</td>
                            <td>${order.date}</td>
                        </tr>
                    `;
                });
            } else {
                recentOrdersHtml = '<tr><td colspan="6" class="text-center">No orders found</td></tr>';
            }
            document.getElementById("recentOrdersBody").innerHTML = recentOrdersHtml;

            let topGamesHtml = "";
            if(data.topGames && data.topGames.length > 0) {
                data.topGames.forEach(game => {
                    topGamesHtml += `
                        <div class="product-item">
                            <div>
                                <div>${game.game_name}</div>
                                <small class="small-text">${game.total_count} orders</small>
                            </div>
                            <strong>${game.total_count}</strong>
                        </div>
                    `;
                });
            } else {
                topGamesHtml = '<div class="text-center py-3">No data available</div>';
            }
            document.getElementById("topGamesList").innerHTML = topGamesHtml;

            let activityHtml = "";
            if(data.activities && data.activities.length > 0) {
                data.activities.forEach(item => {
                    activityHtml += `
                        <div class="activity-item">
                            <div>
                                <div>${item.status} order</div>
                                <small class="small-text">${item.order_id} - ${item.customer_name} - ${item.game_name}</small>
                            </div>
                            <small class="small-text">${item.date}</small>
                        </div>
                    `;
                });
            } else {
                activityHtml = '<div class="text-center py-3">No recent activity</div>';
            }
            document.getElementById("activityList").innerHTML = activityHtml;

            document.getElementById("completedPercentText").innerText = data.completedPercent + "%";
            document.getElementById("pendingPercentText").innerText = data.pendingPercent + "%";
            document.getElementById("cancelledPercentText").innerText = data.cancelledPercent + "%";
            document.getElementById("customerSatisfactionText").innerText = data.customerSatisfaction + "%";

            document.getElementById("completedBar").style.width = data.completedPercent + "%";
            document.getElementById("pendingBar").style.width = data.pendingPercent + "%";
            document.getElementById("cancelledBar").style.width = data.cancelledPercent + "%";
            document.getElementById("customerBar").style.width = data.customerSatisfaction + "%";

            if (salesChart) {
                salesChart.destroy();
            }

            const salesCtx = document.getElementById("salesChart").getContext("2d");
            salesChart = new Chart(salesCtx, {
                type: "bar",
                data: {
                    labels: data.monthLabels,
                    datasets: [{
                        label: "Sales (₹)",
                        data: data.monthSales,
                        backgroundColor: [
                            'rgba(0,247,255,0.75)',
                            'rgba(0,247,255,0.75)',
                            'rgba(0,247,255,0.75)',
                            'rgba(255,0,234,0.75)',
                            'rgba(255,0,234,0.75)',
                            'rgba(0,255,153,0.75)',
                            'rgba(0,255,153,0.75)',
                            'rgba(255,152,0,0.75)',
                            'rgba(255,152,0,0.75)',
                            'rgba(0,247,255,0.75)',
                            'rgba(0,247,255,0.75)',
                            'rgba(0,247,255,0.75)'
                        ],
                        borderRadius: 8,
                        maxBarThickness: 45
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    responsive: true,
                    plugins: {
                        legend: {
                            labels: {
                                color: '#ffffff'
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return '₹' + context.raw.toLocaleString('en-IN');
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            ticks: { color: '#cbd5e1' },
                            grid: { color: 'rgba(255,255,255,0.05)' }
                        },
                        y: {
                            ticks: { color: '#cbd5e1' },
                            grid: { color: 'rgba(255,255,255,0.05)' },
                            title: {
                                display: true,
                                text: 'Amount (₹)',
                                color: '#cbd5e1'
                            }
                        }
                    }
                }
            });

            if (categoryChart) {
                categoryChart.destroy();
            }

            const categoryCtx = document.getElementById("categoryChart").getContext("2d");
            categoryChart = new Chart(categoryCtx, {
                type: "doughnut",
                data: {
                    labels: data.categoryLabels,
                    datasets: [{
                        data: data.categorySales,
                        backgroundColor: [
                            'rgba(0,247,255,0.85)',
                            'rgba(255,0,234,0.85)',
                            'rgba(0,255,153,0.85)',
                            'rgba(255,152,0,0.85)',
                            'rgba(59,130,246,0.85)',
                            'rgba(168,85,247,0.85)',
                            'rgba(236,72,153,0.85)'
                        ],
                        borderWidth: 0
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: '#ffffff',
                                padding: 18,
                                font: {
                                    size: 11
                                }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.label + ': ₹' + context.raw.toLocaleString('en-IN');
                                }
                            }
                        }
                    }
                }
            });
        })
        .catch(error => {
            console.log("Error loading dashboard:", error);
        });
}

// Search functionality
document.getElementById('searchInput').addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll('#recentOrdersBody tr');
    rows.forEach(row => {
        let text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});

loadDashboard();
setInterval(loadDashboard, 10000);

function logout() {
    if(confirm('Are you sure you want to logout?')) {
        window.location.href = 'logout.php';
    }
}
</script>

</body>
</html>