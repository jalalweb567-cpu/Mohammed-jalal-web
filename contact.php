
<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $message = trim($_POST["message"] ?? "");

    if ($name === "" || $message === "") {
        echo "Please fill in all fields.";
        exit;
    }

    echo "<!DOCTYPE html>";
    echo '<html lang="fa" dir="rtl">';
    echo "<meta charset='UTF-8'>";
    echo "<title>پیام شما</title>";
    echo "<body style='background:#0b1120;color:white;text-align:center;padding:50px;font-family:tahoma'>";

    echo "<h1>پیام شما دریافت شد!</h1>";
    echo "<p>سلام " . htmlspecialchars($name, ENT_QUOTES, "UTF-8") . "</p>";
    echo "<p>از ارسال پیام متشکریم.</p>";

    echo "<a href='index.html' style='color:#38bdf8'>بازگشت به سایت</a>";

    echo "</body></html>";

} else {
    echo "Invalid request.";
}

?>
