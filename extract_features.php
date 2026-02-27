<?php
// =================================================================================
// extract_features.php - تحديث جدول patient_features لجميع المرضى تلقائيًا
// =================================================================================

// إعداد الاتصال بقاعدة البيانات
$conn = new mysqli("localhost", "root", "", "doctor");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8");

// =============================
// دالة لتحديث ميزات مريض واحد
// =============================
function update_patient_features($person_id, $conn) {
    $res = $conn->query("SELECT * FROM persons WHERE id = $person_id");
    if (!$res || $res->num_rows == 0) return;

    $patient = $res->fetch_assoc();

    $age = intval($patient['age']);
    $tall = floatval($patient['tall']);
    $weigth = floatval($patient['weigth']);
    $bmi = ($tall > 0) ? $weigth / (($tall/100) * ($tall/100)) : 0;

    // عدد الزيارات وآخر زيارة
    $visits_res = $conn->query("SELECT COUNT(*) as visits, MAX(data) as last_visit FROM visitor WHERE id_person = $person_id");
    $visits_count = 0;
    $last_visit = date("Y-m-d H:i:s");
    if ($visits_res && $visits_res->num_rows > 0) {
        $row = $visits_res->fetch_assoc();
        $visits_count = intval($row['visits']);
        if ($row['last_visit']) $last_visit = $row['last_visit'];
    }

    // عدد الأدوية
    $medications_count = 0;
    if (!empty($patient['medication'])) {
        $medications = array_filter(array_map('trim', explode(',', $patient['medication'])));
        $medications_count = count($medications);
    }

    // إدخال أو تحديث السجل في patient_features
    $stmt = $conn->prepare("
        INSERT INTO patient_features
            (person_id, age, tall, weigth, bmi, visits_count, medications_count, last_visit)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
            age = VALUES(age),
            tall = VALUES(tall),
            weigth = VALUES(weigth),
            bmi = VALUES(bmi),
            visits_count = VALUES(visits_count),
            medications_count = VALUES(medications_count),
            last_visit = VALUES(last_visit)
    ");
    $stmt->bind_param("idddiiis", $person_id, $age, $tall, $weigth, $bmi, $visits_count, $medications_count, $last_visit);
    $stmt->execute();
    $stmt->close();
}

// =============================
// تحديث كل المرضى في الجدول
// =============================
$result = $conn->query("SELECT id FROM persons");
while ($row = $result->fetch_assoc()) {
    update_patient_features($row['id'], $conn);
}

// =============================
// إضافة مريض جديد مع تحديث الجدول تلقائيًا
// =============================
if (isset($_POST['add_patient'])) {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $sex = $_POST['sex'];
    $tall = $_POST['tall'];
    $weigth = $_POST['weigth'];
    $medication = $_POST['medication'];
    $detail = $_POST['detail'];

    $stmt = $conn->prepare("
        INSERT INTO persons (name, sex, age, tall, weigth, detail, medication, date, updatetime)
        VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
    ");
    // عدد الـ placeholders مضبوط 7 (s,s,i,d,d,s,s)
    $stmt->bind_param("ssiddss", $name, $sex, $age, $tall, $weigth, $detail, $medication);
    $stmt->execute();

    $person_id = $conn->insert_id;
    update_patient_features($person_id, $conn);

    $stmt->close();
    echo "Patient added and features updated.<br>";
}

// =============================
// إضافة زيارة جديدة مع تحديث الجدول تلقائيًا
// =============================
if (isset($_POST['add_visit'])) {
    $id_person = $_POST['id_person'];
    $name = $_POST['name'];
    $age = $_POST['age'];
    $tall = $_POST['tall'];
    $weigth = $_POST['weigth'];
    $medication = $_POST['medication'];
    $detail = $_POST['detail'];

    $stmt = $conn->prepare("
        INSERT INTO visitor (id_person, name, age, tall, weigth, detail, medication, data, updatetime)
        VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
    ");
    $stmt->bind_param("isiddss", $id_person, $name, $age, $tall, $weigth, $detail, $medication);
    $stmt->execute();

    update_patient_features($id_person, $conn);

    $stmt->close();
    echo "Visit added and features updated.<br>";
}

$conn->close();
?>
