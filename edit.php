<?php
require_once 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$message = '';
$msg_type = '';

// เมื่อกดบันทึกการแก้ไข
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $citizen_id = trim($_POST['citizen_id'] ?? '');
    $std_title = trim($_POST['std_title'] ?? '');
    $std_fullname = trim($_POST['std_fullname'] ?? '');
    $std_level = trim($_POST['std_level'] ?? '');
    $std_major = trim($_POST['std_major'] ?? '');

    if ($citizen_id === '' || $std_title === '' || $std_fullname === '' || $std_level === '' || $std_major === '') {
        $message = 'กรุณากรอกข้อมูลให้ครบทุกช่อง';
        $msg_type = 'alert-error';
    } else {
        $stmt = $conn->prepare("UPDATE student SET citizen_id=?, std_title=?, std_fullname=?, std_level=?, std_major=? WHERE id=?");
        $stmt->bind_param("sssssi", $citizen_id, $std_title, $std_fullname, $std_level, $std_major, $id);
        if ($stmt->execute()) {
            header("Location: list.php");
            exit;
        } else {
            $message = 'เกิดข้อผิดพลาด: ' . $stmt->error;
            $msg_type = 'alert-error';
        }
        $stmt->close();
    }
}

// ดึงข้อมูลเดิมมาแสดงในฟอร์ม
$stmt = $conn->prepare("SELECT * FROM student WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row) {
    header("Location: list.php");
    exit;
}

include 'header.php';
?>
<div class="container">
    <h2>แก้ไขข้อมูลผู้สมัคร</h2>
    <?php if ($message !== ''): ?>
        <div class="alert <?= $msg_type ?>"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <form method="POST" action="edit.php">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        <div class="form-group">
            <label for="citizen_id">เลขประจำตัวประชาชน (13 หลัก)</label>
            <input type="text" id="citizen_id" name="citizen_id" maxlength="13" required value="<?= htmlspecialchars($row['citizen_id']) ?>">
        </div>
        <div class="form-group">
            <label for="std_title">คำนำหน้า</label>
            <select id="std_title" name="std_title" required>
                <option value="นาย" <?= $row['std_title'] === 'นาย' ? 'selected' : '' ?>>นาย</option>
                <option value="นางสาว" <?= $row['std_title'] === 'นางสาว' ? 'selected' : '' ?>>นางสาว</option>
                <option value="นาง" <?= $row['std_title'] === 'นาง' ? 'selected' : '' ?>>นาง</option>
            </select>
        </div>
        <div class="form-group">
            <label for="std_fullname">ชื่อ-นามสกุล</label>
            <input type="text" id="std_fullname" name="std_fullname" maxlength="50" required value="<?= htmlspecialchars($row['std_fullname']) ?>">
        </div>
        <div class="form-group">
            <label for="std_level">ระดับชั้น</label>
            <select id="std_level" name="std_level" required>
                <option value="ปวช." <?= $row['std_level'] === 'ปวช.' ? 'selected' : '' ?>>ปวช.</option>
                <option value="ปวส." <?= $row['std_level'] === 'ปวส.' ? 'selected' : '' ?>>ปวส.</option>
            </select>
        </div>
        <div class="form-group">
            <label for="std_major">สาขาวิชา</label>
            <select id="std_major" name="std_major" required>
                <?php
                $majors = ['เทคโนโลยีสารสนเทศ', 'เทคโนโลยีธุรกิจดิจิทัล', 'คอมพิวเตอร์ธุรกิจ', 'การบัญชี', 'การตลาด'];
                foreach ($majors as $m):
                ?>
                    <option value="<?= $m ?>" <?= $row['std_major'] === $m ? 'selected' : '' ?>><?= $m ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn">บันทึกการแก้ไข</button>
        <a href="list.php" style="margin-left:10px; color:#555; text-decoration:none;">ยกเลิก</a>
    </form>
</div>
</body>
</html>