
<?php
    if(isset($_GET['id']) && $_GET['id'] > 0) {
        $order_id = (int)$_GET['id'];
    } else {
        $order_id = 0;
    }

    $order_details = $OrderModel->getFullOrderInformation($order_id);

    foreach ($order_details as $value) {
        extract($value);
    }

    $status = isset($status) ? (int)$status : 1;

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

    $date_formated = $BaseModel->date_format($order_date, '');

    // Hàm lấy tên trạng thái
    function getStatusName($statusValue) {
        switch ((int)$statusValue) {
            case 0:
                return 'Đã hủy';
            case 1:
                return 'Chờ xác nhận';
            case 2:
                return 'Đã xác nhận';
            case 3:
                return 'Đang giao';
            case 4:
                return 'Giao thành công';
            default:
                return 'Không xác định';
        }
    }

    // Cập nhật trạng thái
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update_status_order"])) {

        $new_status = isset($_POST["status"]) ? (int)$_POST["status"] : $status;
        $post_order_id = isset($_POST["order_id"]) ? (int)$_POST["order_id"] : $order_id;

        // Chỉ cho phép chuyển tiếp từng trạng thái
        $allowed_statuses = [$status];

        if($status >= 1 && $status < 4) {
            $allowed_statuses[] = $status + 1;
            $allowed_statuses[] = 0;
        }

        // Không cho cập nhật đơn đã hủy hoặc giao thành công
        if(
            ($status == 0 || $status == 4) ||
            !in_array($new_status, $allowed_statuses, true)
        ) {
            $status_error = "Không thể cập nhật trạng thái đơn hàng này.";
        } else {
            $OrderModel->update_status_order($new_status, $post_order_id);

            header("Location: index.php?quanli=cap-nhat-don-hang&id=$post_order_id");
            exit();
        }
    }

    // Danh sách trạng thái được phép chọn
    $status_options = [$status];

    if($status >= 1 && $status < 4) {
        $status_options[] = $status + 1;
        $status_options[] = 0;
    }

    $is_locked = ($status == 0 || $status == 4);
?>

<div class="container pt-4">
    <article class="card">

        <header class="card-header text-dark">
            <h6>
                <a href="index.php?quanli=danh-sach-don-hang" class="link-not-hover">
                    Đơn hàng
                </a>
                / Chi tiết đơn hàng
            </h6>
        </header>

        <div class="card-body mt-2">

            <ul class="row">
                <?php
                foreach ($order_details as $value) {
                    extract($value);
                ?>
                <li class="col-md-4">
                    <figure class="itemside mb-3">
                        <div class="aside">
                            <img src="../upload/<?=$product_image?>" class="img-sm border">
                        </div>

                        <figcaption class="info align-self-center">
                            <p class="title">
                                <?=$product_name?>
                                <br>
                            </p>

                            <span class="text-danger">
                                <?=number_format($price)?>₫
                            </span>

                            <span>x<?=$quantity?></span>
                        </figcaption>
                    </figure>
                </li>
                <?php
                }
                ?>
            </ul>

            <div class="row">

                <div class="col-lg-6">

                    <div class="bg-custom rounded border" style="background-color: #ffff;">
                        <div class="p-4">

                            <h6 class="mb-4">
                                Trạng thái đơn hàng:

                                <?php if($status == 0): ?>
                                    <span class="text-danger">Đã hủy</span>
                                <?php elseif($status == 4): ?>
                                    <span class="text-success">Giao thành công</span>
                                <?php else: ?>
                                    <span class="text-danger"><?=$order_status?></span>
                                <?php endif; ?>
                            </h6>

                            <?php if(!empty($status_error)): ?>
                                <div class="alert alert-warning">
                                    <?=htmlspecialchars($status_error)?>
                                </div>
                            <?php endif; ?>

                            <?php if($status == 0): ?>

                                <div class="alert alert-danger">
                                    Đơn hàng này đã bị hủy. Không thể cập nhật trạng thái.
                                </div>

                            <?php elseif($status == 4): ?>

                                <div class="alert alert-success">
                                    Đơn hàng đã giao thành công. Không thể cập nhật trạng thái.
                                </div>

                            <?php else: ?>

                                <form action="" method="post">

                                    <div class="form-floating mb-3">

                                        <select name="status"
                                            class="form-select"
                                            id="floatingSelect">

                                            <?php
                                            foreach ($status_options as $option_value) {
                                                $selected = ($option_value == $status) ? 'selected' : '';

                                                echo "<option value='$option_value' $selected>";
                                                echo htmlspecialchars(getStatusName($option_value));
                                                echo "</option>";
                                            }
                                            ?>

                                        </select>

                                        <label for="floatingSelect">
                                            Trạng thái
                                        </label>

                                    </div>

                                    <input type="hidden" name="order_id" value="<?=$order_id?>">

                                    <h6 class="mb-4">
                                        <input type="submit"
                                            name="update_status_order"
                                            value="Cập nhật"
                                            class="btn btn-custom">
                                    </h6>

                                </form>

                            <?php endif; ?>

                        </div>
                    </div>

                </div>

                <div class="col-lg-6">

                    <div class="card mb-4 bg-custom" style="background-color: #ffff;">

                        <div class="card-body text-dark">

                            <div class="row mb-3">
                                <div class="col-sm-4">
                                    <p class="mb-0 text-right">Tên khách hàng</p>
                                </div>

                                <div class="col-sm-8">
                                    <p class="mb-0 text-right"><?=$full_name?></p>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-4">
                                    <p class="mb-0 text-right">Số điện thoại</p>
                                </div>

                                <div class="col-sm-8">
                                    <p class="mb-0 text-right"><?=$order_phone?></p>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-4">
                                    <p class="mb-0 text-right">Địa chỉ giao hàng</p>
                                </div>

                                <div class="col-sm-8">
                                    <p class="mb-0 text-right"><?=$order_address?></p>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-4">
                                    <p class="mb-0 text-right">Thời gian</p>
                                </div>

                                <div class="col-sm-8">
                                    <p class="mb-0 text-right"><?=$date_formated?></p>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-4">
                                    <p class="mb-0 text-right">Tổng tiền hàng</p>
                                </div>

                                <div class="col-sm-8">
                                    <p class="mb-0 text-right">
                                        <?=number_format($total)?>₫
                                    </p>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-4">
                                    <p class="mb-0 text-right">Phí vận chuyển</p>
                                </div>

                                <div class="col-sm-8">
                                    <p class="mb-0 text-right">Miễn phí</p>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-4">
                                    <p class="mb-0 text-right">Ghi chú</p>
                                </div>

                                <div class="col-sm-8">
                                    <p class="mb-0 text-right"><?=$note?></p>
                                </div>
                            </div>

                            <hr>

                            <div class="row">
                                <div class="col-sm-4">
                                    <p class="mb-0 text-right">Thành tiền</p>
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
