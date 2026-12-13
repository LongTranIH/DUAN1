
<?php
    if (isset($_GET['limit_day'])) {
        $limit_day = (int)$_GET['limit_day'];
    } else {
        $limit_day = 10;
    }

    if (isset($_GET['type_chart'])) {
        $type_chart = htmlspecialchars($_GET['type_chart'], ENT_QUOTES, 'UTF-8');

        if (in_array($type_chart, ['bar', 'line', 'doughnut'])) {
            $_SESSION['type_chart'] = $type_chart;
        }
    }

    if (empty($_SESSION['type_chart'])) {
        $_SESSION['type_chart'] = 'bar';
    }

    $statistics_orders = $OrderModel->get_order_sold_by_day($limit_day);

    $ten_san_pham = [];
    $luot_ban = [];

    foreach ($statistics_orders as $value) {
        $ten_san_pham[] = $value['order_date'];
        $luot_ban[] = $value['total_sold_quantity'];
    }

    $backgroundColorArray = [
        'rgba(255, 99, 132, 0.2)',
        'rgba(255, 159, 64, 0.2)',
        'rgba(255, 205, 86, 0.2)',
        'rgba(75, 192, 192, 0.2)',
        'rgba(54, 162, 235, 0.2)',
        'rgba(153, 102, 255, 0.2)',
        'rgba(201, 203, 207, 0.2)',
        'rgba(128, 0, 0, 0.2)',
        'rgba(0, 128, 0, 0.2)',
        'rgba(0, 0, 128, 0.2)',
        'rgba(255, 0, 0, 0.2)',
        'rgba(0, 255, 0, 0.2)',
        'rgba(0, 0, 255, 0.2)',
        'rgba(255, 255, 0, 0.2)',
        'rgba(255, 0, 255, 0.2)',
        'rgba(0, 255, 255, 0.2)',
        'rgba(128, 128, 0, 0.2)',
        'rgba(128, 0, 128, 0.2)',
        'rgba(0, 128, 128, 0.2)'
    ];

    $boderColorArray = [
        'rgb(255, 99, 132)',
        'rgb(255, 159, 64)',
        'rgb(255, 205, 86)',
        'rgb(75, 192, 192)',
        'rgb(54, 162, 235)',
        'rgb(153, 102, 255)',
        'rgb(201, 203, 207)',
        'rgb(128, 0, 0)',
        'rgb(0, 128, 0)',
        'rgb(0, 0, 128)',
        'rgb(255, 0, 0)',
        'rgb(0, 255, 0)',
        'rgb(0, 0, 255)',
        'rgb(255, 255, 0)',
        'rgb(255, 0, 255)',
        'rgb(0, 255, 255)',
        'rgb(128, 128, 0)',
        'rgb(128, 0, 128)',
        'rgb(0, 128, 128)'
    ];
?>

<div class="mt-5">
    <h5 class="text-center">
        Sản phẩm đã bán trong <?=$limit_day?> ngày gần đây
    </h5>

    <div class="d-flex">
        <div class="dropdown" style="margin-right: 15px;">
            <a class="btn btn-custom dropdown-toggle" href="#" role="button"
                data-bs-toggle="dropdown" aria-expanded="false">
                Biểu đồ
            </a>

            <ul class="dropdown-menu">
                <li>
                    <a href="luot-ban-theo-ngay&type_chart=bar" class="dropdown-item">
                        Bar Chart
                    </a>
                </li>
                <li>
                    <a href="luot-ban-theo-ngay&type_chart=line" class="dropdown-item">
                        Line Chart
                    </a>
                </li>
                <li>
                    <a href="luot-ban-theo-ngay&type_chart=doughnut" class="dropdown-item">
                        Doughnut
                    </a>
                </li>
            </ul>
        </div>

        <div class="dropdown">
            <a class="btn btn-custom dropdown-toggle" href="#" role="button"
                data-bs-toggle="dropdown" aria-expanded="false">
                Thời gian
            </a>

            <ul class="dropdown-menu">
                <li>
                    <a href="luot-ban-theo-ngay&limit_day=100" class="dropdown-item">
                        Xem tất cả
                    </a>
                </li>
                <li>
                    <a href="luot-ban-theo-ngay&limit_day=7" class="dropdown-item">
                        7 ngày
                    </a>
                </li>
                <li>
                    <a href="luot-ban-theo-ngay&limit_day=14" class="dropdown-item">
                        14 ngày
                    </a>
                </li>
                <li>
                    <a href="luot-ban-theo-ngay&limit_day=21" class="dropdown-item">
                        21 ngày
                    </a>
                </li>
                <li>
                    <a href="luot-ban-theo-ngay&limit_day=30" class="dropdown-item">
                        30 ngày
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <canvas class="mt-2"
        style="max-height: 500px; margin-right: 20px;"
        id="chart_order_by_date">
    </canvas>

    <p class="text-muted text-center mt-2" style="font-size: 13px;">
        Biểu đồ tự động cập nhật dữ liệu sau mỗi 5 giây.
    </p>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx_date = document.getElementById('chart_order_by_date');

    const limitDay = <?= (int)$limit_day ?>;

    const backgroundColors = <?= json_encode($backgroundColorArray) ?>;
    const borderColors = <?= json_encode($boderColorArray) ?>;

    // Khởi tạo biểu đồ
    const orderChart = new Chart(ctx_date, {
        type: '<?= $_SESSION['type_chart'] ?>',

        data: {
            labels: <?= json_encode($ten_san_pham) ?>,

            datasets: [{
                label: 'Đã bán',

                data: <?= json_encode($luot_ban) ?>,

                backgroundColor: backgroundColors,

                borderColor: borderColors,

                borderWidth: 1
            }]
        },

        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Hàm lấy dữ liệu mới từ database
    function updateOrderChart() {
        fetch('thong-ke/get-chart-order-date.php?limit_day=' + limitDay)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Không thể lấy dữ liệu biểu đồ');
                }
                return response.json();
            })
            .then(result => {
                orderChart.data.labels = result.labels;
                orderChart.data.datasets[0].data = result.data;

                orderChart.update();
            })
            .catch(error => {
                console.error('Lỗi cập nhật biểu đồ:', error);
            });
    }

    // Cập nhật ngay sau khi tải trang
    updateOrderChart();

    // Tự động cập nhật mỗi 5 giây
    setInterval(updateOrderChart, 5000);
</script>
