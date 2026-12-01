<?php
$amount = $_GET['amount'] ?? '';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>شكراً لتبرعك -  أكاديمية ميتشجان للعلوم والتكنولوجيا</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body {
    background: linear-gradient(135deg, #f0f9ff, #e8f6f3);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    direction: rtl;
    text-align: center;
    padding: 60px 15px;
}
.thankyou-card {
    background: white;
    border-radius: 20px;
    max-width: 600px;
    margin: auto;
    padding: 40px 25px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    animation: fadeIn 0.8s ease-in-out;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(15px); }
    to { opacity: 1; transform: translateY(0); }
}
.thank-icon {
    font-size: 4rem;
    color: #2ecc71;
    margin-bottom: 15px;
}
h2 {
    color: #2c3e50;
    font-weight: 700;
}
p {
    color: #555;
    font-size: 1.1rem;
}
.btn-home {
    background: linear-gradient(135deg, #0061a8, #004d87);
    color: white;
    padding: 12px 25px;
    border-radius: 10px;
    font-weight: 600;
    text-decoration: none;
    margin-top: 20px;
    display: inline-block;
}
.btn-home:hover {
    background: linear-gradient(135deg, #004d87, #003f72);
}
</style>
</head>
<body>
<div class="thankyou-card">
    <div class="thank-icon"><i class="fas fa-heart"></i></div>
    <h2>جزاك الله خيراً على تبرعك 🌿</h2>
    <?php if ($amount): ?>
        <p>تم استلام تبرعك بمبلغ <strong>$<?php echo htmlspecialchars($amount); ?></strong>.</p>
    <?php else: ?>
        <p>تم استلام تبرعك بنجاح.</p>
    <?php endif; ?>
    <p>تُساهم تبرعاتكم في دعم تعليم الطلاب المحتاجين وتمويل المنح التعليمية.</p>
    <a href="https://mast-edu.org/site/donate.php" class="btn-home"><i class="fas fa-arrow-right"></i> عودة لصفحة التبرع</a>
</div>

<script>
// 🌿 Notify parent frame (WordPress) to adjust height automatically
function sendHeight() {
  const height = document.documentElement.scrollHeight;
  window.parent.postMessage({ type: "resize-iframe", height }, "*");
}

// Send height initially and when content changes
window.addEventListener("load", sendHeight);
window.addEventListener("resize", sendHeight);

// In case of dynamic content, check every 1s for height change
setInterval(sendHeight, 500);
</script>
<script>
// 🌿 After 10 seconds, go back to donation form (inside same iframe)
setTimeout(() => {
  window.location.href = 'https://mast-edu.org/site/donate.php';
}, 10000);
</script>

</body>
</html>
