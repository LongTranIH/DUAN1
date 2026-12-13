<?php
    class ProductModel {
        public function select_products_limit($limit) {
           $sql = "SELECT * FROM products WHERE status = 1 ORDER BY product_id DESC LIMIT $limit";

           return pdo_query($sql);
        }

        public function select_products_limit_banchay($limit) {
           $sql = "SELECT * FROM products WHERE status = 1 ORDER BY product_id ASC LIMIT $limit";

           return pdo_query($sql);
        }

        public function select_products_limit_random($limit) {
            // Sanitize limit parameter
            $limit = (int)$limit; // Cast to integer to prevent SQL injection
            
            // Validate limit is positive
            if ($limit <= 0) {
                $limit = 10; // Default value
            }
            
            // Use RAND() for actual random ordering
            $sql = "SELECT * FROM products WHERE status = 1 ORDER BY RAND() LIMIT $limit";
            
            return pdo_query($sql);
        }

        public function select_products_by_id($id) {
            $sql = "SELECT * FROM products WHERE product_id = ?";
 
            return pdo_query_one($sql, $id);
        }

        public function select_products_order_by($limit, $order_by) {
            $sql = "SELECT * FROM products WHERE status = 1 ORDER BY product_id $order_by LIMIT $limit";
 
            return pdo_query($sql);
        }

        public function select_cate_in_product($product_id) {
            $sql = "SELECT category_id FROM products WHERE product_id = ?";
 
            return pdo_query_one($sql, $product_id);
        }

        public function select_products_similar($id) {
            $sql = "SELECT * FROM products WHERE category_id = ? ORDER BY product_id LIMIT 4";
 
            return pdo_query($sql, $id);
        }

        // public function getProductsSuggestedByPrice($id) {
        //     // Lấy thông tin sản phẩm gốc
        //     $product = pdo_query_one("SELECT * FROM products WHERE product_id = ?", $id);

        //     if (!$product) {
        //         return [];
        //     }

        //     $price = $product['price'];
        //     $minPrice = $price - 2000000; // 2 triệu thấp hơn
        //     $maxPrice = $price + 5000000; // 5 triệu cao hơn

        //     $sql = "SELECT * 
        //             FROM products 
        //             WHERE category_id = ? 
        //             AND product_id != ? 
        //             AND price BETWEEN ? AND ? 
        //             ORDER BY product_id DESC";

        //     return pdo_query($sql, $product['category_id'], $id, $minPrice, $maxPrice);
        // }

        public function getProductsSuggestedByPrice($id) {
            // Lấy thông tin sản phẩm gốc
            $product = pdo_query_one("SELECT * FROM products WHERE product_id = ?", $id);

            if (!$product) {
                return [];
            }

            $price = $product['price'];
            $minPrice = $price * 0.9;  // 10% thấp hơn
            $maxPrice = $price * 1.1;  // 10% cao hơn

            $sql = "SELECT * 
                    FROM products 
                    WHERE product_id != ? 
                    AND price BETWEEN ? AND ? 
                    ORDER BY product_id DESC
                    LIMIT 8";

            return pdo_query($sql, $id, $minPrice, $maxPrice);
        }

        public function search_products($query) {
            $sql = "SELECT * FROM products WHERE name LIKE '%$query%' AND status = 1";
 
            return pdo_query($sql);
        }

        public function search_products_by_price($from_price, $to_price) {
            $sql = "SELECT * FROM products WHERE sale_price BETWEEN '$from_price' AND '$to_price' AND status = 1";
 
            return pdo_query($sql);
        }

        public function get_min_max_prices() {
            $sql = "SELECT MIN(sale_price) AS min_price, MAX(sale_price) AS max_price FROM products WHERE status = 1";
        
            return pdo_query_one($sql);
        }

        public function select_all_products() {
            $sql = "SELECT * FROM products WHERE status = 1 ORDER BY product_id DESC";

            return pdo_query($sql);
        }

        public function select_products_by_cate($category_id) {
            $sql = "SELECT * FROM products WHERE category_id = ? AND status = 1";
 
            return pdo_query($sql, $category_id);
        }

        function select_list_products($page, $perPage) {
            // Tính toán vị trí bắt đầu của kết quả trên trang hiện tại
            $start = ($page - 1) * $perPage;
        
            // Bắt đầu câu truy vấn SQL
            $sql = "SELECT * FROM products WHERE 1 AND status = 1";
            
        
            // Sắp xếp theo id giảm dần
            $sql .= " AND status = 1 ORDER BY product_id DESC";
        
            // Thêm phần phân trang
            $sql .= " LIMIT " . $start . ", " . $perPage;
        
            return pdo_query($sql);
        }

        // Đếm sản phẩm
        public function count_products() {
            $sql = "SELECT product_id FROM products";

            return pdo_query($sql);
        }
        

        public function discount_percentage($price, $sale_price) {
            $discount_percentage = ($price - $sale_price) / $price * 100;

            $round__percentage = round($discount_percentage, 0)."%";
            return $round__percentage;
        }

        public function formatted_price($price) {
            $format = number_format($price, 0, ',', '.') . 'đ';
            return $format;
        }

        public function update_views($product_id ) {
            $sql = "UPDATE products SET views = views + 1 WHERE product_id  = ?";
            pdo_execute($sql, $product_id );
            
        }

        public function update_quantity_product($product_id, $quantity) {
            $sql = "UPDATE products SET quantity = quantity - ? WHERE product_id  = ?";
            pdo_execute($sql, $quantity , $product_id );
        }

        public function update_sell_quantity_product($product_id, $quantity) {
            $sql = "UPDATE products SET sell_quantity = sell_quantity + ? WHERE product_id  = ?";
            pdo_execute($sql, $quantity , $product_id );
        }

        
         // THÊM MỚI: Tính histogram màu của ảnh
        // THÊM MỚI: Tính histogram màu của ảnh
        private function getImageHistogram($imagePath) {
            if (!file_exists($imagePath)) {
                return false;
            }

            $imageInfo = getimagesize($imagePath);
            if (!$imageInfo) {
                return false;
            }

            // Tạo image resource dựa vào loại file
            switch ($imageInfo[2]) {
                case IMAGETYPE_JPEG:
                    $image = imagecreatefromjpeg($imagePath);
                    break;
                case IMAGETYPE_PNG:
                    $image = imagecreatefrompng($imagePath);
                    break;
                case IMAGETYPE_GIF:
                    $image = imagecreatefromgif($imagePath);
                    break;
                case IMAGETYPE_WEBP:
                    $image = imagecreatefromwebp($imagePath);
                    break;
                default:
                    return false;
            }

            if (!$image) {
                return false;
            }

            // Resize ảnh để tăng tốc độ xử lý
            $width = imagesx($image);
            $height = imagesy($image);
            $newWidth = 100;
            $newHeight = (int)(($height / $width) * $newWidth);
            
            $resized = imagecreatetruecolor($newWidth, $newHeight);
            imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

            // Tính histogram cho 3 kênh màu (R, G, B)
            $histogram = [
                'red' => array_fill(0, 16, 0),
                'green' => array_fill(0, 16, 0),
                'blue' => array_fill(0, 16, 0)
            ];

            for ($x = 0; $x < $newWidth; $x++) {
                for ($y = 0; $y < $newHeight; $y++) {
                    $rgb = imagecolorat($resized, $x, $y);
                    $r = ($rgb >> 16) & 0xFF;
                    $g = ($rgb >> 8) & 0xFF;
                    $b = $rgb & 0xFF;

                    // Chia thành 16 bins (0-15, 16-31, ..., 240-255)
                    $histogram['red'][floor($r / 16)]++;
                    $histogram['green'][floor($g / 16)]++;
                    $histogram['blue'][floor($b / 16)]++;
                }
            }

            imagedestroy($image);
            imagedestroy($resized);

            // Normalize histogram
            $totalPixels = $newWidth * $newHeight;
            foreach ($histogram as $channel => $bins) {
                for ($i = 0; $i < 16; $i++) {
                    $histogram[$channel][$i] = $histogram[$channel][$i] / $totalPixels;
                }
            }

            return $histogram;
        }

        // THÊM MỚI: So sánh 2 histogram bằng phương pháp Chi-Square
        private function compareHistograms($hist1, $hist2) {
            if (!$hist1 || !$hist2) {
                return PHP_INT_MAX;
            }

            $distance = 0;
            
            foreach (['red', 'green', 'blue'] as $channel) {
                for ($i = 0; $i < 16; $i++) {
                    $sum = $hist1[$channel][$i] + $hist2[$channel][$i];
                    if ($sum > 0) {
                        $diff = $hist1[$channel][$i] - $hist2[$channel][$i];
                        $distance += ($diff * $diff) / $sum;
                    }
                }
            }

            return $distance;
        }

        // THÊM MỚI: Tìm kiếm sản phẩm theo hình ảnh tương tự
        public function search_products_by_image($uploadedImagePath, $limit = 20, $threshold = 0.5) {
            // Lấy histogram của ảnh upload
            $uploadedHistogram = $this->getImageHistogram($uploadedImagePath);
            
            if (!$uploadedHistogram) {
                return [];
            }

            // Lấy tất cả sản phẩm
            $sql = "SELECT * FROM products WHERE status = 1";
            $allProducts = pdo_query($sql);

            if (!$allProducts) {
                return [];
            }

            // Tính độ tương đồng cho từng sản phẩm
            $productsWithSimilarity = [];
            
            foreach ($allProducts as $product) {
                $productImagePath = 'upload/' . $product['image'];
                $productHistogram = $this->getImageHistogram($productImagePath);
                
                if ($productHistogram) {
                    $distance = $this->compareHistograms($uploadedHistogram, $productHistogram);
                    
                    // CHỈ THÊM SẢN PHẨM NẾU ĐỘ TƯƠNG ĐỒNG ĐỦ CAO
                    // Distance nhỏ = giống nhau, chỉ lấy những sản phẩm có distance < threshold
                    if ($distance < $threshold) {
                        $product['similarity_score'] = $distance;
                        // Tính % tương đồng để hiển thị (0-100%)
                        $product['similarity_percentage'] = max(0, (1 - $distance) * 100);
                        $productsWithSimilarity[] = $product;
                    }
                }
            }

            // Nếu không có sản phẩm nào đủ tương đồng, trả về mảng rỗng
            if (empty($productsWithSimilarity)) {
                return [];
            }

            // Sắp xếp theo độ tương đồng (distance nhỏ = giống nhau hơn)
            usort($productsWithSimilarity, function($a, $b) {
                return $a['similarity_score'] <=> $b['similarity_score'];
            });

            // Trả về top sản phẩm giống nhất
            return array_slice($productsWithSimilarity, 0, $limit);
        }

    }

    $ProductModel = new ProductModel();

    
?>