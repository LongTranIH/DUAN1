
<?php
$statistics_views = $OrderModel->get_product_views_statistics();
?>

<!-- Thống kê sản phẩm được quan tâm -->
<div class="container-fluid pt-4 px-4">
    <div class="bg-light text-center rounded p-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h6 class="mb-0">Thống kê sản phẩm được quan tâm</h6>
        </div>

        <div class="table-responsive">
            <table class="table text-start align-middle table-bordered table-hover mb-0">

                <thead>
                    <tr class="text-dark">
                        <th scope="col">#</th>
                        <th scope="col">Tên danh mục</th>
                        <th scope="col">Tên sản phẩm</th>
                        <th scope="col">Lượt xem</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $i = 0;
                    foreach ($statistics_views as $value) {
                        extract($value);
                        $i++;
                    ?>
                    <tr>
                        <td><?= $i ?></td>
                        <td style="min-width: 120px;">
                            <?= $cate_name ?>
                        </td>
                        <td style="min-width: 250px;">
                            <?= $product_name ?>
                        </td>
                        <td>
                            <?= number_format($total_views) ?>
                        </td>
                    </tr>
                    <?php } ?>

                    <?php if (empty($statistics_views)) { ?>
                    <tr>
                        <td colspan="4" class="text-center">
                            Chưa có sản phẩm nào được xem.
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>

                <!-- <tfoot>
                    <tr class="text-dark">
                        <th>#</th>
                        <th>Tên danh mục</th>
                        <th>Tên sản phẩm</th>
                        <th>Lượt xem</th>
                    </tr>
                </tfoot> -->

            </table>
        </div>
    </div>
</div>
