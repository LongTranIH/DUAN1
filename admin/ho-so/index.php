<?php
    
    // require_once "models_admin/pdo_library.php";
    // require_once "models_admin/BaseModel.php";
    // require_once "models_admin/CustomerModel.php";

    // Kiểm tra đăng nhập admin
    if (!isset($_SESSION['user_admin'])) {
        header("Location: login.php");
        exit();
    }

    $success = '';
    $error = array(
        'full_name' => '',
        'address' => '',
        'phone' => '',
        'image' => '', 
    );
  
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update_profile"])) {
        // Lấy thông tin từ form
        $user_id = $_SESSION['user_admin']['id'];
        $full_name = trim($_POST["full_name"]);
        $address = trim($_POST["address"]);
        $phone = trim($_POST["phone"]);
        $image = $_FILES["image"]['name'];

        // Validation họ tên
        if(empty($full_name)) {
            $error['full_name'] = 'Họ tên không được để trống';
        }

        if(strlen($full_name) > 255) {
            $error['full_name'] = 'Họ tên tối đa 255 ký tự';
        }

        // Validation địa chỉ
        if(empty($address)) {
            $error['address'] = 'Địa chỉ không được để trống';
        }

        if(strlen($address) > 255) {
            $error['address'] = 'Địa chỉ tối đa 255 ký tự';
        }

        // Validation số điện thoại
        if(empty($phone)) {
            $error['phone'] = 'Số điện thoại không được để trống';
        } else {
            //Biểu thức chính quy kiểm tra định dạng sdt
            if (!preg_match('/^(03|05|07|08|09)\d{8}$/', $phone)) {
                $error['phone'] = 'Số điện thoại không đúng định dạng.';
            }
        }
        
        // Validation ảnh
        if(!empty($image)) {
            $img_valid = $BaseModel->is_image_valid($image);
            if (!$img_valid) {
                $error['image'] = 'File ảnh không hợp lệ chỉ được tải ảnh định dạng JPG, PNG';
            }
        }

        // Nếu không có lỗi thì tiến hành cập nhật
        if(empty(array_filter($error))) {
            $target_dir = "../upload/";
            $target_file = $target_dir . basename($_FILES["image"]["name"]);
    
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            }
    
            try {
                $result = $CustomerModel->update_user_profile($full_name, $address, $phone, $image, $user_id);

                // Cập nhật lại SESSION
                $_SESSION['user_admin']['full_name'] = $full_name;
                $_SESSION['user_admin']['phone'] = $phone;
                $_SESSION['user_admin']['address'] = $address;
                if(!empty($image)) {
                    $_SESSION['user_admin']['image'] = $image;
                }

                
                
                setcookie('success_update_admin', 'Cập nhật hồ sơ thành công', time() + 5, '/');
                // Quay lại trang trước đó
                if (!empty($_SERVER['HTTP_REFERER'])) {
                    header("Location: " . $_SERVER['HTTP_REFERER']);
                    exit();
                }
                
    
            } catch (Exception $e) {
                $error_message = $e->getMessage();
                echo 'Cập nhật hồ sơ thất bại: ' . $error_message;
                setcookie('success_update_admin', 'Cập nhật hồ sơ thất bại', time() + 5, '/');
            }
        }
    }

    if(isset($_COOKIE['success_update_admin']) && !empty($_COOKIE['success_update_admin'])) {
        $success = $_COOKIE['success_update_admin'];
    }
    
    $html_alert = $BaseModel->alert_error_success('', $success);
?>








<!-- Profile Update Start -->
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-12">
            <div class="bg-light rounded h-100 p-4">
                <h6 class="mb-4">Cập nhật hồ sơ</h6>

                <?=$html_alert?>

                <form action="" method="post" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="full_name" class="form-label">Họ tên <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="full_name" name="full_name"
                                    value="<?= $_SESSION['user_admin']['full_name'] ?>">
                                <span class="text-danger"><?=$error['full_name']?></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email"
                                    value="<?= $_SESSION['user_admin']['email'] ?>" disabled>
                                <small class="text-muted">Email không thể thay đổi</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="phone" class="form-label">Số điện thoại <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="phone" name="phone"
                                    value="<?=$_SESSION['user_admin']['phone'] ?>">
                                <span class="text-danger"><?=$error['phone']?></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="username" class="form-label">Tên đăng nhập</label>
                                <input type="text" class="form-control" id="username" name="username"
                                    value="<?= $_SESSION['user_admin']['username'] ?>" disabled>
                                <small class="text-muted">Tên đăng nhập không thể thay đổi</small>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="address" class="form-label">Địa chỉ <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="address" name="address"
                                    value="<?= $_SESSION['user_admin']['address'] ?>">
                                <span class="text-danger"><?=$error['address']?></span>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="image" class="form-label">Ảnh đại diện</label>
                                <input type="file" class="form-control" id="image" name="image" accept="image/*">
                                <span class="text-danger"><?=$error['image']?></span>
                                <small class="text-muted">Để trống nếu không muốn thay đổi ảnh</small>
                            </div>
                            <div class="current-image mt-2 mb-3">
                                <label class="form-label">Ảnh hiện tại:</label><br>
                                <img src="../upload/<?=$_SESSION['user_admin']['image']?>" alt="Current Avatar"
                                    style="width: 100px; height: 100px; object-fit: cover;" class="rounded">
                            </div>
                        </div>
                        <div class="col-12">
                            <button type="submit" name="update_profile" class="btn btn-primary">
                                <i class="fa fa-save me-2"></i>Cập nhật hồ sơ
                            </button>
                            <a href="index.php" class="btn btn-secondary ms-2">
                                <i class="fa fa-arrow-left me-2"></i>Quay lại Dashboard
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Profile Update End -->







<?php
    ob_end_flush();
?>