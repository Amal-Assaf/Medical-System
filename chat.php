<?php
// ربط ملف الأسئلة الجاهزة
include 'faq.php';
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>شات طبي </title>
<style>
body { font-family: Arial; display:flex;
 justify-content:center; padding-top:20px;
    background-color:#ccc;

}
#chat-container { width:550px; }
#chat-box { border:1px solid #ccc; padding:10px; height:450px; overflow-y:auto; background:#fff; border-radius:10px; }
#chat-box p { margin:5px; padding:5px; border-radius:8px; max-width:80%; }
.user-msg { background:#d1e7ff; margin-left:auto; text-align:right;}
.bot-msg { background:#f1f1f1; margin-right:auto; text-align:left;}
#input-area { margin-top:10px; }
#input-area input { width:400px; padding:5px; }
#input-area button { padding:5px 10px; }
#categories button, #suggestions button { margin:3px; padding:5px 10px; border-radius:5px; border:1px solid #ccc; cursor:pointer; background:#f0f0f0; }
#categories button:hover, #suggestions button:hover { background:#d1e7ff; }

<style>
/* === جسم الصفحة === */
body {
    font-family: 'Arial', sans-serif;
    background: #f0f2f5;
    display: flex;
    justify-content: center;
    padding-top: 40px;
}

/* === الحاوية الرئيسية للشات === */
#chat-container {
    width: 600px;
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    padding: 20px;
}

/* === عنوان الشات === */
#chat-container h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #333;
}

/* === صندوق المحادثة === */
#chat-box {
    border: 1px solid #ddd;
    border-radius: 10px;
    padding: 15px;
    height: 450px;
    overflow-y: auto;
    background: #f9f9f9;
}

/* فقاعات الرسائل */
#chat-box p {
    margin: 8px 0;
    padding: 10px 14px;
    border-radius: 15px;
    max-width: 75%;
    line-height: 1.4;
}

/* رسائل المستخدم */
.user-msg {
    background: #d1e7ff;
    margin-left: auto;
    text-align: right;
    border-bottom-right-radius: 0;
}

/* رسائل الشات */
.bot-msg {
    background: #f1f1f1;
    margin-right: auto;
    text-align: left;
    border-bottom-left-radius: 0;
}

/* === منطقة الإدخال === */
#input-area {
    margin-top: 15px;
    display: flex;
    justify-content: space-between;
    gap: 5px;
}

#input-area input {
    flex: 1;
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 16px;
}

#input-area button {
    padding: 10px 18px;
    border: none;
    border-radius: 8px;
    background-color: #4a90e2;
    color: #fff;
    font-weight: bold;
    cursor: pointer;
    transition: background 0.2s;
}

#input-area button:hover {
    background-color: #357ab8;
}

/* === أزرار التصنيفات والأسئلة المقترحة === */
#categories button, #suggestions button {
    margin: 4px 4px 4px 0;
    padding: 6px 12px;
    border-radius: 6px;
    border: 1px solid #ccc;
    cursor: pointer;
    background: #f0f0f0;
    transition: 0.2s all;
}

#categories button:hover, #suggestions button:hover {
    background: #d1e7ff;
}

/* === عنوان التصنيفات والأسئلة === */
#categories strong, #suggestions strong {
    display: block;
    margin-bottom: 5px;
    color: #333;
    font-size: 16px;
}
</style>


</style>
</head>
<body>

<div id="chat-container">
<h2 style="text-align:center">الشات الطبي </h2>

<div id="chat-box"></div>

<div id="input-area">
<input type="text" id="user-input" placeholder="اكتب سؤالك هنا...">
<button onclick="sendMessage()">إرسال</button>
</div>

<div id="categories" style="margin-top:10px;">
<strong>تصنيفات:</strong>
<?php foreach($faq as $category => $questions): ?>
    <button onclick="showCategory('<?php echo addslashes($category); ?>')"><?php echo $category; ?></button>
<?php endforeach; ?>
</div>

<div id="suggestions" style="margin-top:10px;"></div>

<script>
const faq = <?php echo json_encode($faq); ?>;

// إرسال السؤال والبحث عنه
function sendMessage(text=null) {
    const inputBox = document.getElementById('user-input');
    const chatBox = document.getElementById('chat-box');
    const userText = text ? text : inputBox.value.trim();
    if(userText === "") return;

    chatBox.innerHTML += `<p class="user-msg"><b>أنت:</b> ${userText}</p>`;

    const userWords = userText.toLowerCase().split(/\s+/);

    let bestMatch = null;
    let maxScore = 0;

    // البحث عن أفضل تطابق بالكلمات
    for(const category in faq){
        faq[category].forEach(item => {
            const questionWords = item.q.toLowerCase().split(/\s+/);
            let score = 0;
            userWords.forEach(uw => {
                if(questionWords.some(qw => qw.includes(uw))) score++;
            });
            if(score > maxScore){
                maxScore = score;
                bestMatch = item;
            }
        });
    }

    if(bestMatch && maxScore > 0){
        chatBox.innerHTML += `<p class="bot-msg"><b>الشات:</b> ${bestMatch.a}</p>`;
    } else {
        chatBox.innerHTML += `<p class="bot-msg"><b>الشات:</b> عذراً، لا أملك إجابة على هذا السؤال.</p>`;
    }

    inputBox.value = '';
    chatBox.scrollTop = chatBox.scrollHeight;
}

// عرض الأسئلة حسب التصنيف
function showCategory(cat){
    const suggestions = document.getElementById('suggestions');
    suggestions.innerHTML = `<strong>أسئلة ${cat}:</strong><br>`;
    faq[cat].forEach((item, index) => {
        suggestions.innerHTML += `<button onclick="sendSuggestion('${cat}', ${index})">${item.q}</button>`;
    });
}

// الضغط على سؤال من القائمة يعطي الإجابة مباشرة
function sendSuggestion(category, index){
    const item = faq[category][index];
    const chatBox = document.getElementById('chat-box');

    chatBox.innerHTML += `<p class="user-msg"><b>أنت:</b> ${item.q}</p>`;
    chatBox.innerHTML += `<p class="bot-msg"><b>الشات:</b> ${item.a}</p>`;
    chatBox.scrollTop = chatBox.scrollHeight;
}
</script>

</body>
</html>