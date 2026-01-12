<?php

require_once 'db_connect.php';


try {
    $db_name = $pdo->query('select database()')->fetchColumn();
    echo "<h1>الكود يتصل حالياً بقاعدة البيانات: " . htmlspecialchars($db_name) . "</h1>";
} catch (PDOException $e) {
    die("فشل الاتصال: " . $e->getMessage());
}
$limit = 20;
$page = isset($_GET['page']) && ctype_digit($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;
$search_term = $_GET['search'] ?? ''; 

$sql_base = "FROM users";
$params = [];
if (!empty($search_term)) {
    $sql_base .= " WHERE username LIKE ?";
    $params[] = "%$search_term%";
}



// السطر 20 (تقريباً)
// تأكد من أن هذا السطر يستخدم الأسماء الصحيحة
$data_sql = "SELECT id, username, email, reg_date " . $sql_base . " ORDER BY username ASC LIMIT ? OFFSET ?";


$data_params = array_merge($params, [$limit, $offset]);
$count_sql = "SELECT COUNT(*) " . $sql_base;
$count_params = $params;
$stmt = $pdo->prepare($data_sql);
$stmt->bindValue(count($data_params) - 1, $limit, PDO::PARAM_INT);
$stmt->bindValue(count($data_params), $offset, PDO::PARAM_INT);
// تمرير باقي المعاملات
$param_index = 1;
foreach ($params as $param) {
    $stmt->bindValue($param_index++, $param);
}
$stmt->execute();
$users = $stmt->fetchAll();

// جلب العدد الإجمالي للنتائج
$count_stmt = $pdo->prepare($count_sql);
$count_stmt->execute($count_params);
$total_results = $count_stmt->fetchColumn();
$total_pages = ceil($total_results / $limit);

?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة المستخدمين</title>
    <style>
        /* أضف بعض التنسيقات الأساسية هنا */
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        th { background-color: #f2f2f2; }
        .pagination a { margin: 0 5px; text-decoration: none; }
        .pagination a.active { font-weight: bold; }
    </style>
</head>
<body>

    <h1>قائمة المستخدمين</h1>

    <!-- حقل البحث -->
    <form action="users.php" method="GET">
        <input type="text" name="search" placeholder="ابحث بالاسم..." value="<?= htmlspecialchars($search_term) ?>">
        <button type="submit">بحث</button>
        <a href="users.php">إلغاء البحث</a>
    </form>
    <hr>

    <!-- جدول عرض المستخدمين -->
    <table>
        <thead>
            <tr>
                <th>المعرف</th>
                <th>اسم المستخدم</th>
                <th>البريد الإلكتروني</th>
                <th>تاريخ التسجيل</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($users)): ?>
                <tr><td colspan="4">لا توجد نتائج.</td></tr>
            <?php else: ?>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= $user['id'] ?></td>
                        <td><?= htmlspecialchars($user['username']) ?></td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td><?= $user['reg_date'] ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
    <hr>

    <!-- روابط الصفحات -->
    <div class="pagination">
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <a href="?page=<?= $i ?>&search=<?= urlencode($search_term) ?>" 
               class="<?= $i == $page ? 'active' : '' ?>">
                <?= $i ?>
            </a>
        <?php endfor; ?>
    </div>

</body>
</html>
