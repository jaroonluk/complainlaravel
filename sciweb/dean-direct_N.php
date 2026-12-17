<?php session_start();

include("header_N.php");
include("dbmain5.php");
include "classes/class.phpmailer.php"; // include the class name


function smtpmailer($to, $from, $from_name, $subject, $body) {
    global $error;
    $mail = new PHPMailer();  // create a new object
    $mail->IsSMTP(); // enable SMTP
    $mail->CharSet = "utf-8";
    $mail->SMTPDebug = 0;  // debugging: 1 = errors and messages, 2 = messages only
    $mail->SMTPAuth = false;  // authentication enabled
    $mail->SMTPSecure = ''; // secure transfer enabled REQUIRED for GMail
    $mail->Host = 'smtp.kku.ac.th';
    $mail->Port = 25;
    $mail->Username = '';
    $mail->Password = '';
    $mail->SetFrom($from, $from_name);
    $mail->Subject = $subject;
    $mail->Body = $body;
    $mail->AddAddress($to);
    if(!$mail->Send()) {
        $error = 'Mail error: '.$mail->ErrorInfo;
        return false;
    } else {
        $error = 'Message sent!';
        return true;
    }
}

?>

<style type="text/css">
    .require {
        height: 20px;
        color: #FF0000;
        padding-left: 5px;
        padding-right: 5px;
        font-size: 12px;
        line-height: 15px;
        width: 100px;
        float: none;
    }
</style>


<script src='https://www.google.com/recaptcha/api.js'></script>
<script type="text/javascript">


    function chk_form() {
        $(".form-control + span.require").remove();
        $(".form-control").each(function () {
            $(this).each(function () {
                if ($(this).val() == "") {
                    $(this).after("<span class=require>จำเป็นต้องกรอก</span>");
                }
            });
        });
        if ($(".form-control").next().is(".require") == false) {
            return true;
        } else {
            return false;
        }
    }
</script>
<section class="content-wrapper">
    <div class="row">

<!--        <div class="four column">-->
<!---->
<!--        </div>-->

        <div class="nine column">
            <div class="row">
                <h3 class="title-line"><span>สายตรงคณบดี</span></h3></div>

            <div class="newsletter-box">
                <div class="row" align="center">
                    <form class="twelve column" role="form" action="" method="post" onsubmit="return chk_form()">
                        <fieldset>

                            <br><br>
                            <br>


                            <a href="dean-direct_sent_N.php" >
<!--                                <button type="button" class="btn btn-danger" >COMPLAINTS<br>ข้อร้องเรียน</button>-->
                                <button type="button" class="btn btn-warning" >&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;COMPLAINTS&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<br>            ข้อร้องเรียน             </button>
                            </a>

                            <a href="dean-direct_checkstatus_N.php">
                                <button type="button" class="btn btn-primary">Follow-up on complaints<br>ติดตามผลข้อร้องเรียน</button>
                            </a>
                            <br><br>
                            <a href="dean-direct_message_N.php" >
                                <!--                                <button type="button" class="btn btn-danger" >COMPLAINTS<br>ข้อร้องเรียน</button>-->
                                <button type="button" class="btn btn-info" >MESSAGE TO DEAN<br>ส่งข้อเสนอแนะ-ติชม</button>
                            </a>
<br><br><br>
                            <a href="https://forms.gle/YF8hQdVKksnDF3Ha6" target="_blank">
                                <button type="button" class="btn btn-success">แบบประเมินความพึงพอใจ<br>ต่อการจัดการข้อร้องเรียน</button>
                            </a>

                            <br><br>
                            <br><br>
                            <br>

                            <!--                            <a href="dean-direct.php"><img src="images/button001.png" style="width: 350px" ></a>-->




                        </fieldset>
                    </form>
                </div>
            </div>

        </div>
    </div>
    </div>
</section>

<?php

//$database = new medoo3();

isset($_POST["code_input"]) ? $code_input = test_input($_POST['code_input']) : $code_input = '';


if (isset($_POST['name'])) {


    $response = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=6LdUHBATAAAAAO5YQfc7KfEUYCKt3GFVKTsa2oDK KEY&response=" . $captcha . "&remoteip=" . $_SERVER['REMOTE_ADDR']);


    // if($_SESSION['security_code'] ==$code_input){
    if ($response . success == true) {

        $msg = 'สามารถเข้าดูรายละเอียดเรื่องร้องเรียนได้ที่  http://www.sc.kku.ac.th/sci-eoffice';
        $subj = 'ระบบแจ้งเตือน มีข้อความเรื่องร้องเรียน เข้ามาใหม่ในระบบ sci-eoffice';
        $to = 'jaroonluk@kku.ac.th';
//        $from = 'kkuscit@gmail.com';
        $from = 'noreply@kku.ac.th';
        $name2 = 'คณะวิทยาศาสตร์';

        $save_date = date("YmdHis");
        $cat_id = $_POST['cat_id'];
        $detail = test_input($_POST['detail']);
        $topic = test_input($_POST['topic']);
        $name = test_input($_POST['name']);
        $type_id = test_input($_POST['type_id']);
        $address = test_input($_POST['address']);
        $tel = test_input($_POST['tel']);
        $email = test_input($_POST['email']);

        $database = new medoo_complain();

        $result = $database->insert("complaints", array(
            'cat_id' => $cat_id,
            'topic' => "$topic",
            'detail' => "$detail",
            'name' => "$name",
            'type_id' => "$type_id",
            'address' => "$address",
            'tel' => "$tel",
            'email' => "$email",
            'status' => "1",
            'write_date' => "$save_date"

        ));
//		echo $database->last_query();
        //send mail
        //echo "TTTTTTTTTTTTT . ".$to;
        if ($result) {
            //  smtpmailer($to, $from, $name2, $subj, $msg);

            //-------------------------------------  email ------------------------------->
            echo " <script>alert('ส่งข้อมูลเรียบร้อยแล้ว'); </script><br> ";
        } else {
            echo " <script>alert('ไม่สามารถบันทึกข้อมูลได้); </script><br> ";

        }


    } else {

        echo " <script>alert('คุณใส่รหัสตัวอักษรไม่ถูกต้องกรุณากรอกใหม่'); </script><br> ";
    }
}


function test_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

?>
</body>
</html>