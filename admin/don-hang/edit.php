<?php
    if (isset($_GET['id']) && $_GET['id'] > 0) {
        $order_id = (int)$_GET['id'];
    } else {
        $order_id = 0;
    }

    $order_details = $OrderModel->getFullOrderInformation($order_id);
    foreach ($order_details as $value) {
        extract($value);
    }

    $status = isset($status) ? (int)$status : 1;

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

    /**
     * Trả về danh sách các trạng thái hợp lệ được phép chọn từ trạng thái hiện tại:
     * - Luôn giữ trạng thái hiện tại (trừ khi cần chuyển tiếp)
     * - Chỉ được tiến thêm 1 giai đoạn ($current + 1) nếu chưa đạt giai đoạn 4 và chưa bị hủy
     * - Cho phép chuyển sang 0 (Đã hủy) khi đơn chưa giao thành công (4) và chưa bị hủy (0)
     */
    function getAllowedNextStatuses($currentStatus) {
        $currentStatus = (int)$currentStatus;
        $allowed = [$currentStatus];

        if ($currentStatus >= 1 && $currentStatus < 4) {
            $allowed[] = $currentStatus + 1;
            $allowed[] = 0; // Cho phép hủy đơn
        }

        return array_values(array_unique($allowed));
    }

    // Xử lý cập nhật trạng thái (kiểm tra cả phía server)
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update_status_order"])) {
        $new_status = isset($_POST["status"]) ? (int)$_POST["status"] : $status;
        $post_order_id = isset($_POST["order_id"]) ? (int)$_POST["order_id"] : $order_id;

        $allowed_statuses = getAllowedNextStatuses($status);
        if (in_array($new_status, $allowed_statuses, true)) {
            $OrderModel->update_status_order($new_status, $post_order_id);
            header("Location: index.php?quanli=cap-nhat-don-hang&id=$post_order_id");
            exit;
        } else {
            $status_error = "Không thể chuyển sang trạng thái đã chọn.";
        }
    }

    $order_status = getStatusName($status);
    $date_formated = $BaseModel->date_format($order_date, '');

    // Format thời gian các trạng thái
    $status_times = [
        1 => isset($status_1_at) && $status_1_at ? date('d/m/Y H:i', strtotime($status_1_at)) : '',
        2 => isset($status_2_at) && $status_2_at ? date('d/m/Y H:i', strtotime($status_2_at)) : '',
        3 => isset($status_3_at) && $status_3_at ? date('d/m/Y H:i', strtotime($status_3_at)) : '',
        4 => isset($status_4_at) && $status_4_at ? date('d/m/Y H:i', strtotime($status_4_at)) : ''
    ];

    $allowed_options = getAllowedNextStatuses($status);
    $is_locked = ($status === 0 || $status === 4);
?>

<div class="container pt-4">
    <article class="card">
        <header class="card-header text-dark">
            <h6>
                <a href="index.php?quanli=danh-sach-don-hang" class="link-not-hover">Đơn hàng</a>
                / Chi tiết đơn hàng
            </h6>
        </header>

        <div class="card-body mt-2 mb-4">
            <!-- Timeline trạng thái -->
            <?php if ($status === 0): ?>
                <div class="alert alert-danger mb-0" role="alert">
                    Đơn hàng này đã bị <strong>hủy</strong>.
                </div>
            <?php else: ?>
                <div class="track" style="margin-bottom: 30px;">
                    <div class="step active">
                        <span class="icon"> <i class="fa fa-check text-dark"></i> </span>
                        <span class="text">Chờ xác nhận</span>
                        <?php if($status_times[1]): ?>
                        <small class="d-block text-muted"><?=$status_times[1]?></small>
                        <?php endif; ?>
                    </div>
                    <div class="step <?php if($status >= 2) echo 'active'?>">
                        <span class="icon"> <i class="fa fa-user text-dark"></i> </span>
                        <span class="text">Đã xác nhận</span>
                        <?php if($status_times[2]): ?>
                        <small class="d-block text-muted"><?=$status_times[2]?></small>
                        <?php endif; ?>
                    </div>
                    <div class="step <?php if($status >= 3) echo 'active'?>">
                        <span class="icon"> <i class="fa fa-truck text-dark"></i> </span>
                        <span class="text">Trên đường giao</span>
                        <?php if($status_times[3]): ?>
                        <small class="d-block text-muted"><?=$status_times[3]?></small>
                        <?php endif; ?>
                    </div>
                    <div class="step <?php if($status >= 4) echo 'active'?>">
                        <span class="icon"> <i class="fa fa-check text-dark"></i> </span>
                        <span class="text">Giao thành công</span>
                        <?php if($status_times[4]): ?>
                        <small class="d-block text-muted"><?=$status_times[4]?></small>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="card-body mt-2">
            <ul class="row">
                <?php
                foreach ($order_details as $value) {
                    extract($value);
                ?>
                <li class="col-md-4">
                    <figure class="itemside mb-3">
                        <div class="aside"><img src="../upload/<?=$product_image?>" class="img-sm border"></div>
                        <figcaption class="info align-self-center">
                            <p class="title"><?=$product_name?> <br> </p>
                            <span class="text-danger"><?=number_format($price)?>₫ </span><span>x<?=$quantity?></span>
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
                                Trạng thái đơn hàng: <span class="text-danger"><?=$order_status?></span>
                            </h6>

                            <?php if (!empty($status_error)): ?>
                                <div class="alert alert-warning py-2" role="alert">
                                    <?= htmlspecialchars($status_error) ?>
                                </div>
                            <?php endif; ?>

                            <form action="" method="post">
                                <div class="form-floating mb-3">
                                    <select name="status" class="form-select" id="floatingSelect"
                                        aria-label="Floating label select example" <?= $is_locked ? 'disabled' : '' ?>>
                                        <?php
                                        foreach ($allowed_options as $option_value) {
                                            $selected = ($option_value === $status) ? 'selected' : '';
                                            echo "<option value='{$option_value}' {$selected}>";
                                            echo htmlspecialchars(getStatusName($option_value));
                                            echo "</option>";
                                        }
                                        ?>
                                    </select>
                                    <label for="floatingSelect">Trạng thái</label>
                                </div>
                                <input type="hidden" name="order_id" value="<?=$order_id?>">
                                <h6 class="mb-4">
                                    <input type="submit" name="update_status_order" value="Cập nhật"
                                        class="btn btn-custom" <?= $is_locked ? 'disabled' : '' ?>>
                                </h6>
                            </form>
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
                                    <p style="font-size: 1.5rem;" class="mb-0 text-right text-danger fw-500">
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