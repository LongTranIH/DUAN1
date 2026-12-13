
<?php
    ob_start();
    session_start();

    header('Content-Type: application/json; charset=utf-8');

    // Kiểm tra đăng nhập admin
    if (!isset($_SESSION['user_admin'])) {
        http_response_code(403);
        echo json_encode(['error' => 'Không có quyền truy cập']);
        exit();
    }

    require_once "../models_admin/pdo_library.php";
    require_once "../models_admin/BaseModel.php";
    require_once "../models_admin/OrderModel.php";

    // Lấy số ngày cần thống kê
    $limit_day = isset($_GET['limit_day']) ? (int)$_GET['limit_day'] : 10;

    if ($limit_day <= 0) {
        $limit_day = 10;
    }

    // Lấy dữ liệu mới nhất
    $OrderModel = new OrderModel();
    $statistics_orders = $OrderModel->get_order_sold_by_day($limit_day);

    $labels = [];
    $data = [];

    foreach ($statistics_orders as $value) {
        $labels[] = $value['order_date'];
        $data[] = (int)$value['total_sold_quantity'];
    }

    echo json_encode([
        'labels' => $labels,
        'data' => $data
    ]);

    ob_end_flush();
?>
