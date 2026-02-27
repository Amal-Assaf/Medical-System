<?php
require('connect.php');

// جلب بيانات المرضى مع Cluster
$result = $con->query("
    SELECT pf.cluster, p.name, p.age, pf.bmi, pf.medications_count
    FROM patient_features pf
    JOIN persons p ON pf.person_id = p.id
    ORDER BY pf.cluster, p.name
");

$patients = [];
while($row = $result->fetch_assoc()){
    $patients[] = $row;
}

$con->close();
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>تصنيف المرضى</title>
<style>
body { font-family: Arial, sans-serif; background: #f4f6f8; padding: 20px; }
h1 { text-align: center; margin-bottom: 20px; }
table { border-collapse: collapse; width: 100%; background: #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
th, td { padding: 12px 15px; text-align: center; }
th { background: #007BFF; color: #fff; }
tr:nth-child(even) { background: #f2f2f2; }
.cluster-0 { background-color: #ffcccc; }
.cluster-1 { background-color: #ccffcc; }
.cluster-2 { background-color: #ccccff; }
.cluster-3 { background-color: #ffe0b3; }
.cluster-4 { background-color: #e0ccff; }
</style>
</head>
<body>

<h1>تصنيف المرضى حسب Cluster</h1>

<table>
    <tr>
        <th>الاسم</th>
        <th>العمر</th>
        <th>BMI</th>
        <th>عدد الأدوية</th>
        <th>Cluster</th>
    </tr>

    <?php foreach($patients as $p): ?>
        <tr class="cluster-<?php echo $p['cluster']; ?>">
            <td><?php echo htmlspecialchars($p['name']); ?></td>
            <td><?php echo $p['age']; ?></td>
            <td><?php echo round($p['bmi'], 1); ?></td>
            <td><?php echo $p['medications_count']; ?></td>
            <td><?php echo $p['cluster']; ?></td>
        </tr>
    <?php endforeach; ?>

</table>

</body>
</html>
