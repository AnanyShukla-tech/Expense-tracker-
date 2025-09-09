<?php
require_once 'includes/auth.php';

// Require user to be logged in
Auth::requireLogin();

$user = Auth::getCurrentUser();

// Get database connection
$pdo = Database::getConnection();

// Get current month expenses
$currentMonth = date('Y-m');
$stmt = $pdo->prepare("
    SELECT 
        SUM(amount) as total_amount,
        COUNT(*) as total_count,
        AVG(amount) as avg_amount
    FROM expenses 
    WHERE user_id = ? AND DATE_FORMAT(expense_date, '%Y-%m') = ?
");
$stmt->execute([$user['id'], $currentMonth]);
$monthlyStats = $stmt->fetch();

// Get recent expenses
$stmt = $pdo->prepare("
    SELECT 
        e.id,
        e.title,
        e.amount,
        e.expense_date,
        c.name as category_name,
        c.color as category_color,
        c.icon as category_icon
    FROM expenses e
    JOIN categories c ON e.category_id = c.id
    WHERE e.user_id = ?
    ORDER BY e.expense_date DESC, e.created_at DESC
    LIMIT 10
");
$stmt->execute([$user['id']]);
$recentExpenses = $stmt->fetchAll();

// Get category-wise expenses for current month
$stmt = $pdo->prepare("
    SELECT 
        c.name,
        c.color,
        c.icon,
        SUM(e.amount) as total_amount,
        COUNT(e.id) as expense_count
    FROM categories c
    JOIN expenses e ON c.id = e.category_id
    WHERE e.user_id = ? AND DATE_FORMAT(e.expense_date, '%Y-%m') = ?
    GROUP BY c.id, c.name, c.color, c.icon
    ORDER BY total_amount DESC
    LIMIT 6
");
$stmt->execute([$user['id'], $currentMonth]);
$categoryStats = $stmt->fetchAll();

// Get last 6 months data for chart
$monthlyData = [];
for ($i = 5; $i >= 0; $i--) {
    $month = date('Y-m', strtotime("-$i months"));
    $stmt = $pdo->prepare("
        SELECT COALESCE(SUM(amount), 0) as total
        FROM expenses 
        WHERE user_id = ? AND DATE_FORMAT(expense_date, '%Y-%m') = ?
    ");
    $stmt->execute([$user['id'], $month]);
    $result = $stmt->fetch();
    $monthlyData[] = [
        'month' => date('M Y', strtotime($month . '-01')),
        'amount' => (float)$result['total']
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - ExpenseTracker Pro</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="dashboard">
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand">
                <i class="fas fa-chart-line"></i>
                <span>ExpenseTracker <strong>Pro</strong></span>
            </div>
            <div class="nav-menu">
                <a href="dashboard.php" class="nav-link active">
                    <i class="fas fa-tachometer-alt"></i>
                    Dashboard
                </a>
                <a href="pages/add-expense.php" class="nav-link">
                    <i class="fas fa-plus"></i>
                    Add Expense
                </a>
                <a href="pages/expenses.php" class="nav-link">
                    <i class="fas fa-list"></i>
                    All Expenses
                </a>
                <a href="pages/reports.php" class="nav-link">
                    <i class="fas fa-chart-bar"></i>
                    Reports
                </a>
                <div class="nav-dropdown">
                    <a href="#" class="nav-link dropdown-toggle">
                        <i class="fas fa-user-circle"></i>
                        <?php echo htmlspecialchars($user['first_name']); ?>
                    </a>
                    <div class="dropdown-menu">
                        <a href="pages/profile.php" class="dropdown-item">
                            <i class="fas fa-user"></i>
                            Profile
                        </a>
                        <a href="pages/settings.php" class="dropdown-item">
                            <i class="fas fa-cog"></i>
                            Settings
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="pages/logout.php" class="dropdown-item text-danger">
                            <i class="fas fa-sign-out-alt"></i>
                            Logout
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <!-- Header -->
            <div class="page-header">
                <div class="header-content">
                    <h1>Welcome back, <?php echo htmlspecialchars($user['first_name']); ?>! 👋</h1>
                    <p class="subtitle">Here's what's happening with your finances this month</p>
                </div>
                <div class="header-actions">
                    <a href="pages/add-expense.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i>
                        Add Expense
                    </a>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card primary">
                    <div class="stat-icon">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <div class="stat-content">
                        <h3>$<?php echo number_format($monthlyStats['total_amount'] ?? 0, 2); ?></h3>
                        <p>Total Spent This Month</p>
                    </div>
                    <div class="stat-trend">
                        <i class="fas fa-arrow-up text-danger"></i>
                    </div>
                </div>
                
                <div class="stat-card success">
                    <div class="stat-icon">
                        <i class="fas fa-receipt"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $monthlyStats['total_count'] ?? 0; ?></h3>
                        <p>Transactions This Month</p>
                    </div>
                </div>
                
                <div class="stat-card info">
                    <div class="stat-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="stat-content">
                        <h3>$<?php echo number_format($monthlyStats['avg_amount'] ?? 0, 2); ?></h3>
                        <p>Average per Transaction</p>
                    </div>
                </div>
                
                <div class="stat-card warning">
                    <div class="stat-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo date('j'); ?></h3>
                        <p>Days into <?php echo date('F'); ?></p>
                    </div>
                </div>
            </div>

            <!-- Charts and Recent Activity -->
            <div class="dashboard-grid">
                <!-- Spending Trend Chart -->
                <div class="dashboard-card chart-card">
                    <div class="card-header">
                        <h3>
                            <i class="fas fa-chart-area"></i>
                            Spending Trend
                        </h3>
                        <div class="card-actions">
                            <button class="btn btn-sm btn-outline">
                                <i class="fas fa-download"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <canvas id="spendingTrendChart"></canvas>
                    </div>
                </div>

                <!-- Category Breakdown -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <h3>
                            <i class="fas fa-chart-pie"></i>
                            Top Categories
                        </h3>
                        <a href="pages/reports.php" class="card-link">View All</a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($categoryStats)): ?>
                            <div class="empty-state">
                                <i class="fas fa-chart-pie"></i>
                                <p>No expenses this month</p>
                                <a href="pages/add-expense.php" class="btn btn-sm btn-primary">Add First Expense</a>
                            </div>
                        <?php else: ?>
                            <div class="category-list">
                                <?php foreach ($categoryStats as $category): ?>
                                    <div class="category-item">
                                        <div class="category-info">
                                            <div class="category-icon" style="background-color: <?php echo $category['color']; ?>">
                                                <i class="<?php echo $category['icon']; ?>"></i>
                                            </div>
                                            <div class="category-details">
                                                <h4><?php echo htmlspecialchars($category['name']); ?></h4>
                                                <p><?php echo $category['expense_count']; ?> transactions</p>
                                            </div>
                                        </div>
                                        <div class="category-amount">
                                            <span class="amount">$<?php echo number_format($category['total_amount'], 2); ?></span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Recent Transactions -->
                <div class="dashboard-card transactions-card">
                    <div class="card-header">
                        <h3>
                            <i class="fas fa-clock"></i>
                            Recent Transactions
                        </h3>
                        <a href="pages/expenses.php" class="card-link">View All</a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($recentExpenses)): ?>
                            <div class="empty-state">
                                <i class="fas fa-receipt"></i>
                                <p>No transactions yet</p>
                                <a href="pages/add-expense.php" class="btn btn-sm btn-primary">Add First Expense</a>
                            </div>
                        <?php else: ?>
                            <div class="transaction-list">
                                <?php foreach ($recentExpenses as $expense): ?>
                                    <div class="transaction-item">
                                        <div class="transaction-icon" style="background-color: <?php echo $expense['category_color']; ?>">
                                            <i class="<?php echo $expense['category_icon']; ?>"></i>
                                        </div>
                                        <div class="transaction-info">
                                            <h4><?php echo htmlspecialchars($expense['title']); ?></h4>
                                            <p>
                                                <?php echo htmlspecialchars($expense['category_name']); ?> • 
                                                <?php echo date('M j, Y', strtotime($expense['expense_date'])); ?>
                                            </p>
                                        </div>
                                        <div class="transaction-amount">
                                            <span class="amount negative">-$<?php echo number_format($expense['amount'], 2); ?></span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="dashboard-card actions-card">
                    <div class="card-header">
                        <h3>
                            <i class="fas fa-bolt"></i>
                            Quick Actions
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="quick-actions">
                            <a href="pages/add-expense.php" class="quick-action primary">
                                <i class="fas fa-plus"></i>
                                <span>Add Expense</span>
                            </a>
                            <a href="pages/reports.php" class="quick-action success">
                                <i class="fas fa-chart-bar"></i>
                                <span>View Reports</span>
                            </a>
                            <a href="pages/categories.php" class="quick-action info">
                                <i class="fas fa-tags"></i>
                                <span>Manage Categories</span>
                            </a>
                            <a href="pages/export.php" class="quick-action warning">
                                <i class="fas fa-download"></i>
                                <span>Export Data</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Chart data
        const monthlyData = <?php echo json_encode($monthlyData); ?>;
        
        // Initialize spending trend chart
        const ctx = document.getElementById('spendingTrendChart').getContext('2d');
        const spendingChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: monthlyData.map(item => item.month),
                datasets: [{
                    label: 'Monthly Spending',
                    data: monthlyData.map(item => item.amount),
                    borderColor: '#3498db',
                    backgroundColor: 'rgba(52, 152, 219, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '$' + value.toFixed(2);
                            }
                        }
                    }
                },
                elements: {
                    point: {
                        radius: 6,
                        hoverRadius: 8
                    }
                }
            }
        });
    </script>
    <script src="assets/js/dashboard.js"></script>
</body>
</html>
