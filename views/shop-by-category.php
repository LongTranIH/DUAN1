<?php
    if(isset($_GET['id']) && $_GET['id'] > 0) {
        $category_id = $_GET['id'];
    } else {
        header("Location: index.php");
        exit;
    }

    // Lấy danh sách danh mục
    $list_catgories = $CategoryModel->select_all_categories();

    // PHÂN TRANG
    $limit = 9;

    // Trang hiện tại
    $current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

    if($current_page < 1) {
        $current_page = 1;
    }

    // Lấy sản phẩm theo danh mục
    $all_products = $ProductModel->select_products_by_cate($category_id);

    // Tổng số sản phẩm
    $total_products = count($all_products);

    // Tổng số trang
    $total_pages = ceil($total_products / $limit);

    // Kiểm tra trang hiện tại
    if($total_pages > 0 && $current_page > $total_pages) {
        $current_page = $total_pages;
    }

    // Vị trí bắt đầu
    $start = ($current_page - 1) * $limit;

    // Lấy sản phẩm của trang hiện tại
    $list_products = array_slice($all_products, $start, $limit);
?>

<!-- Breadcrumb Begin -->
<div class="breadcrumb-option">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb__links">
                    <a href="index.php">
                        <i class="fa fa-home"></i> Trang chủ
                    </a>

                    <a href="index.php?url=cua-hang">
                        Sản phẩm
                    </a>

                    <span>
                        <?php foreach ($list_catgories as $value) {
                            if($value['category_id'] == $category_id) {
                                echo $value['name'];
                            }
                        } ?>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb End -->


<!-- Shop Section Begin -->
<section class="shop spad">
    <div class="container">
        <div class="row">

            <!-- SIDEBAR DANH MỤC -->
            <div class="col-lg-3 col-md-3">
                <div class="shop__sidebar">

                    <div class="sidebar__categories">
                        <div class="section-title">
                            <h4>DANH MỤC</h4>
                        </div>

                        <div class="categories__accordion">
                            <div class="accordion" id="accordionExample">

                                <?php foreach ($list_catgories as $value) {
                                    extract($value);
                                ?>

                                <div class="card">
                                    <div class="card-heading active">
                                        <a href="index.php?url=danh-muc-san-pham&id=<?=$category_id?>">
                                            <?=$name?>
                                        </a>
                                    </div>
                                </div>

                                <?php } ?>

                            </div>
                        </div>
                    </div>

                </div>
            </div>


            <!-- DANH SÁCH SẢN PHẨM -->
            <?php if(count($list_products) > 0) { ?>

            <div class="col-lg-9 col-md-9">
                <div class="row">

                    <?php foreach ($list_products as $value) {
                        extract($value);

                        $discount_percentage = $ProductModel->discount_percentage($price, $sale_price);
                    ?>

                    <div class="col-lg-4 col-md-6 col-6-rp-mobile">
                        <div class="product__item sale">

                            <div class="product__item__pic set-bg"
                                 data-setbg="upload/<?=$image?>">

                                <div class="label_right sale">
                                    -<?=$discount_percentage?>
                                </div>

                                <ul class="product__hover">

                                    <!-- XEM ẢNH -->
                                    <li>
                                        <a href="upload/<?=$image?>" class="image-popup">
                                            <span class="arrow_expand"></span>
                                        </a>
                                    </li>

                                    <!-- XEM CHI TIẾT -->
                                    <li>
                                        <a href="index.php?url=chitietsanpham&id_sp=<?=$product_id?>&id_dm=<?=$category_id?>">
                                            <span class="icon_search_alt"></span>
                                        </a>
                                    </li>

                                    <!-- THÊM GIỎ HÀNG -->
                                    <li>

                                        <?php if(isset($_SESSION['user'])) { ?>

                                        <form action="index.php?url=gio-hang" method="post">

                                            <input value="<?=$product_id?>" type="hidden" name="product_id">

                                            <input value="<?=$_SESSION['user']['id']?>" type="hidden" name="user_id">

                                            <input value="<?=$name?>" type="hidden" name="name">

                                            <input value="<?=$image?>" type="hidden" name="image">

                                            <input value="<?=$sale_price?>" type="hidden" name="price">

                                            <input value="1" type="hidden" name="product_quantity">

                                            <input value="1" type="hidden" name="add_to_cart">

                                            <a href="javascript:void(0)"
                                               id="toastr-success-top-right"
                                               onclick="this.closest('form').submit(); return false;">

                                                <span class="icon_bag_alt"></span>

                                            </a>

                                        </form>

                                        <?php } else { ?>

                                        <a href="javascript:void(0)"
                                           id="toastr-success-top-right"
                                           onclick="alert('Vui lòng đăng nhập để thực hiện chức năng'); window.location.href='index.php?url=dang-nhap'; return false;">

                                            <span class="icon_bag_alt"></span>

                                        </a>

                                        <?php } ?>

                                    </li>

                                </ul>
                            </div>


                            <!-- THÔNG TIN SẢN PHẨM -->
                            <div class="product__item__text">

                                <h6 class="text-truncate-1">
                                    <a href="index.php?url=chitietsanpham&id_sp=<?=$product_id?>&id_dm=<?=$category_id?>">
                                        <?=$name?>
                                    </a>
                                </h6>

                                <div class="rating">
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                </div>

                                <div class="product__price">
                                    <?=number_format($sale_price)."₫"?>
                                    <span><?=number_format($price)."đ"?></span>
                                </div>

                            </div>

                        </div>
                    </div>

                    <?php } ?>

                </div>


                <!-- PHÂN TRANG -->
                <?php if($total_pages > 1) { ?>

                <div class="row">
                    <div class="col-12">

                        <div class="pagination justify-content-center mt-4">

                            <!-- TRANG TRƯỚC -->
                            <?php if($current_page > 1) { ?>

                                <a href="index.php?url=danh-muc-san-pham&id=<?=$category_id?>&page=<?=$current_page - 1?>"
                                   class="btn btn-outline-primary mx-1">

                                    &laquo;

                                </a>

                            <?php } ?>


                            <!-- SỐ TRANG -->
                            <?php for($i = 1; $i <= $total_pages; $i++) { ?>

                                <a href="index.php?url=danh-muc-san-pham&id=<?=$category_id?>&page=<?=$i?>"
                                   class="btn mx-1 <?=($current_page == $i) ? 'btn-primary' : 'btn-outline-primary'?>">

                                    <?=$i?>

                                </a>

                            <?php } ?>


                            <!-- TRANG SAU -->
                            <?php if($current_page < $total_pages) { ?>

                                <a href="index.php?url=danh-muc-san-pham&id=<?=$category_id?>&page=<?=$current_page + 1?>"
                                   class="btn btn-outline-primary mx-1">

                                    &raquo;

                                </a>

                            <?php } ?>

                        </div>

                    </div>
                </div>

                <?php } ?>

            </div>


            <!-- KHÔNG CÓ SẢN PHẨM -->
            <?php } else { ?>

            <div class="col-lg-9 col-md-9">
                <div class="container-fluid mt-5">

                    <div class="row rounded justify-content-center mx-0 pt-5">

                        <div class="col-md-6 text-center">

                            <h4 class="mb-4">
                                Danh mục chưa có sản phẩm
                            </h4>

                            <a class="btn btn-primary rounded-pill py-3 px-5"
                               href="index.php?url=cua-hang">

                                Trở lại cửa hàng

                            </a>

                        </div>

                    </div>

                </div>
            </div>

            <?php } ?>

        </div>
    </div>
</section>
<!-- Shop Section End -->
```