
<?php
    // Lấy dữ liệu thống kê
    $statistics_users = $OrderModel->get_users_statistics();

    $total_employee = $statistics_users[0]['total_employee'];
    $total_customer = $statistics_users[0]['total_customer'];

    // Lấy danh sách nhân viên và khách hàng
    $list_employee = $OrderModel->get_employee_users();
    $list_customer = $OrderModel->get_customer_users();
?>

<!-- Thống kê nhân viên và khách hàng -->
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">

        <!-- Tổng số nhân viên -->
        <div class="col-sm-6 col-xl-6">
            <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-user-tie fa-3x text-primary"></i>
                <div class="ms-3">
                    <p class="mb-2">Tổng số nhân viên</p>
                    <h6 class="mb-0"><?= $total_employee ?></h6>
                </div>
            </div>
        </div>

        <!-- Tổng số khách hàng -->
        <div class="col-sm-6 col-xl-6">
            <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-users fa-3x text-primary"></i>
                <div class="ms-3">
                    <p class="mb-2">Tổng số khách hàng</p>
                    <h6 class="mb-0"><?= $total_customer ?></h6>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Danh sách nhân viên -->
<div class="container-fluid pt-4 px-4">
    <div class="bg-light text-center rounded p-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h6 class="mb-0">Danh sách nhân viên</h6>
        </div>

        <div class="table-responsive">
            <table class="table text-start align-middle table-bordered table-hover mb-0">
                <thead>
                    <tr class="text-dark">
                        <th>#</th>
                        <th>Mã người dùng</th>
                        <th>Tên đăng nhập</th>
                        <th>Họ tên</th>
                        <th>Email</th>
                        <th>Số điện thoại</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                        $i = 0;
                        foreach ($list_employee as $value) {
                            $i++;
                    ?>
                    <tr>
                        <td><?= $i ?></td>
                        <td><?= $value['user_id'] ?></td>
                        <td><?= $value['username'] ?></td>
                        <td><?= $value['full_name'] ?></td>
                        <td><?= $value['email'] ?></td>
                        <td><?= $value['phone'] ?></td>
                    </tr>
                    <?php } ?>

                    <?php if (count($list_employee) == 0) { ?>
                    <tr>
                        <td colspan="6" class="text-center">
                            Chưa có nhân viên nào
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Danh sách khách hàng -->
<div class="container-fluid pt-4 px-4">
    <div class="bg-light text-center rounded p-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h6 class="mb-0">Danh sách khách hàng</h6>
        </div>

        <div class="table-responsive">
            <table class="table text-start align-middle table-bordered table-hover mb-0">
                <thead>
                    <tr class="text-dark">
                        <th>#</th>
                        <th>Mã người dùng</th>
                        <th>Tên đăng nhập</th>
                        <th>Họ tên</th>
                        <th>Email</th>
                        <th>Số điện thoại</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                        $i = 0;
                        foreach ($list_customer as $value) {
                            $i++;
                    ?>
                    <tr>
                        <td><?= $i ?></td>
                        <td><?= $value['user_id'] ?></td>
                        <td><?= $value['username'] ?></td>
                        <td><?= $value['full_name'] ?></td>
                        <td><?= $value['email'] ?></td>
                        <td><?= $value['phone'] ?></td>
                    </tr>
                    <?php } ?>

                    <?php if (count($list_customer) == 0) { ?>
                    <tr>
                        <td colspan="6" class="text-center">
                            Chưa có khách hàng nào
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
