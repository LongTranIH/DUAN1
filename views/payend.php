
<style>
    .payment-success-container {
        min-height: 70vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 30px 15px;
        background: #f5f7fa;
        font-family: Arial, sans-serif;
    }

    .payment-success-card {
        width: 100%;
        max-width: 500px;
        padding: 40px 25px;
        background: white;
        border-radius: 16px;
        text-align: center;
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    }

    .success-icon {
        width: 85px;
        height: 85px;
        line-height: 85px;
        margin: 0 auto 20px;
        border-radius: 50%;
        background: #d1fae5;
        color: #059669;
        font-size: 55px;
        font-weight: bold;
    }

    .payment-success-card h2 {
        color: #059669;
        font-size: 25px;
        margin-bottom: 15px;
    }

    .payment-success-card p {
        color: #6b7280;
        font-size: 15px;
        line-height: 1.6;
    }

    .btn-home {
        display: inline-block;
        margin-top: 20px;
        padding: 13px 25px;
        background: #059669;
        color: white;
        text-decoration: none;
        border-radius: 8px;
        font-weight: bold;
        transition: 0.3s;
    }

    .btn-home:hover {
        background: #047857;
        color: white;
    }
</style>

<div class="payment-success-container">
    <div class="payment-success-card">

        <div class="success-icon">
            ✓
        </div>

        <h2>THANH TOÁN THÀNH CÔNG!</h2>

        <p>
            Cảm ơn bạn đã mua hàng tại SiPhone.
            Đơn hàng của bạn đã được ghi nhận.
        </p>

        <p>
            SiPhone xin cảm ơn và chúc bạn có trải nghiệm mua sắm vui vẻ!
        </p>

        <a href="index.php?url=trang-chu" class="btn-home">
            Tiếp tục mua sắm
        </a>

    </div>
</div>
