<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $to = "emiralpanca@gmail.com"; // ganti dengan emailmu
    $from_name = htmlspecialchars($_POST['name']);
    $from_email = htmlspecialchars($_POST['email']);
    $subject = htmlspecialchars($_POST['subject']);
    $message = htmlspecialchars($_POST['message']);

    $headers  = "From: $from_name <$from_email>\r\n";
    $headers .= "Reply-To: $from_email\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

    $body = "
        <h3>Pesan Baru dari Website</h3>
        <p><b>Nama:</b> $from_name</p>
        <p><b>Email:</b> $from_email</p>
        <p><b>Subjek:</b> $subject</p>
        <p><b>Pesan:</b><br>$message</p>
    ";

    if (mail($to, $subject, $body, $headers)) {
        echo "Pesan berhasil dikirim!";
    } else {
        echo "Gagal mengirim pesan.";
    }
}
?>
