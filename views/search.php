<?php
    $list_products = '';
    $search_message = '';
    $is_image_search = false;
    
    // Tìm kiếm bằng hình ảnh - SO SÁNH NỘI DUNG ẢNH
    if(isset($_POST['search_by_image']) && isset($_FILES['search_image'])) {
        $file = $_FILES['search_image'];
        
        if($file['error'] == 0) {
            $allowed_types = array('jpg', 'jpeg', 'png', 'gif', 'webp');
            $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            
            if(in_array($file_ext, $allowed_types)) {
                $upload_dir = 'upload/search_images/';
                if(!file_exists($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                $new_filename = 'search_' . time() . '.' . $file_ext;
                $upload_path = $upload_dir . $new_filename;
                
                if(move_uploaded_file($file['tmp_name'], $upload_path)) {
                    // TÌM KIẾM SẢN PHẨM BẰNG THUẬT TOÁN SO SÁNH HÌNH ẢNH
                    // Threshold = 0.5 nghĩa là chỉ lấy sản phẩm có độ tương đồng >= 50%
                    // Bạn có thể điều chỉnh: 0.3 (30%), 0.4 (40%), 0.5 (50%), 0.6 (60%)
                    $list_products = $ProductModel->search_products_by_image($upload_path, 20, 0.5);
                    
                    if(empty($list_products)) {
                        $search_message = 'Không tìm thấy sản phẩm tương tự';
                    } else {
                        $search_message = 'Tìm thấy ' . count($list_products) . ' sản phẩm tương tự';
                        $is_image_search = true;
                    }
                    
                    $_SESSION['search_image'] = $new_filename;
                    $_SESSION['search_image_path'] = $upload_path;
                }
            } else {
                $search_message = 'Chỉ chấp nhận file ảnh (jpg, jpeg, png, gif, webp)';
            }
        }
    }
    
    // Sản phẩm theo tên
    if(isset($_GET['query']) && !empty($_GET['query'])) {
        $query = trim($_GET['query']);
        $list_products = $ProductModel->search_products($query);
        $search_message = $_GET['query'];
    }

    // Sản phẩm theo giá
    if(isset($_GET['from_price']) && isset($_GET['to_price'])) {
        $from_price = $_GET['from_price'];
        $to_price = $_GET['to_price'];
        $list_products = $ProductModel->search_products_by_price($from_price, $to_price);
        $search_message = "Giá từ ".$_GET['from_price']." đến ".$_GET['to_price'];
    }
    
    // Giá cao và thấp nhất của sản phẩm
    $min_max_price = $ProductModel->get_min_max_prices();
    $list_catgories = $CategoryModel->select_all_categories();
?>

<!-- Breadcrumb Begin -->
<div class="breadcrumb-option">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb__links">
                    <a href="index.php"><i class="fa fa-home"></i> Trang chủ</a>
                    <a href="index.php?url=cua-hang">Tìm kiếm sản phẩm</a>
                    <span><?=$search_message?></span>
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
            <div class="col-lg-3 col-md-3">
                <div class="shop__sidebar">
                    <!-- Tìm kiếm bằng hình ảnh -->
                    <div class="sidebar__filter mb-4">
                        <div class="section-title">
                            <h4><i class="fa fa-camera"></i> TÌM KIẾM BẰNG ẢNH</h4>

                        </div>
                        <form action="tim-kiem" method="post" enctype="multipart/form-data" id="image-search-form">
                            <div class="image-upload-wrapper">
                                <label for="search_image" class="image-upload-label">
                                    <i class="fa fa-image"></i>
                                    <span>Chọn ảnh tương tự sản phẩm</span>
                                    <small>Hệ thống sẽ tự động tìm sản phẩm giống nhất</small>
                                    <div id="image-preview" style="display:none; margin-top:10px;">
                                        <img id="preview-img" src="" alt="Preview"
                                            style="max-width:100%; border-radius:5px;">
                                    </div>
                                </label>
                                <input type="file" name="search_image" id="search_image" accept="image/*"
                                    style="display:none;" required>
                                <button type="submit" name="search_by_image" class="btn-search-image">
                                    <i class="fa fa-search"></i> Tìm kiếm ngay
                                </button>
                            </div>
                        </form>
                        <?php if($is_image_search && isset($_SESSION['search_image_path'])) { ?>
                        <div class="search-image-info">
                            <p><strong>Ảnh đang tìm kiếm:</strong></p>
                            <img src="<?=$_SESSION['search_image_path']?>" alt="Searching"
                                style="max-width:100%; border-radius:5px; border:2px solid #ca1515;">
                        </div>
                        <?php } ?>
                    </div>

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

                    <div class="sidebar__filter">
                        <div class="section-title">
                            <h4>TÌM THEO GIÁ</h4>
                        </div>
                        <div class="filter-range-wrap">
                            <div class="price-range ui-slider ui-corner-all ui-slider-horizontal ui-widget ui-widget-content"
                                data-min="<?=$min_max_price['min_price']?>" data-max="<?=$min_max_price['max_price']?>">
                            </div>
                            <div class="range-slider">
                                <form action="tim-kiem" method="get">
                                    <div class="price-input">
                                        <p>Giá từ:</p> <br>
                                        <input type="text" name="from_price" id="minamount">
                                        <p>đến</p>
                                        <input type="text" name="to_price" id="maxamount"> <br>
                                        <input type="submit" class="filter-price" name="" value="LỌC GIÁ">
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php if(is_array($list_products) && count($list_products) > 0) {?>
            <div class="col-lg-9 col-md-9">
                <?php if($is_image_search) { ?>
                <div class="alert alert-success">
                    <i class="fa fa-check-circle"></i> Tìm thấy <strong><?=count($list_products)?></strong> sản phẩm có
                    độ tương đồng >= 50% với ảnh của bạn
                </div>
                <?php } ?>

                <div class="row">
                    <?php 
                    $count = 0;
                    foreach ($list_products as $value) {
                        extract($value);
                        $discount_percentage = $ProductModel->discount_percentage($price, $sale_price);
                        $count++;
                    ?>
                    <div class="col-lg-4 col-md-6 col-6-rp-mobile">
                        <div class="product__item sale">
                            <div class="product__item__pic set-bg" data-setbg="upload/<?=$image?>">
                                <?php if($is_image_search && $count <= 3) { ?>
                                <div class="label">Top <?=$count?></div>
                                <?php } ?>
                                <div class="label_right sale">-<?=$discount_percentage?></div>
                                <ul class="product__hover">
                                    <li><a href="upload/<?=$image?>" class="image-popup"><span
                                                class="arrow_expand"></span></a></li>
                                    <li>
                                        <a
                                            href="index.php?url=chitietsanpham&id_sp=<?=$product_id?>&id_dm=<?=$category_id?>"><span
                                                class="icon_search_alt"></span></a>
                                    </li>
                                    <li>
                                        <?php if(isset($_SESSION['user'])) {?>
                                        <form action="index.php?url=gio-hang" method="post">
                                            <input value="<?=$product_id?>" type="hidden" name="product_id">
                                            <input value="<?=$_SESSION['user']['id']?>" type="hidden" name="user_id">
                                            <input value="<?=$name?>" type="hidden" name="name">
                                            <input value="<?=$image?>" type="hidden" name="image">
                                            <input value="<?=$sale_price?>" type="hidden" name="price">
                                            <input value="1" type="hidden" name="product_quantity">
                                            <button type="submit" name="add_to_cart" id="toastr-success-top-right">
                                                <a href="#"><span class="icon_bag_alt"></span></a>
                                            </button>
                                        </form>
                                        <?php }else{?>
                                        <button type="submit"
                                            onclick="alert('Vui lòng đăng nhập để thực hiện chức năng');"
                                            name="add_to_cart">
                                            <a href="dang-nhap"><span class="icon_bag_alt"></span></a>
                                        </button>
                                        <?php }?>
                                    </li>
                                </ul>
                            </div>
                            <div class="product__item__text">
                                <h6 class="text-truncate-1"><a
                                        href="index.php?url=chitietsanpham&id_sp=<?=$product_id?>&id_dm=<?=$category_id?>"><?=$name?></a>
                                </h6>
                                <div class="rating">
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                </div>
                                <div class="product__price"><?=number_format($sale_price)."₫"?>
                                    <span><?=number_format($price)."đ"?></span>
                                </div>
                                <?php if($is_image_search && isset($similarity_percentage)) { ?>
                                <div class="similarity-badge">
                                    <i class="fa fa-check"></i> Tương đồng:
                                    <strong><?=number_format($similarity_percentage, 0)?>%</strong>
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
            <?php }else {?>
            <div class="col-lg-9 col-md-9">
                <div class="container-fluid mt-5">
                    <div class="row rounded justify-content-center mx-0 pt-5">
                        <div class="col-md-6 text-center">
                            <i class="fa fa-search" style="font-size: 60px; color: #ccc; margin-bottom: 20px;"></i>
                            <h4 class="mb-4">Không tìm thấy sản phẩm tương tự</h4>
                            <p>Hãy thử tìm kiếm bằng từ khóa hoặc chọn ảnh khác</p>
                            <form action="tim-kiem" method="get">
                                <div class="form-outline">
                                    <input type="search" name="query" class="form-control"
                                        placeholder="Tìm kiếm bằng từ khóa..." />
                                </div>
                            </form>
                            <a class="btn btn-primary rounded-pill py-3 px-5 mt-5" href="index.php?url=cua-hang">Trở lại
                                cửa hàng</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php }?>
        </div>
    </div>
</section>
<!-- Shop Section End -->

<style>
.image-upload-wrapper {
    text-align: center;
    padding: 20px;
    border: 2px dashed #ddd;
    border-radius: 8px;
    background: linear-gradient(135deg, #f9f9f9 0%, #fff 100%);
    transition: all 0.3s;
}

.image-upload-wrapper:hover {
    border-color: #ca1515;
    box-shadow: 0 5px 15px rgba(202, 21, 21, 0.1);
}

.image-upload-label {
    cursor: pointer;
    display: block;
    padding: 30px 20px;
    transition: all 0.3s;
}

.image-upload-label:hover {
    transform: translateY(-2px);
}

.image-upload-label i {
    font-size: 50px;
    color: #ca1515;
    margin-bottom: 15px;
    display: block;
}

.image-upload-label span {
    display: block;
    color: #333;
    font-size: 15px;
    font-weight: 600;
    margin-bottom: 5px;
}

.image-upload-label small {
    display: block;
    color: #999;
    font-size: 12px;
}

.btn-search-image {
    margin-top: 15px;
    padding: 12px 40px;
    background: linear-gradient(135deg, #ca1515 0%, #a01010 100%);
    color: white;
    border: none;
    border-radius: 25px;
    cursor: pointer;
    font-weight: 600;
    font-size: 15px;
    transition: all 0.3s;
    box-shadow: 0 4px 15px rgba(202, 21, 21, 0.3);
}

.btn-search-image:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(202, 21, 21, 0.4);
}

#preview-img {
    max-height: 200px;
    object-fit: cover;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
}

.search-image-info {
    margin-top: 20px;
    padding: 15px;
    background: #f0f0f0;
    border-radius: 8px;
}

.search-image-info p {
    margin-bottom: 10px;
    color: #333;
    font-size: 13px;
}

.alert-success {
    background: #d4edda;
    border: 1px solid #c3e6cb;
    color: #155724;
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 20px;
}

.similarity-badge {
    margin-top: 8px;
    padding: 6px 12px;
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: white;
    border-radius: 15px;
    display: inline-block;
    font-size: 12px;
}

.similarity-badge i {
    margin-right: 3px;
}

.similarity-badge strong {
    font-weight: 700;
}

.product__item .label {
    position: absolute;
    left: 10px;
    top: 10px;
    background: #ca1515;
    color: white;
    padding: 5px 12px;
    border-radius: 15px;
    font-size: 12px;
    font-weight: 600;
    z-index: 1;
}
</style>

<script>
document.getElementById('search_image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview-img').src = e.target.result;
            document.getElementById('image-preview').style.display = 'block';
        }
        reader.readAsDataURL(file);
    }
});
</script>