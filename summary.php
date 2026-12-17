<?php
require_once 'db.php';
date_default_timezone_set('Asia/Bangkok');

// นับจำนวนผู้สมัครทั้งหมด
$total_q = $conn->query("SELECT COUNT(*) AS total FROM student");
$total = $total_q ? (int)$total_q->fetch_assoc()['total'] : 0;

// นับจำนวนระดับ ปวช.
$pvc_q = $conn->query("SELECT COUNT(*) AS cnt FROM student WHERE std_level = 'ปวช.'");
$pvc_count = $pvc_q ? (int)$pvc_q->fetch_assoc()['cnt'] : 0;

// นับจำนวนระดับ ปวส.
$pvs_q = $conn->query("SELECT COUNT(*) AS cnt FROM student WHERE std_level = 'ปวส.'");
$pvs_count = $pvs_q ? (int)$pvs_q->fetch_assoc()['cnt'] : 0;

// วันที่อัปเดตล่าสุด (รูปแบบ dd-mm-yy เช่น 17-12-26)
$latest_date = date('d-m-y');

include 'header.php';
?>

<style>
    .summary-wrapper {
        max-width: 960px;
        margin: 30px auto;
        padding: 30px 24px;
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        text-align: center;
    }
    .summary-title {
        color: #2ecc71;
        font-size: 20px;
        font-weight: bold;
        margin: 0 0 8px 0;
    }
    .summary-date {
        color: #111827;
        font-size: 14px;
        font-weight: bold;
        margin: 0 0 26px 0;
    }
    .stat-grid {
        display: flex;
        gap: 20px;
        justify-content: center;
        flex-wrap: wrap;
    }
    .stat-card {
        flex: 1;
        min-width: 220px;
        background-color: #f8f9fc;
        border-radius: 10px;
        padding: 26px 16px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
        border-top: 4px solid #ccc;
    }
    .stat-card.total {
        border-top-color: #52b73a;
    }
    .stat-card.pvc {
        border-top-color: #2980b9;
    }
    .stat-card.pvs {
        border-top-color: #f39c12;
    }
    .stat-label {
        font-size: 13px;
        font-weight: bold;
        color: #1f2937;
        margin-bottom: 10px;
    }
    .stat-number {
        font-size: 32px;
        font-weight: bold;
        color: #2176a5;
        line-height: 1.2;
        margin-bottom: 8px;
    }
    .stat-unit {
        font-size: 12px;
        color: #374151;
    }
</style>

<div class="summary-wrapper">
    <h2 class="summary-title">ระบบสรุปสถิติการสมัครเรียน</h2>
    <p class="summary-date">ข้อมูลอัปเดตล่าสุด: <?= $latest_date ?></p>

    <div class="stat-grid">
        <div class="stat-card total">
            <div class="stat-label">จำนวนผู้สมัครทั้งหมด</div>
            <div class="stat-number"><?= number_format($total) ?></div>
            <div class="stat-unit">คน</div>
        </div>

        <div class="stat-card pvc">
            <div class="stat-label">ระดับ ปวช.</div>
            <div class="stat-number"><?= number_format($pvc_count) ?></div>
            <div class="stat-unit">คน</div>
        </div>

        <div class="stat-card pvs">
            <div class="stat-label">ระดับ ปวส.</div>
            <div class="stat-number"><?= number_format($pvs_count) ?></div>
            <div class="stat-unit">คน</div>
        </div>
    </div>
</div>
</body>
</html>