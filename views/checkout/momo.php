
<?php
$orderCode    = "DH" . time();
$amount       = isset($total) ? (int)$total : 0;
$accountName  = "TRAN THANH LONG";
$transferNote = "DH " . $orderCode;

// Thông tin ngân hàng Vietcombank
$bankBin      = "970436";
$accountNo    = "9824483035";
$bankName     = "Vietcombank (Trụ sở CN Hoàng Mai)";

// Tạo mã QR VietQR
$qrUrl = "https://img.vietqr.io/image/"
       . urlencode($bankBin) . "-"
       . urlencode($accountNo) . "-compact.png"
       . "?amount=" . $amount
       . "&addInfo=" . urlencode($transferNote)
       . "&accountName=" . urlencode($accountName);
?>

<?php if ($amount > 0): ?>

<style>
    .qr-payment-screen {
        min-height: 100vh;
        width: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
        box-sizing: border-box;
        background-color: #f5f7fa;
        font-family: -apple-system, BlinkMacSystemFont,
                     "Segoe UI", Roboto, sans-serif;
    }

    .qr-payment-card {
        width: 100%;
        max-width: 380px;
        background: #ffffff;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .qr-code-box {
        width: 240px;
        height: 240px;
        display: flex;
        justify-content: center;
        align-items: center;
        margin-bottom: 20px;
        padding: 10px;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        background: #ffffff;
    }

    .qr-code-box img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        display: block;
    }

    .qr-info-list {
        width: 100%;
        border-top: 1px dashed #d1d5db;
        padding-top: 16px;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .qr-info-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
    }

    .qr-info-label {
        font-size: 13px;
        color: #6b7280;
    }

    .qr-info-value {
        font-size: 16px;
        font-weight: 700;
        color: #111827;
        word-break: break-word;
    }

    .qr-amount {
        color: #059669;
        font-size: 18px;
    }

    .qr-note {
        background: #f3f4f6;
        padding: 6px 12px;
        border-radius: 8px;
        font-family: ui-monospace, SFMono-Regular, Menlo,
                     Monaco, Consolas, monospace;
        font-size: 15px;
        color: #1f2937;
    }

    /* Nút xác nhận chuyển khoản */
    .btn-confirm-payment {
        width: 100%;
        margin-top: 20px;
        padding: 13px;
        background: #059669;
        color: #ffffff;
        border: none;
        border-radius: 10px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-confirm-payment:hover {
        background: #047857;
    }
</style>

<div class="qr-payment-screen">
    <div class="qr-payment-card">

        <!-- Mã QR -->
        <div class="qr-code-box">
            <img src="<?= htmlspecialchars($qrUrl) ?>"
                 alt="Mã QR thanh toán chuyển khoản">
        </div>

        <!-- Thông tin thanh toán -->
        <div class="qr-info-list">

            <div class="qr-info-item">
                <span class="qr-info-label">Chủ tài khoản</span>
                <span class="qr-info-value">
                    <?= htmlspecialchars($accountName) ?>
                </span>
            </div>

            <div class="qr-info-item">
                <span class="qr-info-label">Số tài khoản</span>
                <span class="qr-info-value">
                    <?= htmlspecialchars($accountNo) ?>
                </span>
            </div>

            <div class="qr-info-item">
                <span class="qr-info-label">Ngân hàng</span>
                <span class="qr-info-value">
                    <?= htmlspecialchars($bankName) ?>
                </span>
            </div>

            <div class="qr-info-item">
                <span class="qr-info-label">Số tiền</span>
                <span class="qr-info-value qr-amount">
                    <?= number_format($amount, 0, ',', '.') ?>đ
                </span>
            </div>

            <div class="qr-info-item">
                <span class="qr-info-label">Nội dung chuyển khoản</span>
                <span class="qr-info-value qr-note">
                    <?= htmlspecialchars($transferNote) ?>
                </span>
            </div>

        </div>

        <!-- Nút xác nhận chuyển khoản -->
        <button type="button"
                class="btn-confirm-payment"
                onclick="window.location.href='index.php?url=thanh-toan-thanh-cong'">
            Xác nhận chuyển khoản
        </button>

    </div>
</div>

<?php endif; ?>
