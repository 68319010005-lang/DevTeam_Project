<?php
require_once 'db.php';
$message = '';
$msg_type = '';

date_default_timezone_set('Asia/Bangkok');
$default_datetime = date('Y-m-d\TH:i');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $citizen_id = str_replace('-', '', trim($_POST['citizen_id'] ?? ''));
    $std_title = trim($_POST['std_title'] ?? '');
    $std_fullname = trim($_POST['std_fullname'] ?? '');
    $std_level = trim($_POST['std_level'] ?? '');
    $std_major = trim($_POST['std_major'] ?? '');
    $std_date_raw = trim($_POST['std_date'] ?? '');

    if ($std_date_raw !== '') {
        $std_date = str_replace('T', ' ', $std_date_raw) . ':00';
    } else {
        $std_date = date('Y-m-d H:i:s');
    }

    if ($citizen_id === '' || $std_title === '' || $std_fullname === '' || $std_level === '' || $std_major === '') {
        $message = 'กรุณากรอกข้อมูลให้ครบทุกช่อง';
        $msg_type = 'alert-error';
    } elseif (!preg_match('/^[0-9]{13}$/', $citizen_id)) {
        $message = 'เลขประจำตัวประชาชนต้องเป็นตัวเลข 13 หลัก';
        $msg_type = 'alert-error';
    } else {
        $stmt = $conn->prepare("INSERT INTO student (citizen_id, std_title, std_fullname, std_level, std_major, std_date) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("ssssss", $citizen_id, $std_title, $std_fullname, $std_level, $std_major, $std_date);
            if ($stmt->execute()) {
                $message = 'บันทึกข้อมูลการสมัครเรียบร้อยแล้ว';
                $msg_type = 'alert-success';
            } else {
                $message = 'เกิดข้อผิดพลาดในการบันทึก: ' . $stmt->error;
                $msg_type = 'alert-error';
            }
            $stmt->close();
        } else {
            $message = 'เกิดข้อผิดพลาดในการเตรียมคำสั่ง SQL: ' . $conn->error;
            $msg_type = 'alert-error';
        }
    }
}

include 'header.php';
?>

<style>
    .form-card {
        max-width: 720px;
        margin: 30px auto;
        background-color: #ffffff;
        padding: 28px 36px;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
    }
    .form-card h2 {
        text-align: center;
        color: #1f2937;
        font-size: 22px;
        border-bottom: none;
        margin: 0 0 22px 0;
        padding: 0;
    }
    .form-group {
        margin-bottom: 18px;
    }
    .form-group label {
        display: block;
        font-weight: bold;
        font-size: 14px;
        color: #374151;
        margin-bottom: 6px;
    }
    .form-group input[type="text"],
    .form-group input[type="datetime-local"],
    .form-group select {
        width: 100%;
        padding: 9px 12px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 14px;
        color: #374151;
        box-sizing: border-box;
        background-color: #fff;
    }
    .form-group input::placeholder {
        color: #9ca3af;
    }
    .input-citizen {
        max-width: 240px;
    }
    .form-row {
        display: flex;
        gap: 20px;
        align-items: flex-end;
        flex-wrap: wrap;
    }
    .col-title {
        width: 120px;
    }
    .col-fullname {
        flex: 1;
        min-width: 200px;
        max-width: 260px;
    }
    .input-level {
        max-width: 260px;
    }
    .input-major {
        max-width: 210px;
    }
    .input-date {
        max-width: 210px;
    }
    .btn-submit {
        width: 100%;
        background-color: #2176a5;
        color: #ffffff;
        border: none;
        padding: 11px 20px;
        border-radius: 6px;
        font-size: 15px;
        font-weight: bold;
        cursor: pointer;
        margin-top: 8px;
        transition: background-color 0.2s;
    }
    .btn-submit:hover {
        background-color: #185c82;
    }
    .alert {
        padding: 12px 16px;
        border-radius: 6px;
        margin-bottom: 18px;
        font-size: 14px;
    }
    .alert-success {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    .alert-error {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
</style>

<div class="form-card">
    <h2>ฟอร์มสมัครเข้าเรียน</h2>

    <?php if ($message !== ''): ?>
        <div class="alert <?= $msg_type ?>"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST" action="" novalidate>
        <div class="form-group">
            <label for="citizen_id">เลขประจำตัวประชาชน (13 หลัก)</label>
            <input type="text" id="citizen_id" name="citizen_id" class="input-citizen"
                   maxlength="17" placeholder="X-XXXX-XXXXX-XX-X">
        </div>

        <div class="form-row">
            <div class="form-group col-title">
                <label for="std_title">คำนำหน้า</label>
                <select id="std_title" name="std_title">
                    <option value="">เลือก</option>
                    <option value="นาย">นาย</option>
                    <option value="นางสาว">นางสาว</option>
                    <option value="นาง">นาง</option>
                </select>
            </div>

            <div class="form-group col-fullname">
                <label for="std_fullname">ชื่อ-นามสกุล</label>
                <input type="text" id="std_fullname" name="std_fullname"
                       maxlength="50" placeholder="กรุณาระบุชื่อ-สกุล">
            </div>
        </div>

        <div class="form-group">
            <label for="std_level">ระดับการศึกษาที่ต้องการสมัคร</label>
            <select id="std_level" name="std_level" class="input-level">
                <option value="">--กรุณาเลือกระดับการศึกษา--</option>
                <option value="ปวช.">ปวช.</option>
                <option value="ปวส.">ปวส.</option>
            </select>
        </div>

        <div class="form-group">
            <label for="std_major">สาขาวิชาที่สมัคร</label>
            <select id="std_major" name="std_major" class="input-major">
                <option value="">-- กรุณาเลือกสาขาวิชา --</option>
                <option value="เทคโนโลยีสารสนเทศ">เทคโนโลยีสารสนเทศ</option>
                <option value="เทคโนโลยีธุรกิจดิจิทัล">เทคโนโลยีธุรกิจดิจิทัล</option>
                <option value="คอมพิวเตอร์ธุรกิจ">คอมพิวเตอร์ธุรกิจ</option>
                <option value="การบัญชี">การบัญชี</option>
                <option value="การตลาด">การตลาด</option>
            </select>
        </div>

        <div class="form-group">
            <label for="std_date">วันที่สมัคร</label>
            <input type="datetime-local" id="std_date" name="std_date" class="input-date"
                   value="<?= $default_datetime ?>">
        </div>

        <button type="submit" class="btn-submit">บันทึกข้อมูลการสมัคร</button>
    </form>
</div>
</body>
</html>