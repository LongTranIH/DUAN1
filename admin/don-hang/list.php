
<?php
    if(isset($_GET['xoa_tam'])) {
        $id = (int)$_GET['xoa_tam'];

        $OrderModel->update_status_order(0, $id);

        // Quay lại trang danh sách đơn hàng
        header("Location: index.php?quanli=danh-sach-don-hang");
        exit();
    }

    // Lấy danh sách đơn hàng
    $list_orders = $OrderModel->select_list_orders_admin();
?>

<div class="container-fluid pt-4 px-4">
    <div class="bg-light text-center rounded p-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h6 class="mb-0">Danh sách đơn hàng</h6>
        </div>

        <div class="table-responsive">
            <table class="table text-start align-middle table-bordered table-hover mb-0" id="orders-list">
                <thead>
                    <tr class="text-dark">
                        <th scope="col">#</th>
                        <th scope="col">Tên khách hàng</th>
                        <th scope="col">Ngày đặt</th>
                        <th scope="col">Tổng tiền</th>
                        <th scope="col">Trạng Thái</th>
                        <th scope="col">Chỉnh sửa</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $i = 0;

                    foreach ($list_orders as $value) {
                        extract($value);
                        $i++;

                        $status = (int)$status;
                        $formatted_date = $BaseModel->date_format($order_date, '');

                        // Trạng thái đơn hàng
                        if($status == 0) {
                            $order_status = '<span class="btn btn-small btn-danger">Đã hủy</span>';
                        } elseif($status == 1) {
                            $order_status = '<span class="btn btn-small btn-danger">Chờ xác nhận</span>';
                        } elseif($status == 2) {
                            $order_status = '<span class="btn btn-small btn-warning">Đã xác nhận</span>';
                        } elseif($status == 3) {
                            $order_status = '<span class="btn btn-small btn-success">Đang giao</span>';
                        } elseif($status == 4) {
                            $order_status = '<span class="btn btn-small btn-success">Giao thành công</span>';
                        } else {
                            $order_status = '<span class="btn btn-small btn-secondary">Không xác định</span>';
                        }
                    ?>

                    <tr>
                        <td><?=$i?></td>

                        <td class="td-name">
                            <?=$full_name?>
                        </td>

                        <td class="td-date">
                            <?=$formatted_date?>
                        </td>

                        <td class="text-dark" style="font-weight: 600;">
                            <?=number_format($total)?>₫
                        </td>

                        <td class="td-responsive-2">
                            <?=$order_status?>
                        </td>

                        <td class="td-responsive-2">
                            <a class="btn-sm btn-success"
                                href="index.php?quanli=cap-nhat-don-hang&id=<?=$order_id?>">
                                Xem
                            </a>

                            <a class="btn-sm btn-secondary"
                                href="index.php?quanli=cap-nhat-don-hang&id=<?=$order_id?>">
                                Sửa
                            </a>

                            <?php if($status != 0 && $status != 4): ?>
                                <a onclick="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này?')"
                                    class="btn-sm btn-danger"
                                    href="index.php?quanli=danh-sach-don-hang&xoa_tam=<?=$order_id?>">
                                    Xóa
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>

                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
td {
    height: 50px;
}
</style>
