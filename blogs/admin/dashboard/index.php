<?php
// ==========================================================
// 1. KHỞI TẠO BIẾN & TRUY VẤN DỮ LIỆU
// ==========================================================

// --- Thiết lập biến mặc định ---
$totalRevenue = 0; 
$totalOrders = 0;  
$totalExpense = 0; 
$totalProfit = 0; 

// Vì không có cột trạng thái, chúng ta chỉ có thể tính tổng.
// Các số liệu chi tiết theo trạng thái (Đang xử lí, Đã hủy) sẽ là 0.
$pendingOrders = 0; 
$cancelled_orders = 0; 

// --- Dữ liệu Biểu đồ Doanh thu (Mặc định) ---
// BẠN CẦN THAY THẾ PHẦN NÀY BẰNG TRUY VẤN THỰC TẾ TRONG TƯƠNG LAI
$monthlyData = [
    'Tháng 7' => 12000000,
    'Tháng 8' => 15000000,
    'Tháng 9' => 20000000,
    'Tháng 10' => 30000000,
    'Tháng 11' => 18000000,
    'Tháng 12' => 45000000,
]; 


// --- Truy vấn Tổng Đơn hàng và Tổng Doanh thu (Sử dụng cột total) ---
$stats_query = "SELECT 
    COUNT(id) AS total_orders_count,
    SUM(total) AS total_revenue
    FROM orders";

if (isset($conn)) {
    $stats_result = mysqli_query($conn, $stats_query);

    if ($stats_result && $row = mysqli_fetch_assoc($stats_result)) {
        // Tổng số đơn hàng (bất kể trạng thái)
        $totalOrders = $row['total_orders_count'] ?? 0;
        // Tổng doanh thu từ tất cả các đơn hàng
        $totalRevenue = $row['total_revenue'] ?? 0;
        
        // Logic tính Lợi nhuận: Giả định chi phí là 70% doanh thu (Thay đổi tùy nhu cầu)
        $cost_percentage = 0.70; 
        $totalExpense = $totalRevenue * $cost_percentage;
        $totalProfit = $totalRevenue - $totalExpense;
    }

    // --- Lấy các số liệu đếm khác ---
    $user_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(id) as count FROM users"))['count'] ?? 0;
    $post_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(id) as count FROM posts"))['count'] ?? 0;
    $category_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(id) as count FROM categories"))['count'] ?? 0;
} else {
    // Trường hợp không có kết nối CSDL
    $user_count = 0; $post_count = 0; $category_count = 0;
}
?>

<div class="row-fluid">
    <div class="span12">
        <div class="navbar">
            <div class="navbar-inner">
                <ul class="breadcrumb">
                    <li><a href="?page=dashboard">Thống kê</a> <span class="divider">/</span></li>
                    <li class="active">Tổng quan hệ thống</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="row-fluid">
    <div class="span12">
        <div class="row-fluid">
            <div class="span4">
                <div class="block">
                    <div class="block-content collapse in text-center">
                        <div class="chart" data-percent="100" style="background-color: #e6ffed; padding: 10px; border-radius: 5px; border: 1px solid #c3e6cb;">
                            <h3 class="text-success"><?= number_format($totalRevenue, 0, ',', '.') ?> VNĐ</h3>
                            <div class="chart-bottom-heading"><span class="label label-success">Tổng Doanh Thu</span></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="span4">
                <div class="block">
                    <div class="block-content collapse in text-center">
                        <div class="chart" data-percent="100" style="background-color: #fff3cd; padding: 10px; border-radius: 5px; border: 1px solid #ffeeba;">
                            <h3 class="text-warning"><?= number_format($totalExpense, 0, ',', '.') ?> VNĐ</h3>
                            <div class="chart-bottom-heading"><span class="label label-warning">Tổng Chi Phí</span></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="span4">
                <div class="block">
                    <div class="block-content collapse in text-center">
                        <div class="chart" data-percent="100" style="background-color: #d1ecf1; padding: 10px; border-radius: 5px; border: 1px solid #bee5eb;">
                            <h3 class="text-info"><?= number_format($totalProfit, 0, ',', '.') ?> VNĐ</h3>
                            <div class="chart-bottom-heading"><span class="label label-info">Lợi Nhuận Ròng</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row-fluid">
    <div class="span12">
        <div class="block">
            <div class="navbar navbar-inner block-header">
                <div class="muted pull-left">📈 Biểu Đồ Doanh Thu 6 Tháng Gần Nhất</div>
            </div>
            <div class="block-content collapse in">
                <div class="span12">
                    <canvas id="revenueChart" style="height: 350px;"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row-fluid">
    <div class="span6">
        <div class="block">
            <div class="navbar navbar-inner block-header">
                <div class="muted pull-left">📦 Thống Kê Đơn Hàng</div>
                <div class="pull-right"><span class="badge badge-info"><?= $totalOrders ?></span></div>
            </div>
            <div class="block-content collapse in">
                <table class="table table-striped">
                    <tbody>
                        <tr><td>Tổng tất cả đơn hàng</td><td><?= $totalOrders ?></td><td><span class="label label-success">Đã ghi nhận</span></td></tr>
                        <tr><td>Đơn hàng đang chờ xử lý</td><td>0</td><td><span class="label label-warning">Không xác định*</span></td></tr>
                        <tr><td>Đơn hàng đã hủy</td><td>0</td><td><span class="label label-important">Không xác định*</span></td></tr>
                    </tbody>
                </table>
                
            </div>
        </div>
    </div>

    <div class="span6">
        <div class="block">
            <div class="navbar navbar-inner block-header">
                <div class="muted pull-left">👨‍💻 Thống Kê Hệ Thống</div>
            </div>
            <div class="block-content collapse in">
                <table class="table table-striped">
                    <tbody>
                        <tr><td>Tổng số người dùng</td><td><?= $user_count ?></td></tr>
                        <tr><td>Tổng số sản phẩm (Posts)</td><td><?= $post_count ?></td></tr>
                        <tr><td>Tổng số danh mục</td><td><?= $category_count ?></td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    // Dữ liệu biểu đồ (lấy từ PHP)
    const monthlyLabels = <?= json_encode(array_keys($monthlyData)) ?>;
    const monthlyValues = <?= json_encode(array_values($monthlyData)) ?>;

    // Chỉ chạy nếu Chart.js đã được tải
    if (typeof Chart !== 'undefined') {
        const ctx = document.getElementById('revenueChart').getContext('2d');
        const revenueChart = new Chart(ctx, {
            type: 'line', 
            data: {
                labels: monthlyLabels,
                datasets: [{
                    label: 'Doanh Thu (VNĐ)',
                    data: monthlyValues,
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    pointBackgroundColor: 'rgba(54, 162, 235, 1)',
                    pointRadius: 5,
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                // Định dạng số tiền Việt Nam (Ví dụ: 10.000.000 VNĐ)
                                return value.toLocaleString('vi-VN') + ' VNĐ';
                            }
                        }
                    }
                }
            }
        });
    }
</script>