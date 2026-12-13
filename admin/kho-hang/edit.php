<?php

    $error = array(
        'name' => '',
        'price' => '',
        'quantity' => '',
    );

    $temp = array(
        'name' => '',
        'price' => '',
        'quantity' => '',
    );

    $success = '';

    // Kiểm tra nếu có ID được truyền qua URL
    if (isset($_GET['id'])) {
        $id = intval($_GET['id']);
        $product = $WarehousemModel->get_warehouse_by_id($id);

        if (!$product) {
            die("Sản phẩm không tồn tại.");
        }

        // Nếu chưa submit form thì gán dữ liệu từ DB vào form
        if ($_SERVER["REQUEST_METHOD"] != "POST") {
            $temp['name'] = $product['name'];
            $temp['price'] = $product['price'];
            $temp['quantity'] = $product['quantity'];
        }
    } else {
        die("Thiếu ID sản phẩm cần sửa.");
    }

    // Xử lý khi form được submit
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["edit_user"])) {

        $name = trim($_POST["name"]);
        $price = trim($_POST["price"]);
        $quantity = trim($_POST["quantity"]);

        // Validate
        if (strlen($name) > 255) {
            $error['name'] = 'Tên sản phẩm không được quá 255 ký tự';
        }

        if (!is_numeric($price) || $price < 0) {
            $error['price'] = 'Giá phải là số nguyên dương';
        }

        if (!is_numeric($quantity) || $quantity < 0) {
            $error['quantity'] = 'Số lượng phải là số nguyên dương';
        }

        if (empty(array_filter($error))) {
            // Cập nhật dữ liệu
            $WarehousemModel->update_warehouse($id, $name, $price, $quantity);
            $success = 'Cập nhật thành công';
            $product = $WarehousemModel->get_warehouse_by_id($id);
            $temp['name'] = $product['name'];
            $temp['price'] = $product['price'];
            $temp['quantity'] = $product['quantity'];
        } else {
            $temp['name'] = $name;
            $temp['price'] = $price;
            $temp['quantity'] = $quantity;
        }
    }

    $html_alert = $BaseModel->alert_error_success('', $success);
?>

<div class="container-fluid pt-4" style="margin-bottom: 110px;">
    <form class="row g-4" action="" method="post">
        <div class="col-sm-12 col-xl-12">
            <div class="bg-light rounded h-100 p-4">
                <h6 class="mb-4">
                    <a href="index.php?quanli=kho-hang" class="link-not-hover">Kho hàng</a>
                    / chỉnh sửa
                </h6>
                <?=$html_alert?>

                <label for="">Tên sản phẩm</label>
                <div class="mb-1">
                    <input name="name" type="text" class="form-control" value="<?=htmlspecialchars($temp['name'])?>"
                        required>
                    <span class="text-danger err"><?=$error['name']?></span>
                </div>
                <label for="">Giá mua vào</label>
                <div class="mb-1">
                    <input name="price" type="number" value="<?=htmlspecialchars($temp['price'])?>" class="form-control"
                        required>
                    <span class="text-danger err"><?=$error['price']?></span>
                </div>
                <label for="">Số lượng nhập</label>
                <div class="mb-1">
                    <input name="quantity" type="number" value="<?=htmlspecialchars($temp['quantity'])?>"
                        class="form-control" required>
                    <span class="text-danger err"><?=$error['quantity']?></span>
                </div>

                <h6 class="mb-4">
                    <input type="submit" name="edit_user" value="Cập nhật sản phẩm" class="btn btn-custom">
                </h6>
            </div>
        </div>
    </form>
</div>

<style>
.err {
    display: inline-block;
    height: 22px;
}
</style>