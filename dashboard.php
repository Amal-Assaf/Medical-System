<?php
require('connect.php');

/* -------- DATA -------- */
$q1 = $con->query("
SELECT pf.cluster, COUNT(*) total, ROUND(AVG(pf.bmi),1) bmi
FROM patient_features pf
JOIN persons p ON pf.person_id=p.id
GROUP BY pf.cluster
ORDER BY pf.cluster
");

$labels=[]; $counts=[]; $bmi=[];
while($r=$q1->fetch_assoc()){
    $labels[]="Cluster ".$r['cluster'];
    $counts[]=(int)$r['total'];
    $bmi[]=(float)$r['bmi'];
}

$q2=$con->query("
SELECT pf.cluster,p.name
FROM patient_features pf
JOIN persons p ON pf.person_id=p.id
ORDER BY pf.cluster
");
$patients=[];
while($r=$q2->fetch_assoc()){
    $patients[$r['cluster']][]=$r['name'];
}
$con->close();
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>Medical Dashboard</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box}
body{
    margin:0;
    background:radial-gradient(circle at top,#021b16,#000);
    color:#0DFF92;
    font-family:'Orbitron',monospace;
}
h1{
    text-align:center;
    margin:25px 0 5px;
    font-size:28px;
    text-shadow:0 0 15px #0DFF92;
}
#sub{
    text-align:center;
    opacity:.75;
    margin-bottom:30px;
}

/* ---- Layout ---- */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
    gap:25px;
    width:92%;
    max-width:1200px;
    margin:auto;
}
.card{
    background:rgba(255,255,255,.04);
    backdrop-filter:blur(14px);
    border-radius:18px;
    padding:20px;
    box-shadow:
        0 0 20px rgba(13,255,146,.15),
        inset 0 0 20px rgba(13,255,146,.05);
    transition:.4s;
}
.card:hover{
    transform:translateY(-6px);
    box-shadow:0 0 35px rgba(13,255,146,.35);
}
canvas{height:360px!important}

/* ---- Table ---- */
#patientsBox{
    width:92%;
    max-width:600px;
    margin:35px auto;
}
table{
    width:100%;
    border-collapse:collapse;
    animation:fade .6s;
}
th,td{
    padding:10px;
    border-bottom:1px solid rgba(13,255,146,.3);
    text-align:center;
}
th{
    background:rgba(13,255,146,.15);
}
tr:hover{
    background:rgba(13,255,146,.08);
}

@keyframes fade{
    from{opacity:0;transform:translateY(10px)}
    to{opacity:1;transform:none}
}
</style>
</head>

<body>

<h1>🧬 Medical Intelligence Dashboard</h1>
<div id="sub">اضغط على أي Cluster لعرض المرضى</div>

<div class="grid">
    <div class="card"><canvas id="c1"></canvas></div>
    <div class="card"><canvas id="c2"></canvas></div>
    <div class="card"><canvas id="c3"></canvas></div>
</div>

<div id="patientsBox"></div>

<script>
const labels = <?=json_encode($labels)?>;
const counts = <?=json_encode($counts)?>;
const bmi = <?=json_encode($bmi)?>;
const patients = <?=json_encode($patients)?>;

const colors = labels.map((_,i)=>`hsl(${i*360/labels.length},80%,55%)`);

function showPatients(i){
    const key = labels[i].replace('Cluster ','');
    const list = patients[key]||[];
    if(!list.length){
        patientsBox.innerHTML="<p style='text-align:center'>لا يوجد مرضى</p>";
        return;
    }
    patientsBox.innerHTML=`
    <table>
        <tr><th>مرضى Cluster ${key}</th></tr>
        ${list.map(n=>`<tr><td>${n}</td></tr>`).join('')}
    </table>`;
    patientsBox.scrollIntoView({behavior:"smooth"});
}

function bar(id,data,title){
    new Chart(document.getElementById(id),{
        type:'bar',
        data:{labels,datasets:[{data,backgroundColor:colors,borderRadius:12}]},
        options:{
            plugins:{legend:{display:false},title:{display:true,text:title,color:'#0DFF92'}},
            onClick:(e,i)=>i.length&&showPatients(i[0].index)
        }
    });
}

bar('c1',counts,'عدد المرضى');
bar('c2',bmi,'متوسط BMI');

new Chart(document.getElementById('c3'),{
    type:'doughnut',
    data:{labels,datasets:[{data:counts,backgroundColor:colors,cutout:'55%'}]},
    options:{
        plugins:{title:{display:true,text:'توزيع المرضى',color:'#0DFF92'}},
        onClick:(e,i)=>i.length&&showPatients(i[0].index)
    }
});
</script>

</body>
</html>










<style>
#dsPanels{
    width:92%;
    max-width:1200px;
    margin:50px auto;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
    gap:20px;
}
.ds-card{
    background:rgba(0,0,0,0.7);
    backdrop-filter:blur(10px);
    border-radius:16px;
    padding:18px 20px;
    box-shadow:0 0 20px rgba(13,255,146,0.2);
    transition:.3s;
    position:relative;
}
.ds-card:hover{
    transform:translateY(-4px);
    box-shadow:0 0 35px rgba(13,255,146,0.35);
}
.ds-card h3{
    margin-top:0;
    font-size:16px;
    margin-bottom:10px;
}
.ds-card p{
    font-size:14px;
    line-height:1.5;
    margin:4px 0;
}
.ds-badge{
    display:inline-block;
    padding:5px 12px;
    border-radius:14px;
    font-size:12px;
    font-weight:bold;
    margin-top:8px;
    color:#000;
}
.low{background:#0DFF92;}
.mid{background:#FFD700;}
.high{background:#FF3B30;}
.patient-btn{
    margin-top:6px;
    padding:4px 10px;
    border-radius:12px;
    border:none;
    cursor:pointer;
    font-size:12px;
    background:#0DFF92;
    color:#000;
}
.patient-btn:hover{opacity:.85}

/* Modal */
#patientModal{
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.7);
    display:none;
    align-items:center;
    justify-content:center;
    z-index:999;
}
#patientBox{
    background:linear-gradient(135deg,#022,#000);
    border-radius:18px;
    width:90%;
    max-width:400px;
    padding:22px;
    box-shadow:0 0 40px rgba(13,255,146,.45);
    max-height:80%;
    overflow-y:auto;
}
#patientBox h2{
    margin-top:0;
    text-align:center;
    color:#0DFF92;
}
#closePatient{
    cursor:pointer;
    float:left;
    font-size:14px;
    opacity:.7;
    color:#0DFF92;
}
</style>

<div id="dsPanels"></div>

<!-- Modal للمريض -->
<div id="patientModal">
  <div id="patientBox">
    <span id="closePatient">✖ إغلاق</span>
    <h2 id="patientName"></h2>
    <div id="patientInfo"></div>
  </div>
</div>

<script>
// ===== بيانات PHP =====
const clusters = <?=json_encode($labels)?>;
const clusterBMI = <?=json_encode($bmi)?>;
const clusterCounts = <?=json_encode($counts)?>;
const patientsByCluster = <?=json_encode($patients)?>;

// ===== دالة التصنيف والنصيحة =====
function bmiDecision(b){
    if(b<16) return ['نقص وزن شديد','high','تدخل غذائي عاجل، متابعة دقيقة، فحص أمراض التغذية المحتملة'];
    if(b<17) return ['نقص وزن متوسط','mid','مراقبة دورية وتحسين التغذية'];
    if(b<18.5) return ['نقص وزن خفيف','low','متابعة نمط حياة صحي'];
    if(b<25) return ['وزن صحي','low','الحفاظ على النظام الحالي'];
    if(b<30) return ['زيادة وزن','mid','مراقبة النظام الغذائي والنشاط البدني'];
    if(b<35) return ['سمنة درجة 1','high','خطة علاج + نشاط بدني + متابعة طبية'];
    if(b<40) return ['سمنة درجة 2','high','خطة علاج + تدخل طبي عاجل'];
    return ['سمنة مفرطة','high','تدخل طبي عاجل، خطة علاج متكاملة، مراقبة مستمرة'];
}

// ===== إنشاء Cards لكل Cluster مع أزرار المرضى =====
const dsBox = document.getElementById('dsPanels');
clusters.forEach((clusterName, i)=>{
    const [cat,cls,msg] = bmiDecision(clusterBMI[i]);

    let patientButtons = '';
    const patientList = patientsByCluster[i] || [];
    patientList.forEach((name,j)=>{
        patientButtons += `<button class="patient-btn" data-cluster="${i}" data-index="${j}">${name}</button> `;
    });

    dsBox.innerHTML += `
    <div class="ds-card">
        <h3>🧬 ${clusterName}</h3>
        <p>👥 عدد المرضى: <b>${clusterCounts[i]}</b></p>
        <p>📊 متوسط BMI: <b>${clusterBMI[i]}</b> (${cat})</p>
        <p>🧠 Insight: ${msg}</p>
        <span class="ds-badge ${cls}">${cat}</span><br>
        <div style="margin-top:10px;">${patientButtons}</div>
    </div>
    `;
});

// ===== Modal المريض =====
const modal = document.getElementById('patientModal');
const patientNameBox = document.getElementById('patientName');
const patientInfoBox = document.getElementById('patientInfo');
document.getElementById('closePatient').onclick = ()=> modal.style.display="none";

// فتح تقرير المريض عند الضغط على اسمه
document.querySelectorAll('.patient-btn').forEach(btn=>{
    btn.onclick = ()=>{
        const clusterIndex = parseInt(btn.getAttribute('data-cluster'));
        const patientIndex = parseInt(btn.getAttribute('data-index'));
        const name = patientsByCluster[clusterIndex][patientIndex];

        // ممكن تحط BMI حقيقي لكل مريض من قاعدة البيانات إذا موجود
        const bmiDummy = clusterBMI[clusterIndex]; 
        const [cat,cls,msg] = bmiDecision(bmiDummy);

        patientNameBox.innerText = name;
        patientInfoBox.innerHTML = `
            📊 BMI: <b>${bmiDummy}</b><br>
            🩺 تصنيف: <span class="ds-badge ${cls}">${cat}</span><br>
            🧠 نصيحة: ${msg}
        `;
        modal.style.display="flex";
    }
});









</script>





