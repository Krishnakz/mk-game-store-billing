<?php
session_start();
if (!isset($_SESSION['access'])) {
    header('Content-Type: application/json');
    http_response_code(401);
    echo json_encode(['error' => 'Authentication required']);
    exit;
}
include 'db.php';

header('Content-Type: application/json');

$data = [];

try {
    $productQuery = $conn->query("SELECT COUNT(DISTINCT game_name) AS total_products FROM orders");
    $productRow = $productQuery->fetch_assoc();
    $data['totalProducts'] = $productRow['total_products'] ?? 0;

    $orderQuery = $conn->query("SELECT COUNT(*) AS total_orders FROM orders");
    $orderRow = $orderQuery->fetch_assoc();
    $data['totalOrders'] = $orderRow['total_orders'] ?? 0;

    $customerQuery = $conn->query("SELECT COUNT(DISTINCT customer_name) AS total_customers FROM orders");
    $customerRow = $customerQuery->fetch_assoc();
    $data['totalCustomers'] = $customerRow['total_customers'] ?? 0;

    $revenueQuery = $conn->query("SELECT IFNULL(SUM(amount),0) AS total_revenue FROM orders WHERE status='Completed'");
    $revenueRow = $revenueQuery->fetch_assoc();
    $data['totalRevenue'] = $revenueRow['total_revenue'] ?? 0;

    $recentOrders = [];
    $recentQuery = $conn->query("
        SELECT order_id, customer_name, game_name, amount, status, date
        FROM orders
        ORDER BY id DESC
        LIMIT 10
    ");
    while ($row = $recentQuery->fetch_assoc()) {
        $recentOrders[] = $row;
    }
    $data['recentOrders'] = $recentOrders;

    $activities = [];
    $activityQuery = $conn->query("
        SELECT order_id, customer_name, game_name, status, date
        FROM orders
        ORDER BY id DESC
        LIMIT 8
    ");
    while ($row = $activityQuery->fetch_assoc()) {
        $activities[] = $row;
    }
    $data['activities'] = $activities;

    $topGames = [];
    $topGameQuery = $conn->query("
        SELECT game_name, COUNT(*) AS total_count
        FROM orders
        GROUP BY game_name
        ORDER BY total_count DESC
        LIMIT 5
    ");
    while ($row = $topGameQuery->fetch_assoc()) {
        $topGames[] = $row;
    }
    $data['topGames'] = $topGames;

    $monthLabels = [];
    $monthSales = [];
    $monthlyQuery = $conn->query("
        SELECT DATE_FORMAT(date, '%b') AS month_name, 
               MONTH(date) as month_num,
               SUM(amount) AS total_sales
        FROM orders
        WHERE status='Completed'
        GROUP BY MONTH(date), DATE_FORMAT(date, '%b')
        ORDER BY month_num
    ");
    
    $salesByMonth = [];
    while ($row = $monthlyQuery->fetch_assoc()) {
        $salesByMonth[$row['month_name']] = (float)$row['total_sales'];
        $monthLabels[] = $row['month_name'];
        $monthSales[] = (float)$row['total_sales'];
    }

    if(empty($monthLabels)) {
        $monthLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $monthSales = [0,0,0,0,0,0,0,0,0,0,0,0];
    }

    $data['monthLabels'] = $monthLabels;
    $data['monthSales'] = $monthSales;

    $categorySales = [];
    $categoryLabels = [];

    $categories = [
        'Cricket' => ['Cricket'],
        'WWE' => ['WWE'],
        'FC/Football' => ['FC', 'FIFA'],
        'GTA/Rockstar' => ['GTA', 'Red Dead', 'Rockstar'],
        'Resident Evil' => ['Resident Evil'],
        'Assassins Creed' => ['AC ', 'Assassin'],
        'Others' => []
    ];

    foreach($categories as $catName => $keywords) {
        if(empty($keywords)) {
            $catQuery = $conn->query("SELECT IFNULL(SUM(amount),0) as total FROM orders WHERE status='Completed'");
            $catRow = $catQuery->fetch_assoc();
            $categorySales[] = (float)$catRow['total'];
            $categoryLabels[] = $catName;
            continue;
        }
        
        $conditions = [];
        foreach($keywords as $kw) {
            $conditions[] = "game_name LIKE '%" . $conn->real_escape_string($kw) . "%'";
        }
        $whereClause = implode(' OR ', $conditions);
        
        $catQuery = $conn->query("SELECT IFNULL(SUM(amount),0) as total FROM orders WHERE status='Completed' AND ($whereClause)");
        $catRow = $catQuery->fetch_assoc();
        $categorySales[] = (float)$catRow['total'];
        $categoryLabels[] = $catName;
    }

    $filteredLabels = [];
    $filteredSales = [];
    for($i = 0; $i < count($categoryLabels); $i++) {
        if($categorySales[$i] > 0) {
            $filteredLabels[] = $categoryLabels[$i];
            $filteredSales[] = $categorySales[$i];
        }
    }

    if(empty($filteredSales)) {
        $filteredLabels = ['No Data'];
        $filteredSales = [1];
    }

    $data['categoryLabels'] = $filteredLabels;
    $data['categorySales'] = $filteredSales;

    $totalStatusQuery = $conn->query("SELECT COUNT(*) AS total FROM orders");
    $totalStatusRow = $totalStatusQuery->fetch_assoc();
    $totalOrdersCount = $totalStatusRow['total'] ?: 1;

    $completedCount = 0;
    $pendingCount = 0;
    $cancelledCount = 0;
    $processingCount = 0;

    $result = $conn->query("SELECT status, COUNT(*) AS total FROM orders GROUP BY status");

    while ($row = $result->fetch_assoc()) {
        if ($row['status'] == 'Completed') {
            $completedCount = $row['total'];
        } elseif ($row['status'] == 'Pending') {
            $pendingCount = $row['total'];
        } elseif ($row['status'] == 'Cancelled') {
            $cancelledCount = $row['total'];
        } elseif ($row['status'] == 'Processing') {
            $processingCount = $row['total'];
        }
    }

    $data['completedPercent'] = round(($completedCount / $totalOrdersCount) * 100);
    $data['pendingPercent'] = round((($pendingCount + $processingCount) / $totalOrdersCount) * 100);
    $data['cancelledPercent'] = round(($cancelledCount / $totalOrdersCount) * 100);
    
    $satisfactionPercent = $totalOrdersCount > 0 ? round(($completedCount / $totalOrdersCount) * 100) : 85;
    $data['customerSatisfaction'] = min(99, $satisfactionPercent + 10);

    echo json_encode($data);
    
} catch(Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}

$conn->close();
?>