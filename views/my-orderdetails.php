
<?php
    if(isset($_SESSION['user'])) {
        $user_id = $_SESSION['user']['id'];

        if(isset($_GET['id']) && $_GET['id'] > 0) {
            $order_id = $_GET['id'];
        }

        $list_orders = $OrderModel->getFullOrderInformation($user_id, $order_id);

        foreach ($list_orders as $value) {
            extract($value);
        }

        // Trạng thái đơn hàng
        $order_status = 'Chưa xác nhận';

        if($status == 0) {
            $order_status = 'Đã hủy';
        } elseif($status == 2) {
            $order_status = 'Đã xác nhận';
        } elseif($status == 3) {
            $order_status = 'Đang giao';
        } elseif($status == 4) {
            $order_status = 'Giao thành công';
        }

        // Màu trạng thái
        $status_color = '#0d6efd';

        if($status == 0) {
            $status_color = '#dc3545';
        } elseif($status == 4) {
            $status_color = '#198754';
        }

        // Format thời gian các trạng thái
        $status_times = [
            1 => isset($status_1_at) && $status_1_at ? date('H:i - d/m/Y', strtotime($status_1_at)) : '',
            2 => isset($status_2_at) && $status_2_at ? date('H:i - d/m/Y', strtotime($status_2_at)) : '',
            3 => isset($status_3_at) && $status_3_at ? date('H:i - d/m/Y', strtotime($status_3_at)) : '',
            4 => isset($status_4_at) && $status_4_at ? date('H:i - d/m/Y', strtotime($status_4_at)) : ''
        ];
?>

<!-- Breadcrumb -->
<div class="breadcrumb-option">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb__links">
                    <a href="index.php">
                        <i class="fa fa-home"></i> Trang chủ
                    </a>
                    <a href="index.php?url=thong-tin-tai-khoan">
                        Tài khoản
                    </a>
                    <a href="index.php?url=don-mua">
                        Đơn mua
                    </a>
                    <span>Chi tiết đơn hàng</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container pt-4" style="margin-bottom: 200px;">
    <article class="card">

        <header class="card-header text-black">
            Đơn đặt hàng của tôi
        </header>

        <div class="card-body">

            <article class="card">
                <div class="card-body row">

                    <?php
                        $booking_date = $BaseModel->date_format($order_date, '');
                    ?>

                    <div class="col text-black">
                        <strong>Thời gian đặt hàng:</strong>
                        <br>
                        <?=$booking_date?>
                    </div>

                    <div class="col text-black">
                        <strong>Thời gian giao ước tính:</strong>
                        <br>
                        Liên hệ shop
                    </div>

                    <div class="col text-black">
                        <strong>Trạng thái:</strong>
                        <br>
                        <span style="font-weight: 600; color: <?=$status_color?>;">
                            <?=$order_status?>
                        </span>
                    </div>

                </div>
            </article>

            <!-- Timeline trạng thái đơn hàng -->
            <div class="track">

                <?php if($status == 0): ?>

                    <!-- Đơn hàng đã hủy -->
                    <div class="step active">
                        <span class="icon" style="background: #dc3545;">
                            <i class="fa fa-times text-white"></i>
                        </span>

                        <span class="text" style="color: #dc3545; font-weight: 600;">
                            Đã hủy đơn hàng
                        </span>
                    </div>

                <?php else: ?>

                    <div class="step active">
                        <span class="icon">
                            <i class="fa fa-check text-black"></i>
                        </span>

                        <span class="text">Chờ xác nhận</span>

                        <?php if($status_times[1]): ?>
                            <small class="d-block text-black">
                                <?=$status_times[1]?>
                            </small>
                        <?php endif; ?>
                    </div>

                    <div class="step <?php if($status == 2 || $status == 3 || $status == 4) echo 'active'?>">
                        <span class="icon">
                            <i class="fa fa-user text-black"></i>
                        </span>

                        <span class="text text-black">
                            Đã xác nhận
                        </span>

                        <?php if($status_times[2]): ?>
                            <small class="d-block text-black">
                                <?=$status_times[2]?>
                            </small>
                        <?php endif; ?>
                    </div>

                    <div class="step <?php if($status == 3 || $status == 4) echo 'active'?>">
                        <span class="icon">
                            <i class="fa fa-truck text-black"></i>
                        </span>

                        <span class="text text-black">
                            Trên đường giao
                        </span>

                        <?php if($status_times[3]): ?>
                            <small class="d-block text-black">
                                <?=$status_times[3]?>
                            </small>
                        <?php endif; ?>
                    </div>

                    <div class="step <?php if($status == 4) echo 'active'?>">
                        <span class="icon">
                            <i class="fa fa-check text-black"></i>
                        </span>

                        <span class="text text-black">
                            Giao thành công
                        </span>

                        <?php if($status_times[4]): ?>
                            <small class="d-block text-black">
                                <?=$status_times[4]?>
                            </small>
                        <?php endif; ?>
                    </div>

                <?php endif; ?>

            </div>

            <hr style="margin-top: 5.5rem;">

            <!-- Danh sách sản phẩm -->
            <ul class="row mt-5">

                <?php
                    foreach ($list_orders as $value) {
                        extract($value);
                ?>

                <li class="col-md-4">
                    <figure class="itemside mb-3">

                        <div class="aside">
                            <img src="upload/<?=$product_image?>" class="img-sm border">
                        </div>

                        <figcaption class="info align-self-center">

                            <p class="title">
                                <?=$product_name?>
                            </p>

                            <span class="text-primary">
                                <?=number_format($price)?>₫
                            </span>

                            <span style="font-size: 16px;" class="text-dark">
                                x<?=$quantity?>
                            </span>

                        </figcaption>

                    </figure>
                </li>

                <?php
                    }
                ?>

            </ul>

            <!-- Thông tin đơn hàng -->
            <div class="row">

                <div class="col-lg-6"></div>

                <div class="col-lg-6">

                    <div class="card mb-4">

                        <div class="card-body">

                            <div class="row">
                                <div class="col-sm-4">
                                    <p class="mb-0 text-right">
                                        Họ và tên
                                    </p>
                                </div>

                                <div class="col-sm-8">
                                    <p class="mb-0 text-right">
                                        <?=$full_name?>
                                    </p>
                                </div>
                            </div>

                            <hr>

                            <div class="row">
                                <div class="col-sm-4">
                                    <p class="mb-0 text-right">
                                        Địa chỉ giao hàng
                                    </p>
                                </div>

                                <div class="col-sm-8">
                                    <p class="mb-0 text-right">
                                        <?=$order_address?>
                                    </p>
                                </div>
                            </div>

                            <hr>

                            <div class="row">
                                <div class="col-sm-4">
                                    <p class="mb-0 text-right">
                                        Tổng tiền hàng
                                    </p>
                                </div>

                                <div class="col-sm-8">
                                    <p class="mb-0 text-right">
                                        <?=number_format($total)?>₫
                                    </p>
                                </div>
                            </div>

                            <hr>

                            <div class="row">
                                <div class="col-sm-4">
                                    <p class="mb-0 text-right">
                                        Phí vận chuyển
                                    </p>
                                </div>

                                <div class="col-sm-8">
                                    <p class="mb-0 text-right">
                                        Miễn phí
                                    </p>
                                </div>
                            </div>

                            <hr>

                            <div class="row">
                                <div class="col-sm-4">
                                    <p class="mb-0 text-right">
                                        Ghi chú
                                    </p>
                                </div>

                                <div class="col-sm-8">
                                    <p class="mb-0 text-right">
                                        <?=$note?>
                                    </p>
                                </div>
                            </div>

                            <hr>

                            <div class="row">
                                <div class="col-sm-4">
                                    <p class="mb-0 text-right">
                                        Thành tiền
                                    </p>
                                </div>

                                <div class="col-sm-8">
                                    <p style="font-size: 1.5rem;"
                                       class="mb-0 text-right text-danger fw-500">
                                        <?=number_format($total)?>₫
                                    </p>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </article>
</div>

<?php
    }
?>
