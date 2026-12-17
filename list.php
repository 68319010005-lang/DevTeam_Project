<?php
require_once 'db.php';

// รับค่าจากฟอร์มค้นหา
$search_by = $_GET['search_by'] ?? '';
$keyword = trim($_GET['keyword'] ?? '');

// กำหนดคอลัมน์ที่อนุญาตให้ค้นหา (ป้องกัน SQL Injection)
$allowed_columns = [
    'citizen_id'   => 'เลขประจำตัวประชาชน',
    'std_title'    => 'คำนำหน้า',
    'std_fullname' => 'ชื่อ-นามสกุล',
    'std_level'    => 'ระดับชั้น',
    'std_major'    => 'สาขาวิชา'
];

$sql = "SELECT id, citizen_id, std_title, std_fullname, std_level, std_major, std_date
        FROM student
        WHERE std_fullname != ''";

$params = [];
$types = '';

if ($keyword !== '' && array_key_exists($search_by, $allowed_columns)) {
    $sql .= " AND $search_by LIKE ?";
    $params[] = "%$keyword%";
    $types .= 's';
} elseif ($keyword !== '') {
    $sql .= " AND (citizen_id LIKE ? OR std_fullname LIKE ? OR std_major LIKE ? OR std_level LIKE ?)";
    $like = "%$keyword%";
    $params = [$like, $like, $like, $like];
    $types = 'ssss';
}

$sql .= " ORDER BY id ASC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

include 'header.php';
?>

<style>
    .container {
        max-width: 1100px;
    }
    .list-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding-bottom: 14px;
        border-bottom: 2px solid #b8d8ee;
        margin-bottom: 16px;
    }
    .list-title {
        font-size: 20px;
        font-weight: bold;
        color: #111;
        margin: 0;
    }
    .search-form {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .search-form label {
        font-weight: normal;
        margin: 0;
        font-size: 14px;
        color: #333;
    }
    .search-form select,
    .search-form input[type="text"] {
        width: auto;
        min-width: 150px;
        padding: 7px 12px;
        border: 1px solid #ced4da;
        border-radius: 6px;
        font-size: 14px;
    }
    .search-form input[type="text"] {
        min-width: 180px;
    }
    .btn-search {
        background-color: #2176a5;
        color: #fff;
        border: none;
        padding: 8px 18px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: bold;
        cursor: pointer;
    }
    .btn-search:hover {
        background-color: #185c82;
    }
    .btn-add {
        background-color: #27a745;
        color: #fff;
        text-decoration: none;
        padding: 8px 16px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: bold;
        white-space: nowrap;
    }
    .btn-add:hover {
        background-color: #218838;
    }
    .table-clean {
        width: 100%;
        border-collapse: collapse;
        margin-top: 0;
    }
    .table-clean th {
        background-color: #f8f9fa;
        color: #333;
        font-weight: bold;
        border: none;
        border-bottom: 2px solid #e9ecef;
        padding: 12px 10px;
        font-size: 14px;
        text-align: left;
    }
    .table-clean td {
        border: none;
        border-bottom: 1px solid #f0f0f0;
        padding: 12px 10px;
        font-size: 14px;
        color: #444;
    }
    .table-clean tr:nth-child(even) {
        background-color: #ffffff;
    }
    .table-clean tbody tr:hover {
        background-color: #f8fbff;
    }
    .badge-level {
        display: inline-block;
        background-color: #e6f3fc;
        color: #2176a5;
        padding: 4px 10px;
        border-radius: 4px;
        font-size: 13px;
        font-weight: bold;
    }
    .date-text {
        color: #999;
        font-size: 13px;
    }
    .action-link {
        color: #333;
        text-decoration: none;
        font-weight: 500;
    }
    .action-link:hover {
        text-decoration: underline;
    }
    .action-del:hover {
        color: #c82333;
    }
    .action-edit:hover {
        color: #2176a5;
    }
</style>

<div class="container">
    <div class="list-header">
        <div class="list-title">รายชื่อผู้สมัครเรียนล่าสุด</div>

        <form method="GET" action="list.php" class="search-form">
            <label for="search_by">ค้นหาด้วย</label>
            <select name="search_by" id="search_by">
                <option value="">-- กรุณาเลือก--</option>
                <?php foreach ($allowed_columns as $col => $label): ?>
                    <option value="<?= $col ?>" <?= $search_by === $col ? 'selected' : '' ?>>
                        <?= $label ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <input type="text" name="keyword" value="<?= htmlspecialchars($keyword) ?>" placeholder="">
            <button type="submit" class="btn-search">ค้นหา</button>
        </form>

        <a href="index.php" class="btn-add">+ เพิ่มผู้สมัครใหม่</a>
    </div>

    <table class="table-clean">
        <thead>
            <tr>
                <th>เลขประจำตัวประชาชน</th>
                <th>คำนำหน้า</th>
                <th>ชื่อ-นามสกุล</th>
                <th style="text-align:center;">ระดับชั้น</th>
                <th>สาขาวิชา</th>
                <th>วันที่สมัคร</th>
                <th style="text-align:center;">ลบ</th>
                <th style="text-align:center;">แก้ไข</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['citizen_id']) ?></td>
                        <td><?= htmlspecialchars($row['std_title']) ?></td>
                        <td><?= htmlspecialchars($row['std_fullname']) ?></td>
                        <td style="text-align:center;">
                            <span class="badge-level"><?= htmlspecialchars($row['std_level']) ?></span>
                        </td>
                        <td><?= htmlspecialchars($row['std_major']) ?></td>
                        <td class="date-text"><?= htmlspecialchars($row['std_date']) ?></td>
                        <td style="text-align:center;">
                            <a href="delete.php?id=<?= $row['id'] ?>"
                               class="action-link action-del"
                               onclick="return confirm('ยืนยันการลบข้อมูลของ <?= htmlspecialchars($row['std_title'] . $row['std_fullname']) ?> ?');">ลบ</a>
                        </td>
                        <td style="text-align:center;">
                            <a href="edit.php?id=<?= $row['id'] ?>" class="action-link action-edit">แก้ไข</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" style="text-align:center; padding:24px; color:#888;">ไม่พบข้อมูลผู้สมัคร</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>