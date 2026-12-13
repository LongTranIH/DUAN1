
<?php
    if(isset($_SESSION['user'])) {
        $user_id = $_SESSION['user']['id'];
        $count_carts = count($CartModel->count_cart($user_id));
    }
?>

<!-- Offcanvas Menu Begin -->
<div class="offcanvas-menu-overlay"></div>
<div class="offcanvas-menu-wrapper">
    <div class="offcanvas__close">+</div>

    <ul class="offcanvas__widget">
        <li><span class="icon_search search-switch"></span></li>
        <li><span class="icon_camera image-search-trigger" title="Tìm kiếm bằng hình ảnh"></span></li>
        <li>
            <a href="#">
                <span class="icon_heart_alt"></span>
                <div class="tip">2</div>
            </a>
        </li>
        <li>
            <a href="#">
                <span class="icon_bag_alt"></span>
                <div class="tip">2</div>
            </a>
        </li>
    </ul>

    <div class="offcanvas__logo">
        <a href="index.php">
            <img src="upload/logo/logo-si-phone.png" alt="">
        </a>
    </div>

    <div id="mobile-menu-wrap"></div>

    <?php if(isset($_SESSION['user'])) { ?>
        <div class="offcanvas__auth acount">
            <a href="index.php?url=thong-tin-tai-khoan">
                <img src="upload/<?=$_SESSION['user']['image']?>" alt=""
                     style="width: 35px; height: 35px; object-fit: cover; border-radius: 50%;">
            </a>
        </div>
    <?php } else { ?>
        <div class="offcanvas__auth">
            <a href="index.php?url=dang-nhap">Đăng nhập</a>
            <a href="index.php?url=dang-ky">Đăng ký</a>
        </div>
    <?php } ?>
</div>
<!-- Offcanvas Menu End -->


<!-- Header Section Begin -->
<header class="header">
    <div class="container">
        <div class="row">

            <!-- Logo bên trái -->
            <div class="col-xl-3 col-lg-2">
                <div class="header__logo">
                    <a href="index.php">
                        <img style="max-height: 60px;" src="upload/logo/logo-si-phone.png" alt="">
                    </a>
                </div>
            </div>

            <!-- Danh mục ở giữa -->
            <div class="col-xl-6 col-lg-7">
                <nav class="header__menu">
                    <ul>
                        <li>
                            <a href="index.php">TRANG CHỦ</a>
                        </li>

                        <li>
                            <a href="index.php?url=cua-hang">SẢN PHẨM</a>
                        </li>

                        <li>
                            <a href="index.php?url=bai-viet">Bài viết</a>
                        </li>

                        <li>
                            <a href="index.php?url=lien-he">LIÊN HỆ</a>
                        </li>

                        <li>
                            <a href="index.php?url=don-hang">Tra cứu đơn</a>
                        </li>
                    </ul>
                </nav>
            </div>

            <!-- Tài khoản và các button bên phải -->
            <div class="col-lg-3">
                <div class="header__right">

                    <?php if(isset($_SESSION['user'])) { ?>

                        <!-- Chỉ hiển thị avatar khi đã đăng nhập -->
                        <div class="header__right__auth acount">
                            <a href="index.php?url=thong-tin-tai-khoan"
                               title="Thông tin tài khoản">
                                <img src="upload/<?=$_SESSION['user']['image']?>" alt="Avatar">
                            </a>
                        </div>

                    <?php } else { ?>

                        <div class="header__right__auth">
                            <a href="index.php?url=dang-nhap">Tài khoản</a>
                        </div>

                    <?php } ?>


                    <?php if(isset($_SESSION['user'])) { ?>

                        <ul class="header__right__widget">

                            <li>
                                <span class="icon_search search-switch"></span>
                            </li>

                            <li>
                                <span class="icon_camera image-search-trigger"
                                    title="Tìm kiếm bằng hình ảnh"></span>
                            </li>

                            <li>
                                <a id="cart-mini" href="#">
                                    <span class="icon_bag_alt"></span>
                                    <div class="tip"><?=$count_carts?></div>
                                </a>
                            </li>

                        </ul>

                    <?php } else { ?>

                        <ul class="header__right__widget">

                            <li>
                                <span class="icon_search search-switch"></span>
                            </li>

                            <li>
                                <span class="icon_camera image-search-trigger"
                                    title="Tìm kiếm bằng hình ảnh"></span>
                            </li>

                            <li>
                                <a onclick="alert('Vui lòng đăng nhập để sử dụng chức năng')"
                                    id="cart-mini" href="dang-nhap">
                                    <span class="icon_bag_alt"></span>
                                    <div class="tip">0</div>
                                </a>
                            </li>

                        </ul>

                    <?php } ?>

                </div>
            </div>

        </div>

        <!-- Menu mobile -->
        <div class="canvas__open">
            <i class="fa fa-bars"></i>
        </div>

    </div>
</header>
<!-- Header Section End -->


<!-- Image Search Modal -->
<div class="search__modal" id="imageSearchModal" style="display:none;">

    <div class="search__modal__overlay" onclick="closeImageSearchModal()"></div>

    <div class="search__modal__content">

        <span class="search__modal__close" onclick="closeImageSearchModal()">&times;</span>

        <h3>Tìm kiếm bằng hình ảnh</h3>

        <form action="tim-kiem" method="post" enctype="multipart/form-data">

            <div class="image-search-modal-body">

                <label for="modal_search_image" class="modal-image-label">

                    <i class="fa fa-camera"></i>

                    <p>Nhấn để chọn ảnh</p>

                    <div id="modal-image-preview" style="display:none;">
                        <img id="modal-preview-img" src="" alt="Preview">
                    </div>

                </label>

                <input
                    type="file"
                    name="search_image"
                    id="modal_search_image"
                    accept="image/*"
                    style="display:none;"
                    required>

            </div>

            <button type="submit" name="search_by_image" class="modal-search-btn">
                <i class="fa fa-search"></i> Tìm kiếm ngay
            </button>

        </form>

    </div>
</div>


<style>

/* =====================================
   CĂN CHỈNH TOÀN BỘ HEADER
===================================== */

/* Căn giữa nội dung theo chiều dọc */
.header .row {
    display: flex;
    align-items: center;
}

/* =====================================
   LOGO BÊN TRÁI
===================================== */

.header__logo {
    display: flex;
    align-items: center;
    height: 100%;
}

.header__logo img {
    max-height: 60px;
}


/* =====================================
   DANH MỤC Ở GIỮA
===================================== */

.header__menu {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100%;
}

.header__menu ul {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 100%;
    margin: 0;
    padding: 0;
}

.header__menu ul li {
    display: inline-block;
    margin: 0 8px;
}

.header__menu ul li a {
    font-size: 16px;
    font-weight: 600;
    white-space: nowrap;
}


/* =====================================
   TÀI KHOẢN BÊN PHẢI
===================================== */

.header__right {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 18px;
    height: 100%;
}

.header__right__auth {
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0;
}

.header__right__auth a {
    display: flex;
    align-items: center;
    font-size: 15px;
    font-weight: 600;
    white-space: nowrap;
}

/* Ảnh đại diện */
.header__right__auth img {
    width: 32px;
    height: 32px;
    object-fit: cover;
    border-radius: 50%;
    margin-right: 8px;
}


/* =====================================
   CÁC BUTTON GÓC TRÊN BÊN PHẢI
===================================== */

.header__right__widget {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 15px;
    margin: 0;
    padding: 0;
}

.header__right__widget li {
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0;
}

.header__right__widget li span {
    font-size: 19px;
    cursor: pointer;
}

.header__right__widget li a {
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
}

/* Số lượng giỏ hàng */
.header__right__widget .tip {
    position: absolute;
    top: -10px;
    right: -12px;
    min-width: 18px;
    height: 18px;
    line-height: 18px;
    text-align: center;
    font-size: 11px;
    border-radius: 50%;
}

/* Hiệu ứng icon */
.header__right__widget li span:hover {
    color: #ca1515;
    transition: 0.3s;
}


/* =====================================
   ICON TÌM KIẾM BẰNG HÌNH ẢNH
===================================== */

.icon_camera {
    cursor: pointer;
    font-size: 18px;
    transition: all 0.3s;
}

.icon_camera:hover {
    color: #ca1515;
}


/* =====================================
   MODAL TÌM KIẾM HÌNH ẢNH
===================================== */

.search__modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 99999;
}

.search__modal__overlay {
    position: absolute;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.7);
}

.search__modal__content {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: white;
    padding: 40px;
    border-radius: 10px;
    width: 90%;
    max-width: 500px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
}

.search__modal__close {
    position: absolute;
    top: 15px;
    right: 20px;
    font-size: 30px;
    cursor: pointer;
    color: #666;
    transition: all 0.3s;
}

.search__modal__close:hover {
    color: #ca1515;
}

.search__modal h3 {
    text-align: center;
    margin-bottom: 30px;
    color: #333;
}

.image-search-modal-body {
    margin-bottom: 20px;
}

.modal-image-label {
    display: block;
    padding: 40px;
    border: 2px dashed #ddd;
    border-radius: 8px;
    text-align: center;
    cursor: pointer;
    background: #f9f9f9;
    transition: all 0.3s;
}

.modal-image-label:hover {
    border-color: #ca1515;
    background: #fff;
}

.modal-image-label i {
    font-size: 50px;
    color: #ca1515;
    margin-bottom: 15px;
}

.modal-image-label p {
    color: #666;
    margin: 0;
}

#modal-preview-img {
    max-width: 100%;
    max-height: 300px;
    margin-top: 20px;
    border-radius: 5px;
}

.modal-search-btn {
    width: 100%;
    padding: 15px;
    background: #ca1515;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
}

.modal-search-btn:hover {
    background: #a01010;
}


/* =====================================
   RESPONSIVE
===================================== */

@media (max-width: 991px) {

    .header__menu {
        justify-content: center;
    }

    .header__right {
        justify-content: flex-end;
    }

}

</style>


<script>

// Đóng modal
function closeImageSearchModal() {
    document.getElementById('imageSearchModal').style.display = 'none';
    document.getElementById('modal_search_image').value = '';
    document.getElementById('modal-image-preview').style.display = 'none';
}


// Mở modal tìm kiếm bằng hình ảnh
document.querySelectorAll('.image-search-trigger').forEach(function(trigger) {

    trigger.addEventListener('click', function() {
        document.getElementById('imageSearchModal').style.display = 'block';
    });

});


// Preview ảnh khi chọn
document.getElementById('modal_search_image').addEventListener('change', function(e) {

    const file = e.target.files[0];

    if (file) {

        const reader = new FileReader();

        reader.onload = function(e) {
            document.getElementById('modal-preview-img').src = e.target.result;
            document.getElementById('modal-image-preview').style.display = 'block';
        };

        reader.readAsDataURL(file);
    }

});


// Đóng modal khi nhấn ESC
document.addEventListener('keydown', function(e) {

    if (e.key === 'Escape') {
        closeImageSearchModal();
    }

});

</script>
