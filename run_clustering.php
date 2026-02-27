<?php
require('connect.php');

// -------------------------
// إعداد K-Means
// -------------------------
$K = 3; // عدد الكلاسترز
$max_iterations = 100;

// -------------------------
// جلب البيانات من patient_features
// -------------------------
$patients = [];
$result = $con->query("SELECT * FROM patient_features");
while($row = $result->fetch_assoc()){
    $patients[] = [
        'person_id' => $row['person_id'],
        'bmi' => floatval($row['bmi']),
        'medications_count' => intval($row['medications_count']),
        'age' => intval($row['age']), // العمر
        'cluster' => null
    ];
}

// تحقق إن عندنا مرضى
$totalPatients = count($patients);
if($totalPatients == 0){
    die("No patient data available for clustering.");
}

// تأكد إن K لا يتجاوز عدد المرضى
if($totalPatients < $K){
    $K = $totalPatients;
}

// -------------------------
// اختيار centroids عشوائي
// -------------------------
$centroids_keys = array_rand($patients, $K);
$centroids = [];

if($K == 1){
    $centroids[] = $patients[$centroids_keys];
} else {
    foreach($centroids_keys as $key){
        $centroids[] = $patients[$key];
    }
}

// -------------------------
// دالة لحساب المسافة (Euclidean)
// -------------------------
function distance($a, $b){
    return sqrt(
        pow($a['bmi'] - $b['bmi'], 2) +
        pow($a['medications_count'] - $b['medications_count'], 2) +
        pow($a['age'] - $b['age'], 2)
    );
}

// -------------------------
// بدء K-Means
// -------------------------
for($iter=0; $iter < $max_iterations; $iter++){
    $change = false;

    // 1- تعيين كل مريض لأقرب centroid
    foreach($patients as &$p){
        $minDist = null;
        $closest = null;
        foreach($centroids as $i => $c){
            $d = distance($p, $c);
            if($minDist === null || $d < $minDist){
                $minDist = $d;
                $closest = $i;
            }
        }
        if($p['cluster'] !== $closest){
            $change = true;
            $p['cluster'] = $closest;
        }
    }
    unset($p);

    // 2- تحديث centroids
    for($i=0; $i<$K; $i++){
        $sum_bmi = 0;
        $sum_meds = 0;
        $sum_age = 0;
        $count = 0;
        foreach($patients as $p){
            if($p['cluster'] == $i){
                $sum_bmi += $p['bmi'];
                $sum_meds += $p['medications_count'];
                $sum_age += $p['age'];
                $count++;
            }
        }
        if($count > 0){
            $centroids[$i]['bmi'] = $sum_bmi / $count;
            $centroids[$i]['medications_count'] = $sum_meds / $count;
            $centroids[$i]['age'] = $sum_age / $count;
        }
    }

    // إذا ما تغير شيء، انهي الكلاسترنج
    if(!$change) break;
}

// -------------------------
// تحديث الجدول مع Cluster لكل مريض
// -------------------------
foreach($patients as $p){
    $stmt = $con->prepare("UPDATE patient_features SET cluster=? WHERE person_id=?");
    $stmt->bind_param("ii", $p['cluster'], $p['person_id']);
    $stmt->execute();
    $stmt->close();
}

// -------------------------
// عرض النتائج
// -------------------------
echo "<h2>نتائج الكلاسترينج:</h2>";
echo "<table border='1' cellpadding='5'>
        <tr>
            <th>Patient ID</th>
            <th>BMI</th>
            <th>Medications</th>
            <th>Age</th>
            <th>Cluster</th>
        </tr>";
foreach($patients as $p){
    echo "<tr>
            <td>{$p['person_id']}</td>
            <td>{$p['bmi']}</td>
            <td>{$p['medications_count']}</td>
            <td>{$p['age']}</td>
            <td>{$p['cluster']}</td>
          </tr>";
}
echo "</table>";
?>
