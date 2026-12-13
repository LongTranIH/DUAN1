    <?php
        $listProducts = $ProductModel->select_products_limit(8);

        $listCategories = $CategoryModel->select_categories_limit(8);

        $listProductBanChay = $ProductModel->select_products_limit_banchay(8);

        $product_limit_3 = $ProductModel->select_products_limit(3);
        $product_order_by = $ProductModel->select_products_order_by(3, 'ASC');

        $product_random = $ProductModel->select_products_limit_random(3);
        
    ?>

    <!-- Banner Section Begin -->
    <section class="container my-3">
        <div class="row">
            <div class="col-lg-8 col-sm-12">
                <div id="header-carousel" class="carousel slide" data-ride="carousel">
                    <div class="carousel-inner" style="border-radius: 10px;">
                        <div class="carousel-item active">
                            <img class="img-fluid" src="upload/banner/banner-fpt-4.png" alt="Image">

                        </div>
                        <div class="carousel-item">
                            <img class="img-fluid" src="upload/banner/banner-fpt-3.png" alt="Image">

                        </div>

                        <div class="carousel-item">
                            <img class="img-fluid" src="upload/banner/banner-fpt-5.png" alt="Image">

                        </div>
                    </div>
                    <a class="carousel-control-prev" href="#header-carousel" data-slide="prev">
                        <div class="btn btn-dark" style="width: 45px; height: 45px;">
                            <span class="carousel-control-prev-icon mb-n2"></span>
                        </div>
                    </a>
                    <a class="carousel-control-next" href="#header-carousel" data-slide="next">
                        <div class="btn btn-dark" style="width: 45px; height: 45px;">
                            <span class="carousel-control-next-icon mb-n2"></span>
                        </div>
                    </a>

                </div>
            </div>
            <div class="col-lg-4">
                <div class="product-offer">
                    <img class="img-fluid" src="upload/banner/banner-fpt-6.png" alt="">

                </div>
                <div class="product-offer">
                    <img class="img-fluid" src="upload/banner/banner-fpt-2.png" alt="">

                </div>
            </div>
        </div>
    </section>
    <!-- Banner Section End -->


    <!-- Product Section Begin -->
    <section class="product spad" style="background-color: #F4F4F9;">

        <!-- CATER -->
        <section class="container cate-home" style="background-color: #ffffff; border-radius: 10px;">

            <div class="section-title pt-2" style="margin-bottom: 30px;">
                <h4>Danh mục sản phẩm</h4>
            </div>

            <div class="row g-1 mb-4 mt-2 pb-4">
                <?php foreach ($listCategories as $value) {
                    extract($value);
                    $link = 'index.php?url=danh-muc-san-pham&id=' .$category_id;
                ?>
                <div class="col-lg-2 col-md-3 col-sm-6 text-center p-1 cate-gory">
                    <a href="<?=$link?>"><img style="width: 50%;" src="upload/<?=$image?>" alt=""></a>
                    <div class="mt-2">
                        <a class="cate-name text-dark" href="<?=$link?>"><?=$name?></a>
                    </div>
                </div>

                <?php
                }
                ?>


            </div>
        </section>
        <!-- CATE END-->


        <style>
        .flash-sale-section {
            background: linear-gradient(180deg, #fff 0%, #ffe8e8 100%);
            padding: 20px 0;
            margin: 30px 0;
        }

        .flash-sale-banner {
            position: relative;
            background: linear-gradient(135deg, #ff4444 0%, #cc0000 100%);
            border-radius: 20px;
            padding: 0;
            margin-bottom: 30px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(255, 68, 68, 0.3);
        }

        .flash-sale-banner-img {
            width: 100%;
            height: auto;
            display: block;
            position: relative;
            z-index: 1;
        }

        .flash-sale-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: absolute;
            bottom: 15px;
            left: 30px;
            right: 30px;
            z-index: 2;
        }

        .flash-sale-timer {
            display: flex;
            align-items: center;
            gap: 15px;
            background: #fee2e2;
            padding: 15px 25px;
            border-radius: 50px;
            backdrop-filter: blur(10px);
        }

        .timer-label {
            text-align: center;
            color: red;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .timer-status {
            display: flex;
            align-items: center;
            gap: 8px;
            color: white;
            font-size: 13px;
        }

        .status-dot {
            width: 10px;
            height: 10px;
            background: #00ff00;
            border-radius: 50%;
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
                transform: scale(1);
            }

            50% {
                opacity: 0.5;
                transform: scale(1.2);
            }
        }

        .timer-countdown {
            display: flex;
            gap: 8px;
        }

        .timer-box {
            background: white;
            color: #ff4444;
            padding: 6px 10px;
            border-radius: 8px;
            font-weight: 900;
            font-size: 16px;
            min-width: 40px;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .timer-separator {
            color: red;
            font-size: 16px;
            font-weight: bold;
            margin: 4px;
        }

        .timer-next {
            color: white;
            font-size: 12px;
            margin-top: 5px;
        }

        /* Product Grid */
        .flash-sale-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .flash-product-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            position: relative;
        }

        .flash-product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }

        .flash-product-image {
            position: relative;
            padding-top: 100%;
            overflow: hidden;
            background: #f5f5f5;
        }

        .flash-product-image img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .flash-product-card:hover .flash-product-image img {
            transform: scale(1.1);
        }

        .flash-discount-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: linear-gradient(135deg, #ff4444 0%, #cc0000 100%);
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-weight: 900;
            font-size: 14px;
            box-shadow: 0 4px 10px rgba(255, 68, 68, 0.4);
            z-index: 2;
        }

        .flash-stock-label {
            position: absolute;
            top: 10px;
            left: 10px;
            background: rgba(255, 68, 68, 0.9);
            color: white;
            padding: 4px 10px;
            border-radius: 15px;
            font-size: 11px;
            font-weight: 600;
            z-index: 2;
        }

        .flash-product-actions {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            display: flex;
            gap: 10px;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .flash-product-card:hover .flash-product-actions {
            opacity: 1;
        }

        .flash-action-btn {
            width: 40px;
            height: 40px;
            background: white;
            border: none;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            font-size: 14px;
        }

        .flash-action-btn:hover {
            background: #ff4444;
            color: white;
            transform: scale(1.1);
        }

        .flash-product-info {
            padding: 15px;
        }

        .flash-product-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 10px;
        }

        .flash-tag {
            font-size: 10px;
            padding: 3px 8px;
            border-radius: 10px;
            background: #f0f0f0;
            color: #666;
        }

        .flash-product-name {
            font-size: 12px;
            font-weight: 600;
            color: #333;
            /* margin-bottom: 8px; */
            height: 40px;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            line-height: 1.4;
        }

        .flash-product-specs {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 10px;
        }

        .flash-spec {
            display: flex;
            align-items: center;
            gap: 4px;
            font-size: 11px;
            color: #666;
        }

        .flash-spec-icon {
            width: 14px;
            height: 14px;
        }

        .flash-product-price {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
        }

        .flash-current-price {
            font-size: 15px;
            font-weight: 900;
            color: #ff4444;
        }

        .flash-original-price {
            font-size: 13px;
            color: #999;
            text-decoration: line-through;
        }

        .flash-product-rating {
            display: flex;
            align-items: center;
            gap: 3px;
            color: #ffa500;
            font-size: 12px;
        }

        .flash-cta-btn {
            width: 100%;
            background: linear-gradient(135deg, #ff4444 0%, #cc0000 100%);
            color: white;
            border: none;
            padding: 10px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 8px;
        }

        .flash-cta-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 68, 68, 0.4);
        }

        .flash-view-all {
            text-align: center;
            margin-top: 30px;
        }

        .flash-view-all-btn {
            display: inline-block;
            padding: 12px 40px;
            background: white;
            color: #ff4444;
            border: 2px solid #ff4444;
            border-radius: 50px;
            font-weight: 700;
            font-size: 14px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .flash-view-all-btn:hover {
            background: #ff4444;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(255, 68, 68, 0.3);
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .flash-sale-grid {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        @media (max-width: 992px) {
            .flash-sale-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 768px) {
            .flash-sale-header {
                flex-direction: column;
                gap: 15px;
                position: relative;
                left: 0;
                right: 0;
                padding: 15px;
                background: rgba(0, 0, 0, 0.5);
            }

            .flash-sale-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }

            .timer-box {
                padding: 5px 8px;
                font-size: 14px;
                min-width: 35px;
            }

            .timer-label {
                font-size: 11px;
            }

            .timer-status {
                font-size: 11px;
            }
        }
        </style>

        <div class="flash-sale-section">
            <div class="container">
                <!-- Banner Header -->
                <div class="flash-sale-banner">
                    <img src="upload/banner/gio-vang.png" alt="Giờ Vàng Giá Cực Sốc" class="flash-sale-banner-img">

                    <div class="flash-sale-header">
                        <div class="timer-label">
                            <!-- <div class="timer-status">
                                <span class="status-dot"></span>
                                <span>Đang diễn ra 08/11</span>
                            </div>
                            <div class="timer-next">Sắp diễn ra 09/11</div> -->
                        </div>

                        <div class="flash-sale-timer">
                            <div>
                                <div class="timer-label">Kết thúc trong</div>
                                <div class="timer-countdown">
                                    <span class="timer-box" id="hours">02</span>
                                    <span class="timer-separator">:</span>
                                    <span class="timer-box" id="minutes">59</span>
                                    <span class="timer-separator">:</span>
                                    <span class="timer-box" id="seconds">15</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Products Grid -->
                <div class="flash-sale-grid">
                    <?php foreach ($listProducts as $product) {
                    extract($product);
                    $discount_percentage = $ProductModel->discount_percentage($price, $sale_price);
                ?>
                    <div class="flash-product-card">
                        <div class="flash-product-image">
                            <img src="upload/<?=$image?>" alt="<?=$name?>">
                            <span class="flash-discount-badge">-<?=$discount_percentage?></span>
                            <span class="flash-stock-label">Còn 10/10 suất</span>

                            <div class="flash-product-actions">
                                <button
                                    onclick="window.location.href='index.php?url=chitietsanpham&id_sp=<?=$product_id?>&id_dm=<?=$category_id?>'"
                                    class="flash-action-btn" title="Xem nhanh">
                                    <span class="icon_search_alt"></span>
                                </button>

                                <?php if(isset($_SESSION['user'])) {?>
                                <form action="index.php?url=gio-hang" method="post" style="display:inline;">
                                    <input value="<?=$product_id?>" type="hidden" name="product_id">
                                    <input value="<?=$_SESSION['user']['id']?>" type="hidden" name="user_id">
                                    <input value="<?=$name?>" type="hidden" name="name">
                                    <input value="<?=$image?>" type="hidden" name="image">
                                    <input value="<?=$sale_price?>" type="hidden" name="price">
                                    <input value="1" type="hidden" name="product_quantity">
                                    <button type="submit" name="add_to_cart" class="flash-action-btn" title="Thêm vào giỏ">
                                        <span class="icon_bag_alt"></span>
                                    </button>
                                </form>
                                <?php }else{?>
                                <button class="flash-action-btn"
                                    onclick="alert('Vui lòng đăng nhập để thực hiện chức năng');" title="Thêm vào giỏ">
                                    <span class="icon_bag_alt"></span>
                                </button>
                                <?php }?>
                            </div>
                        </div>

                        <div class="flash-product-info">
                            <div class="flash-product-tags">
                                <!-- Tags would go here based on product category/features -->
                            </div>

                            <h3 class="flash-product-name">
                                <a href="chitietsanpham&id_sp=<?=$product_id?>&id_dm=<?=$category_id?>"><?=$name?></a>
                            </h3>

                            <div class="flash-product-specs">
                                <!-- Specs would be dynamically populated based on product type -->
                            </div>

                            <div class="flash-product-price">
                                <span class="flash-current-price"><?=number_format($sale_price)?>₫</span>
                                <span class="flash-original-price"><?=number_format($price)?>₫</span>
                            </div>

                            <div class="flash-product-rating">
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                            </div>

                            <button
                                onclick="window.location.href='index.php?url=chitietsanpham&id_sp=<?=$product_id?>&id_dm=<?=$category_id?>'"
                                class="flash-cta-btn">Mua giá sốc</button>
                        </div>
                    </div>
                    <?php } ?>
                </div>

                <!-- View All Button -->
                <div class="flash-view-all">
                    <a href="index.php?url=cua-hang" class="flash-view-all-btn">Xem tất cả</a>
                </div>
            </div>
        </div>

        <script>
        // Countdown Timer
        function updateTimer() {
            const now = new Date();
            const endTime = new Date();
            endTime.setHours(21, 0, 0, 0); // 21:00 (9 PM)

            // If current time is past 21:00, set end time to next day
            if (now > endTime) {
                endTime.setDate(endTime.getDate() + 1);
            }

            const diff = endTime - now;

            const hours = Math.floor(diff / (1000 * 60 * 60));
            const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((diff % (1000 * 60)) / 1000);

            document.getElementById('hours').textContent = String(hours).padStart(2, '0');
            document.getElementById('minutes').textContent = String(minutes).padStart(2, '0');
            document.getElementById('seconds').textContent = String(seconds).padStart(2, '0');
        }

        // Update timer every second
        setInterval(updateTimer, 1000);
        updateTimer();
        </script>






        <div class="container" style="background-color: #ffffff; border-radius: 10px;">

            <div class="row pt-3">
                <div class="col-lg-4 col-md-4">
                    <div class="section-title">
                        <h4>Sản phẩm mới</h4>
                    </div>
                </div>

            </div>
            <div class="row property__gallery">
                <?php foreach ($listProducts as $product) {
                    extract($product);

                    $discount_percentage = $ProductModel->discount_percentage($price, $sale_price);
                ?>
                <div class="col-lg-3 col-md-4 col-sm-6 mix sach-1">
                    <div class="product__item sale">
                        <div class="product__item__pic set-bg" data-setbg="upload/<?=$image?>">
                            <!-- <div class="label sale">Sale</div> -->
                            <div class="label_right sale">-<?=$discount_percentage?></div>
                            <ul class="product__hover">
                                <li><a href="upload/<?=$image?>" class="image-popup"><span class="arrow_expand"></span></a>
                                </li>
                                <li>
                                    <a href="index.php?url=chitietsanpham&id_sp=<?=$product_id?>&id_dm=<?=$category_id?>">
                                        <span class="icon_search_alt"></span>
                                    </a>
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
                                        <input value="<?=$image?>" type="hidden" name="image">

                                        <button type="submit" name="add_to_cart" id="toastr-success-top-right">
                                            <a href="#"><span class="icon_bag_alt"></span></a>
                                        </button>
                                    </form>
                                    <?php }else{?>
                                    <button type="submit" onclick="alert('Vui lòng dăng nhập để thực hiện chức năng');"
                                        name="add_to_cart" id="toastr-success-top-right">
                                        <a href="dang-nhap"><span class="icon_bag_alt"></span></a>
                                    </button>
                                    <?php }?>
                                </li>

                            </ul>

                        </div>
                        <div class="product__item__text">
                            <h6 class="text-truncate-1"><a
                                    href="chitietsanpham&id_sp=<?=$product_id?>&id_dm=<?=$category_id?>"><?=$name?></a></h6>
                            <div class="rating">
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                            </div>
                            <div class="product__price"><?=number_format($sale_price) ."₫"?>
                                <span><?=number_format($price)."đ"?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <?php 
                } 
                ?>



                <div class="col-lg-12 text-center mb-4">
                    <a href="index.php?url=cua-hang" class="btn btn-outline-primary">Xem tất cả</a>
                </div>
            </div>

        </div>


        <section class="mt-4">
            <div class="container">
                <div class="row" style="margin-left: -30px; margin-right: -30px;">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 mb-3">
                        <img src="upload/banner/banner-fpt-3.png" alt="Banner 1" class="img-fluid"
                            style="border-radius: 10px;">
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 mb-3">
                        <img src="upload/banner/banner-fpt-1.png" alt="Banner 2" class="img-fluid"
                            style="border-radius: 10px;">
                    </div>
                </div>
            </div>
        </section>





        <div class="container mt-3" style="background-color: #ffffff; border-radius: 10px;">

            <div class="row pt-3">
                <div class="col-lg-4 col-md-4">
                    <div class="section-title">
                        <h4>Sản phẩm bán chạy</h4>
                    </div>
                </div>

            </div>
            <div class="row property__gallery">
                <?php foreach ($listProductBanChay as $product) {
                    extract($product);

                    $discount_percentage = $ProductModel->discount_percentage($price, $sale_price);
                ?>
                <div class="col-lg-3 col-md-4 col-sm-6 mix sach-1">
                    <div class="product__item sale">
                        <div class="product__item__pic set-bg" data-setbg="upload/<?=$image?>">
                            <!-- <div class="label sale">Sale</div> -->
                            <div class="label_right sale">-<?=$discount_percentage?></div>
                            <ul class="product__hover">
                                <li><a href="upload/<?=$image?>" class="image-popup"><span class="arrow_expand"></span></a>
                                </li>
                                <li>
                                    <a href="index.php?url=chitietsanpham&id_sp=<?=$product_id?>&id_dm=<?=$category_id?>">
                                        <span class="icon_search_alt"></span>
                                    </a>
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
                                        <input value="<?=$image?>" type="hidden" name="image">

                                        <button type="submit" name="add_to_cart" id="toastr-success-top-right">
                                            <a href="#"><span class="icon_bag_alt"></span></a>
                                        </button>
                                    </form>
                                    <?php }else{?>
                                    <button type="submit" onclick="alert('Vui lòng dăng nhập để thực hiện chức năng');"
                                        name="add_to_cart" id="toastr-success-top-right">
                                        <a href="dang-nhap"><span class="icon_bag_alt"></span></a>
                                    </button>
                                    <?php }?>
                                </li>

                            </ul>

                        </div>
                        <div class="product__item__text">
                            <h6 class="text-truncate-1"><a
                                    href="chitietsanpham&id_sp=<?=$product_id?>&id_dm=<?=$category_id?>"><?=$name?></a></h6>
                            <div class="rating">
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                            </div>
                            <div class="product__price"><?=number_format($sale_price) ."₫"?>
                                <span><?=number_format($price)."đ"?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <?php 
                } 
                ?>



                <div class="col-lg-12 text-center mb-4">
                    <a href="index.php?url=cua-hang" class="btn btn-outline-primary">Xem tất cả</a>
                </div>
            </div>

        </div>




    </section>


    <section class="mt-5">
        <div class="container">
            <div class="row">
                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 mb-3">
                    <img src="upload/banner/banner-fpt-2.png" alt="Banner 1" class="img-fluid">
                </div>
                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 mb-3">
                    <img src="upload/banner/banner-fpt-1.png" alt="Banner 2" class="img-fluid">
                </div>
            </div>
        </div>
    </section>




    <!-- Trend Section Begin -->
    <section class="trend spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="trend__content">
                        <div class="section-title">
                            <h4>Xu hướng</h4>
                        </div>
                        <?php
                            foreach ($product_limit_3 as $value) {
                                extract($value);
                            
                        ?>
                        <div class="trend__item">
                            <div class="trend__item__pic">
                                <a href="chitietsanpham&id_sp=<?=$product_id?>&id_dm=<?=$category_id?>"><img
                                        src="upload/<?=$image?>" style="width: 90px;" alt=""></a>
                            </div>
                            <div class="trend__item__text">
                                <h6>
                                    <a href="chitietsanpham&id_sp=<?=$product_id?>&id_dm=<?=$category_id?>"
                                        class="text-dark"><?=$name?></a>
                                </h6>
                                <div class="rating">
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                </div>
                                <div class="product__price"><?=number_format($sale_price)?>₫</div>
                            </div>
                        </div>
                        <?php
                            }
                        ?>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="trend__content">
                        <div class="section-title">
                            <h4>BÁN CHẠY</h4>
                        </div>
                        <?php
                            foreach ($product_order_by as $value) {
                                extract($value);
                            
                        ?>
                        <div class="trend__item">
                            <div class="trend__item__pic">
                                <a href="chitietsanpham&id_sp=<?=$product_id?>&id_dm=<?=$category_id?>"><img
                                        src="upload/<?=$image?>" style="width: 90px;" alt=""></a>
                            </div>
                            <div class="trend__item__text">
                                <h6>
                                    <a href="chitietsanpham&id_sp=<?=$product_id?>&id_dm=<?=$category_id?>"
                                        class="text-dark"><?=$name?></a>
                                </h6>
                                <div class="rating">
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                </div>
                                <div class="product__price"><?=number_format($sale_price)?>₫</div>
                            </div>
                        </div>
                        <?php
                            }
                        ?>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="trend__content">
                        <div class="section-title">
                            <h4>Hot sale</h4>
                        </div>
                        <?php
                            foreach ($product_random as $value) {
                                extract($value);
                            
                        ?>
                        <div class="trend__item">
                            <div class="trend__item__pic">
                                <a href="chitietsanpham&id_sp=<?=$product_id?>&id_dm=<?=$category_id?>"><img
                                        src="upload/<?=$image?>" style="width: 90px;" alt=""></a>
                            </div>
                            <div class="trend__item__text">
                                <h6>
                                    <a href="chitietsanpham&id_sp=<?=$product_id?>&id_dm=<?=$category_id?>"
                                        class="text-dark"><?=$name?></a>
                                </h6>
                                <div class="rating">
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                </div>
                                <div class="product__price"><?=number_format($sale_price)?>₫</div>
                            </div>
                        </div>
                        <?php
                            }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Trend Section End -->

    <!-- Discount Section Begin -->
    <section class="discount">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 p-0">
                    <div class="discount__pic">
                        <img src="upload/banner/giam-gia.jpg" alt="Hình ảnh">
                    </div>
                </div>
                <div class="col-lg-6 p-0">
                    <div class="discount__text">
                        <div class="discount__text__title">
                            <span>Khuyến mãi sốc</span>
                            <h2 style="color: red;">12 - 12</h2>
                            <h5 style="color: red;"><span style="font-weight: bold;">Sale</span> 20%</h5>
                        </div>
                        <div class="discount__countdown" id="countdown-time">
                            <div class="countdown__item">
                                <span>52</span>
                                <p>Ngày</p>
                            </div>
                            <div class="countdown__item">
                                <span>18</span>
                                <p>Giờ</p>
                            </div>
                            <div class="countdown__item">
                                <span>46</span>
                                <p>Phút</p>
                            </div>
                            <div class="countdown__item">
                                <span>05</span>
                                <p>Giây</p>
                            </div>
                        </div>
                        <a href="cua-hang">Mua ngay</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Discount Section End -->

    <!-- Services Section Begin -->
    <section class="services spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="services__item">
                        <i class="fa fa-car"></i>
                        <h6>Miễn phí vận chuyển</h6>
                        <p>Đơn hàng trên 1.000.000đ</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="services__item">
                        <i class="fa fa-money"></i>
                        <h6>Đảm bảo hoàn tiền</h6>
                        <p>Nếu sản phẩm có vấn đề</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="services__item">
                        <i class="fa fa-support"></i>
                        <h6>Hỗ trợ trực tuyến 24/7</h6>
                        <p>Hỗ trợ chuyên dụng</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="services__item">
                        <i class="fa fa-headphones"></i>
                        <h6>Thanh toán an toàn</h6>
                        <p>Thanh toán an toàn 100%</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Services Section End -->