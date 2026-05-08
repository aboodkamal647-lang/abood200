// البريد اللي راح توصله الرسالة
$to = "kamalabood671@gmail.com";

// عنوان الإيميل
$subject = "عملية شراء/حجز جديدة";

// محتوى الرسالة
$message = "في شخص عمل شراء أو حجز جديد على الموقع.";

// ترويسة الإيميل
$headers = "From: no-reply@yourwebsite.com\r\n";
$headers .= "Reply-To: no-reply@yourwebsite.com\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

// إرسال الإيميل
if(mail($to, $subject, $message, $headers)){
    echo "تم إرسال الإشعار إلى بريدك.";
} else {
    echo "حدث خطأ أثناء إرسال الإيميل.";
}
?>