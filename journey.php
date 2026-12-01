<?php
require_once 'db.php';

try {
    $stmt = $pdo->query("SELECT * FROM journey_items ORDER BY id DESC");
    $journeyItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $journeyItems = [];
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>رحلتي - مشروع ديار | DIYAR</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body {
            font-family: Tahoma, sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 20px;
            direction: rtl;
            text-align: right;
        }
        h1 {
            color: #333;
            text-align: center;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #2e7d32;
            color: white;
        }
        .empty {
            text-align: center;
            color: #777;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>رحلتي - مشروع ديار (DIYAR)</h1>
        <p style="text-align: center;">عرض خطة وعناصر الرحلة</p>

        <table>
            <thead>
                <tr>
                    <th>المعرف (ID)</th>
                    <th>تفاصيل الرحلة</th>
                    <th>الوقت والتاريخ</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($journeyItems)): ?>
                    <?php foreach ($journeyItems as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id'] ?? '') ?></td>
                            <td><?= htmlspecialchars($row['title'] ?? $row['item_name'] ?? '') ?></td>
                            <td><?= htmlspecialchars($row['created_at'] ?? '') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" class="empty">لا توجد عناصر مضافة في الرحلة حالياً.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>