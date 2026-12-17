<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<script language="javaScript">
    function Checkemail(str) {
        var Email = /^([a-zA-Z0-9]+)@([a-zA-Z0-9]+)\.([a-zA-Z0-9]{2,5})$/
        if (!document.getElementById(str).value.match(Email)) {
            alert('รูปแบบ Email ไม่ถูกต้อง');
            document.getElementById(str).focus();
            return false;
        }
    }
</script>
<title>ลืม Password</title>
<style type="text/css">
    <!--
    .style1 {
        color: #FF0000
    }

    -->
</style>
<p>&nbsp;</p>
<? include('conn.php');
include "classes/class.phpmailer.php"; // include the class name
function smtpmailer($to, $from, $from_name, $subject, $body)
{
    global $error;
    $mail = new PHPMailer();  // create a new object
    $mail->IsSMTP(); // enable SMTP
    $mail->CharSet = "utf-8";
    $mail->SMTPDebug = 0;  // debugging: 1 = errors and messages, 2 = messages only
    $mail->SMTPAuth = true;  // authentication enabled
    $mail->SMTPSecure = 'tls'; // secure transfer enabled REQUIRED for GMail
    $mail->Host = 'smtp.gmail.com';
    $mail->Port = 587;
    $mail->Username = 'kkuscit@gmail.com';
    $mail->Password = 'it[[sciLkl9iN';
    $mail->SetFrom($from, $from_name);
    $mail->Subject = $subject;
    $mail->Body = $body;
    $mail->AddAddress($to);
    if (!$mail->Send()) {
        $error = 'Mail error: ' . $mail->ErrorInfo;
        return false;
    } else {
        $error = 'Message sent!';
        return true;
    }
}

?>

<form name="form1" method="post" action="">
    <label>
        <div align="center"><strong>E-mail ที่ใช้ใน Sci-eoffice :
                <input name="email" type="text" id="email" size="50">
            </strong><strong>
                &nbsp;&nbsp;
                <input type="submit" name="button" id="button" value="ตกลง">
            </strong></div>
    </label>
    <div align="center"><strong>
        </strong></div>
    <div align="center">
        <p><br>
            <strong><span class="style1">***</span></strong><span class="style1">หมายเหตุ </span>ท่านจะต้องมีข้อมูล
            E-mail ใน
            Sci-eoffice เท่านั้น จึงจะสามารถกดส่ง Pasword ได้ </p>
        <p><span class="style1">***หากตรวจสอบไม่พบ EMAIL แจ้ง Pasword ใหม่   ให้ทำการตรวจสอบที่ Junk Mail ของ Hotmail หรือ SPAM ใน GMAIL</span> 
        </p>
    </div>
    <label>
        <strong>
            <div align="center"></div>
    </label>
    </strong>
</form>


<p align="center">
    <?php
    if (isset($_POST['email'])) {
        $email = test_input($_POST["email"]);
        $sql = "select username ,password, email from  tbluser  where email = '$email'  	    ";
        //echo  $sql."<br>";
        $result = mysql_query($sql);
        $data = mysql_fetch_array($result);

        if ($data) {
            $uuuer = $data['username'];
            $new_pass = rand_string(6);
            $en_new_pass = md5($new_pass);
            //update pass
            $sql = "update tbluser set password='$en_new_pass' where  username='$uuuer' ";
            mysql_query($sql);

            $msg = " Username และ Password สำหรับเข้าระบบคือ
	     Username :$data[username]
		 Password : $new_pass
		 สามารถเข้าระบบได้ที่ http://sc5.kku.ac.th/sci-eoffice/
	   ";
            $subj = "Username และ Password สำหรับเข้าระบบ sci-eoffice";
            $to = $data['email'];
            $from = 'scit@kku.ac.th';
            $name = 'คณะวิทยาศาสตร์';

            if (smtpmailer($to, $from, $name, $subj, $msg)) {
                echo "ส่ง Password เข้า Email เรียบร้อยแล้ว ";
            } else {
                if (!smtpmailer($to, $from, $name, $subj, $msg, false)) {
                    if (!empty($error)) echo $error;
                } else {
                    echo "<font color=red>**</font>ไม่สามารถส่งได้ เนื่องจากไม่พบ Email ในระบบ";
                }
            }
        }

    }

    function rand_string($length)
    {

        $chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
        return substr(str_shuffle($chars), 0, $length);

    }

    function test_input($data)
    {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    ?>
</p>
