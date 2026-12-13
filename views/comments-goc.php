<?php 
    // if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["send_comment"])) {
    //     $user_id = $_POST["user_id"];
    //     $product_id = $_POST["product_id"];
    //     $content = $_POST["content"];

    //     if(isset($_GET['id_dm'])) {
    //         $catgory_id = $_GET['id_dm'];
    //     }else {
    //         $catgory_id = '';
    //     }
    //     $CommentModel->insert_comment($user_id, $product_id, $content);

    //     $link = 'index.php?url=chitietsanpham&id_sp='.$product_id.'&id_dm='.$catgory_id;
    //     Header("Location: $link");

    // }

?>


<!-- <div class="tab-pane" id="tabs-2" role="tabpanel">
    <h6>Bình luận ( <?=count($list_comments)?> )</h6>

    <div class="row">
        <?php if(count($list_comments) > 0) {?>
        <div class="col-md-6">
            <?php foreach ($list_comments as $value) {
            ?>
            <div class="media mb-4">
                <img src="upload/<?=$value['image']?>" alt="Image" class="img-fluid mr-3 mt-1" style="width: 45px;">
                <div class="media-body">
                    <h6 class="mb-2 mt-1"><?=$value['full_name']?><small> - <?=$value['date']?></small></h6>

                    <p><?=$value['content']?></p>
                </div>
            </div>
            <hr>
            <?php 
            }
            ?>
        </div>
        <?php }else{?>
        <div class="col-md-6">
            <sapn>Chưa có bình luận</sapn>
        </div>
        <?php }?>

        <div class="col-md-6">
            <?php 
            if(isset($_SESSION['user'])) {
        ?>
            <h4 class="mb-4">Để lại bình luận</h4>


            <form action="" method="post">
                <div class="form-group">
                    <label class="text-dark" for="message">Nội dung *</label>
                    <input type="hidden" name="user_id" value="<?=$_SESSION['user']['id']?>">
                    <input type="hidden" name="product_id" value="<?=$product_id?>">
                    <textarea id="message" name="content" required cols="30" rows="5" class="form-control"></textarea>
                </div>

                <div class="form-group mb-0">
                    <input type="submit" name="send_comment" value="Gửi bình luận" class="btn btn-primary px-3">
                </div>
            </form>
        </div>
        <?php 
            }else {
        ?>
        <h4 class="mb-4">Vui lòng đăng nhập để có thể bình luận</h4>
        <div class="form-group mb-0">
            <a class="btn btn-primary px-3" href="index.php?url=dang-nhap">Đăng nhập ngay</a>
        </div>
        <?php 
            }
        ?>
    </div>

</div> -->




<?php 
    // Xử lý gửi bình luận và trả lời
    if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["send_comment"])) {
        $user_id = $_POST["user_id"];
        $product_id = $_POST["product_id"];
        $content = $_POST["content"];
        $parent_id = isset($_POST["parent_id"]) ? $_POST["parent_id"] : NULL;

        if(isset($_GET['id_dm'])) {
            $catgory_id = $_GET['id_dm'];
        } else {
            $catgory_id = '';
        }
        
        // Gọi method insert với parent_id
        $CommentModel->insert_comment($user_id, $product_id, $content, $parent_id);

        $link = 'index.php?url=chitietsanpham&id_sp='.$product_id.'&id_dm='.$catgory_id;
        Header("Location: $link");
    }

    // Hàm tổ chức comments thành cấu trúc cây
    function organizeComments($comments) {
        $tree = [];
        $lookup = [];
        
        // Tạo lookup array
        foreach ($comments as $comment) {
            $comment['replies'] = [];
            $lookup[$comment['comment_id']] = $comment;
        }
        
        // Tổ chức thành cây
        foreach ($lookup as $id => $comment) {
            if ($comment['parent_id'] === null) {
                $tree[] = &$lookup[$id];
            } else {
                if (isset($lookup[$comment['parent_id']])) {
                    $lookup[$comment['parent_id']]['replies'][] = &$lookup[$id];
                }
            }
        }
        
        return $tree;
    }
    
    // Tổ chức comments thành cấu trúc cây
    $organized_comments = organizeComments($list_comments);
?>

<div class="tab-pane" id="tabs-2" role="tabpanel">
    <h6>Bình luận ( <?=count($list_comments)?> )</h6>

    <div class="row">
        <?php if(count($organized_comments) > 0) {?>
        <div class="col-md-6">
            <?php foreach ($organized_comments as $comment) { ?>

            <!-- Bình luận gốc -->
            <div class="media mb-4" id="comment-<?=$comment['comment_id']?>">
                <img src="upload/<?=$comment['image']?>" alt="Image" class="img-fluid mr-3 mt-1" style="width: 45px;">
                <div class="media-body">
                    <h6 class="mb-2 mt-1"><?=$comment['full_name']?><small> - <?=$comment['date']?></small></h6>
                    <p><?=$comment['content']?></p>

                    <?php if(isset($_SESSION['user'])) { ?>
                    <button class="btn btn-sm btn-outline-primary reply-btn mb-2"
                        data-comment-id="<?=$comment['comment_id']?>">
                        <i class="fa fa-reply"></i> Trả lời
                    </button>
                    <?php } ?>

                    <!-- Form trả lời (ẩn ban đầu) -->
                    <div class="reply-form mt-2 mb-3" id="reply-form-<?=$comment['comment_id']?>"
                        style="display: none;">
                        <?php if(isset($_SESSION['user'])) { ?>
                        <div class="card">
                            <div class="card-body p-3">
                                <form action="" method="post">
                                    <div class="form-group mb-2">
                                        <input type="hidden" name="user_id" value="<?=$_SESSION['user']['id']?>">
                                        <input type="hidden" name="product_id" value="<?=$product_id?>">
                                        <input type="hidden" name="parent_id" value="<?=$comment['comment_id']?>">
                                        <textarea name="content" required rows="3" class="form-control"
                                            placeholder="Viết trả lời cho <?=$comment['full_name']?>..."></textarea>
                                    </div>
                                    <div class="form-group mb-0">
                                        <input type="submit" name="send_comment" value="Gửi trả lời"
                                            class="btn btn-primary btn-sm">
                                        <button type="button" class="btn btn-secondary btn-sm cancel-reply">Hủy</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                </div>
            </div>

            <!-- Hiển thị các bình luận trả lời -->
            <?php if(isset($comment['replies']) && count($comment['replies']) > 0) { ?>
            <div class="replies-container ml-4 mb-3">
                <?php foreach($comment['replies'] as $reply) { ?>
                <div class="media mb-3 reply-item">
                    <img src="upload/<?=$reply['image']?>" alt="Image" class="img-fluid mr-3 mt-1" style="width: 35px;">
                    <div class="media-body">
                        <h6 class="mb-2 mt-1">
                            <?=$reply['full_name']?>
                            <small class="text-muted"> - <?=$reply['date']?></small>
                            <!-- <span class="badge badge-light badge-sm mt-1">Trả lời</span> -->
                        </h6>
                        <p class="mb-0"><?=$reply['content']?></p>
                    </div>
                </div>
                <?php } ?>
            </div>
            <?php } ?>

            <hr>
            <?php } ?>
        </div>
        <?php }else{?>
        <div class="col-md-6">
            <div class="alert alert-info">
                <i class="fa fa-info-circle"></i> Chưa có bình luận nào
            </div>
        </div>
        <?php }?>

        <!-- Form bình luận chính -->
        <div class="col-md-6">
            <?php if(isset($_SESSION['user'])) { ?>
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fa fa-comment"></i> Để lại bình luận</h5>
                </div>
                <div class="card-body">
                    <form action="" method="post">
                        <div class="form-group">
                            <label class="text-dark" for="message">Nội dung *</label>
                            <input type="hidden" name="user_id" value="<?=$_SESSION['user']['id']?>">
                            <input type="hidden" name="product_id" value="<?=$product_id?>">
                            <textarea id="message" name="content" required cols="30" rows="5" class="form-control"
                                placeholder="Chia sẻ ý kiến của bạn về sản phẩm này..."></textarea>
                        </div>
                        <div class="form-group mb-0">
                            <input type="submit" name="send_comment" value="Gửi bình luận" class="btn btn-primary px-4">
                        </div>
                    </form>
                </div>
            </div>
            <?php } else { ?>
            <div class="card">
                <div class="card-body text-center">
                    <i class="fa fa-user-circle fa-3x text-muted mb-3"></i>
                    <h5 class="mb-3">Vui lòng đăng nhập để có thể bình luận</h5>
                    <a class="btn btn-primary px-4" href="index.php?url=dang-nhap">
                        <i class="fa fa-sign-in"></i> Đăng nhập ngay
                    </a>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</div>

<script>
// JavaScript xử lý hiển thị/ẩn form trả lời
document.addEventListener('DOMContentLoaded', function() {
    // Xử lý click nút "Trả lời"
    document.querySelectorAll('.reply-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const commentId = this.getAttribute('data-comment-id');
            const replyForm = document.getElementById('reply-form-' + commentId);

            // Ẩn tất cả form trả lời khác
            document.querySelectorAll('.reply-form').forEach(function(form) {
                if (form !== replyForm) {
                    form.style.display = 'none';
                }
            });

            // Toggle hiển thị form trả lời
            if (replyForm.style.display === 'none' || replyForm.style.display === '') {
                replyForm.style.display = 'block';
                replyForm.querySelector('textarea').focus();

                // Thay đổi text nút
                this.innerHTML = '<i class="fa fa-times"></i> Hủy trả lời';
                this.classList.remove('btn-outline-primary');
                this.classList.add('btn-outline-secondary');
            } else {
                replyForm.style.display = 'none';
                this.innerHTML = '<i class="fa fa-reply"></i> Trả lời';
                this.classList.remove('btn-outline-secondary');
                this.classList.add('btn-outline-primary');
            }
        });
    });

    // Xử lý click nút "Hủy"
    document.querySelectorAll('.cancel-reply').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const replyForm = this.closest('.reply-form');
            const commentId = replyForm.id.replace('reply-form-', '');
            const replyBtn = document.querySelector('.reply-btn[data-comment-id="' + commentId +
                '"]');

            replyForm.style.display = 'none';
            replyForm.querySelector('textarea').value = '';

            // Reset nút trả lời
            replyBtn.innerHTML = '<i class="fa fa-reply"></i> Trả lời';
            replyBtn.classList.remove('btn-outline-secondary');
            replyBtn.classList.add('btn-outline-primary');
        });
    });

    // Auto-resize textarea
    document.querySelectorAll('textarea').forEach(function(textarea) {
        textarea.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
        });
    });
});
</script>

<style>
/* CSS cho giao diện trả lời */
.reply-form .card {
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
}

.replies-container {
    border-left: 3px solid #007bff;
    background: linear-gradient(to right, #f8f9fa 0%, #ffffff 100%);
    border-radius: 0 8px 8px 0;
    padding: 15px;
    margin-left: 20px;
}

.reply-item {
    background-color: white;
    border-radius: 8px;
    padding: 12px;
    border: 1px solid #e9ecef;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.reply-item:last-child {
    margin-bottom: 0 !important;
}

.reply-btn {
    font-size: 12px;
    padding: 4px 12px;
    border-radius: 20px;
    transition: all 0.3s ease;
}

.reply-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.badge-sm {
    font-size: 0.7em;
    padding: 0.25em 0.5em;
}

.card {
    border-radius: 10px;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
}

.media img {
    border-radius: 50%;
    border: 2px solid #dee2e6;
}

/* Animation cho form reply */
.reply-form {
    animation: slideDown 0.3s ease-out;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Responsive */
@media (max-width: 768px) {
    .replies-container {
        margin-left: 10px;
        padding: 10px;
    }

    .media img {
        width: 35px !important;
    }

    .reply-item .media img {
        width: 30px !important;
    }
}
</style>