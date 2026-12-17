<?php
// Файлы phpmailer
require 'class.phpmailer.php';
require 'class.smtp.php';

$name = $_POST['name'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$service = $_POST['service'];
$message = $_POST['message'];
//$files = $_POST['files'];

header("Content-Type: text/html; charset=utf-8");
// Настройки
$mail = new PHPMailer;
$mail->CharSet = 'UTF-8';
$mail->isSMTP(); 
$mail->Host = '127.0.0.1';
$mail->SMTPAuth = false;
$mail->SMTPAutoTLS = false;
$mail->Port = 25;
$mail->setFrom('info@relevance.kg', 'Relevance');
$mail->addAddress('relevanceconsult@gmail.com');

$recaptcha = $_POST['g-recaptcha-response'];

//Сразу проверяем, что он не пустой
if (!empty($recaptcha)) {
	//Получаем HTTP от recaptcha
	$recaptcha = $_REQUEST['g-recaptcha-response'];

	// Письмо
	$mail->isHTML(true);
	$mail->Subject = "Заявки с сайта Relevance"; // Заголовок письма
	$mail->Body    = "<table style='width: 100%;'>
<tr style='background-color: #f8f8f8;'>
<td style='padding: 10px; border: #e9e9e9 1px solid;'><b>Имя:</b></td><td style='padding: 10px; border: #e9e9e9 1px solid;'>$name</td> 
</tr>
<tr style='background-color: #f8f8f8;'>
<td style='padding: 10px; border: #e9e9e9 1px solid;'><b>Email:</b></td><td style='padding: 10px; border: #e9e9e9 1px solid;'>$email</td> 
</tr>
<tr style='background-color: #f8f8f8;'>
<td style='padding: 10px; border: #e9e9e9 1px solid;'><b>Номер телефона:</b></td><td style='padding: 10px; border: #e9e9e9 1px solid;'>$phone</td> 
</tr>
<tr style='background-color: #f8f8f8;'>
<td style='padding: 10px; border: #e9e9e9 1px solid;'><b>Тип услуги:</b></td><td style='padding: 10px; border: #e9e9e9 1px solid;'>$service</td> 
</tr>
<tr style='background-color: #f8f8f8;'>
<td style='padding: 10px; border: #e9e9e9 1px solid;'><b>Сообщение</b></td><td style='padding: 10px; border: #e9e9e9 1px solid;'>$message</td> 
</tr>
</table>
"; // Текст письма

	// Результат
	if (!$mail->send()) {
		echo 'Письмо не отправлено';
		echo 'Ошибка: ' . $mail->ErrorInfo;
	} else {
		echo '<h1>Спасибо ваша заявка принята!</h1>';
		echo '<p>Мы с Вами скоро свяжемся</p>';
	}
} else {
	//Капча не введена, сообщаем пользователю, все закрываем стираем и так далее
}
?>

<style type="text/css" media="screen">
	h1, p{
		position: absolute;
		width: 100%;
		left: 0;
		top: 50%;
		margin-top: -10px;
		text-align: center;
		color: #128513;
	}
	p{
		margin-top: 40px;
	}
</style>
<script>
        setTimeout(function () {
           window.location.href= 'https://relevance.kg/'; 
        },3000); 
    </script>