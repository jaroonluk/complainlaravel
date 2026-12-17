<?php session_start();

include("header_N.php");
include("dbmain5.php");
include "classes/class.phpmailer.php"; // include the class name
?>
<link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@100..800&display=swap" rel="stylesheet">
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

    body {
        font-family: 'Sarabun', sans-serif;
        /*background-color: #f4f4f4;*/
        margin: 0;
        padding: 0;
    }

    .content-wrapper {
        width: 100%;
        margin: 0 auto;
        background-color: #ffffff;
        padding: 20px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        border-radius: 8px;


    }

    .title-line {
        text-align: center;
        /*font-size: 24px;*/
        /*margin-bottom: 20px;*/
        /*color: #333;*/
    }

    .title-line i {
        margin-right: 10px;
    }

    .form-group {
        margin-bottom: 15px;
    }

    .form-group label {
        font-weight: bold;
        color: #333;
    }

    .form-control {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 4px;
        box-sizing: border-box;
    }

    .form-control:focus {
        border-color: #66afe9;
        outline: none;
        box-shadow: 0 0 8px rgba(102, 175, 233, 0.6);
    }

    .btn {
        background-color: #5cb85c;
        color: #fff;
        padding: 10px 20px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 16px;
    }

    .btn:hover {
        background-color: #4cae4c;
    }

    .newsletter-box {
        /*display: flex;*/
        align-items: center;
        justify-content: center;
        min-height: 50vh;
        text-align: left;
        background-color: #ffffff; /* สีพื้นหลัง */
        padding: 60px;
        border-radius: 50px;
    }

    .newsletter-box .title-line {
        display: flex;
        align-items: center;
        font-size: 24px;
        font-weight: bold;
        color: #333;
    }

    .newsletter-box .title-line i {
        margin-right: 10px;
        font-size: 28px;
        color: #007bff; /* สีของไอคอน */
    }

    .form-group .col-sm-3 {
        text-align: right;
        padding-right: 15px;
    }

    .form-group .col-sm-9 {
        padding-left: 15px;
    }

    .form-group .col-sm-4 {
        padding-left: 15px;
    }

    .form-group .col-sm-4 input {
        width: 100%;
    }

    .g-recaptcha {
        margin-top: 10px;
    }
</style>
<?php
//function smtpmailer($to, $from, $from_name, $subject, $body)
//{
//    global $error;
//    $mail = new PHPMailer();  // create a new object
//    $mail->IsSMTP(); // enable SMTP
//    $mail->CharSet = "utf-8";
//    $mail->SMTPDebug = 0;  // debugging: 1 = errors and messages, 2 = messages only
//    $mail->SMTPAuth = true;  // authentication enabled
//    $mail->SMTPSecure = 'ssl'; // secure transfer enabled REQUIRED for GMail
//    $mail->Host = 'smtp.gmail.com';
//    $mail->Port = 465;
//    $mail->Username = 'kkuscit@gmail.com';
//    $mail->Password = 'it[[sciLkl9iN';
//    $mail->SetFrom($from, $from_name);
//    $mail->Subject = $subject;
//    $mail->Body = $body;
//    $mail->AddAddress($to);
//    if (!$mail->Send()) {
//        $error = 'Mail error: ' . $mail->ErrorInfo;
//        return false;
//    } else {
//        $error = 'Message sent!';
//        return true;
//    }
//}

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
<!-- pagetitle start here -->

<!-- pagetitle end here -->

<!-- content section start here -->
<section class="content-wrapper newsletter-box">
    <div class="row">


        <div class="nine column">
            <div class="row">
                <h3 class="title-line">
        <span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            <i class="fas fa-envelope"></i>ข้อเสนอแนะ-ติชม</span>


                </h3>

                <form class="twelve column" role="form" action="" method="post" onsubmit="return chk_form()">
                    <fieldset>



                        <div class="form-group row">
                            <!--                <label for="cat_id" class="col-sm-2 col-form-label">ผู้ส่งเรื่อง</label>-->
                            <label for="name" class="col-sm-2 col-form-label">ผู้ส่งเรื่อง</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" name="name" style="width: 300px; height: 40px;">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 control-label">โทรศัพท์</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" name="tel" placeholder="*หากประสงค์ให้ทางคณะฯ ติดต่อกลับ" style="width: 300px; height: 40px;">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 control-label">อีเมล์</label>
                            <div class="col-sm-10">
                                <input type="email" class="form-control" name="email" placeholder="*หากประสงค์ให้ทางคณะฯ ติดต่อกลับ" style="width: 300px; height: 40px;">
                            </div>
                        </div>





                        <!--                            <div class="form-group">-->
                        <!--                                <label class="col-sm-3 control-label">หัวข้อเรื่องร้องเรียน</label>-->
                        <!--                                <div class="col-sm-9">-->
                        <!--                                    <input type="text" class="form-control" name="topic">-->
                        <!--                                </div>-->
                        <!--                            </div>-->



                        <div class="form-group row">
                            <label class="col-sm-2 control-label">ข้อความ</label>
                            <div class="col-sm-10">
                                <textarea class="form-control" id="textarea" style="width: 500px; height: 150px;" name="detail"></textarea>
                            </div>
                        </div>



                        <div class="form-group">
                            <label class="col-sm-5 control-label">รหัสป้องกัน spam</label>
                            <div class="col-sm-7">
                                <div class="g-recaptcha"
                                     data-sitekey="6LdUHBATAAAAALd8fhJ9VDI3ueLkJbcVbe_qt6QL"></div>

                            </div>


                        </div>

                        <div class="form-group">
                            <div class="col-sm-12 text-center">
                                <button type="submit" class="btn btn-success">ส่งเรื่อง</button>
                                <?php
                                if ($_SERVER["REQUEST_METHOD"] === "POST") {

//                                        print_r($_POST);exit;

                                    if (isset($_POST['g-recaptcha-response'])) {
                                        $captcha = $_POST['g-recaptcha-response'];
                                    }
                                    if (!$captcha) {
                                        echo '<br>Please check the the captcha form';
                                        exit;
                                    }
                                }
                                ?>
                            </div>
                        </div>
                    </fieldset>
                </form>

        </div>

        <?php

        //$database = new medoo3();

        isset($_POST["code_input"]) ? $code_input = test_input($_POST['code_input']) : $code_input = '';


        if (isset($_POST['name'])) {


            $response = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=6LdUHBATAAAAAO5YQfc7KfEUYCKt3GFVKTsa2oDK KEY&response=" . $captcha . "&remoteip=" . $_SERVER['REMOTE_ADDR']);


            // if($_SESSION['security_code'] ==$code_input){
            if ($response . success == true) {

//        $msg = 'สามารถเข้าดูรายละเอียดเรื่องร้องเรียนได้ที่  http://www.sc.kku.ac.th/sci-eoffice';
//        $subj = 'ระบบแจ้งเตือน มีข้อความเรื่องร้องเรียน เข้ามาใหม่ในระบบ sci-eoffice';
//        $to = 'jaroonluk@kku.ac.th';
////        $from = 'kkuscit@gmail.com';
//        $from = 'noreply@kku.ac.th';
//        $name2 = 'คณะวิทยาศาสตร์';

                $msg = 'สามารถเข้าดูรายละเอียดเรื่องร้องเรียนได้ที่  http://www.sc.kku.ac.th/sci-eoffice';
                $subj = 'ระบบแจ้งเตือน มีข้อความเรื่องร้องเรียน เข้ามาใหม่ในระบบ sci-eoffice';
                //$to = $objSelect['email'];
        $to = 'jaroonluk@kku.ac.th';  //tharph@kku.ac.th
         //       $to = 'tharph@kku.ac.th';
                $from = 'noreply@kku.ac.th';
                $name = 'คณะวิทยาศาสตร์';


                $save_date = date("YmdHis");
//                $save_dates = explode(" ", $save_date);  //2022-10-28 12:39:05
//                $save_dates1 = explode("-", $save_dates[0]);
//                $save_dates2 = explode(":", $save_dates[1]);
//                $idsearch= $save_dates1[0].$save_dates1[1].$save_dates1[2].$save_dates2[0].$save_dates2[1].$save_dates2[2];  //2022110211265520221102112655
                // echo "xxxxx : ".$idsearch;
//                $cat_id = $_POST['cat_id'];
                $detail = test_input($_POST['detail']);
//                $topic = test_input($_POST['topic']);
                $name = test_input($_POST['name']);
//                $type_id = test_input($_POST['type_id']);
//                $address = test_input($_POST['address']);
                $tel = test_input($_POST['tel']);
                $email = test_input($_POST['email']);
//                $tomaster=checkuserex($cat_id);
               // $tomaster="test3,114650";
                $database = new medoo_complain();

                $result = $database->insert("messages", array(
                        'ids'=>null,
                    'detail' => "$detail",
                    'name' => "$name",
                    'tel' => "$tel",
                    'email' => "$email",
                    'status' => "1",
                    'write_date' => "$save_date"

                ));
//                $result = "";
////                $database->action(function($database) use (&$result) {
//               $database->insert("messages", [
//                   'ids'=>null,
//                    'detail' => "$detail",
//                    'name' => "$name",
//                    'tel' => "$tel",
//                    'email' => "$email",
//                    'status' => "1",
//                    'write_date' => "$save_date"
//
//                ]);
//                echo " <script>alert('ส่งข้อมูลเรียบร้อยแล้ว ! '); </script><br> ";
             //  $newId = $database->ids();
             // $result = "The account is created, id is {$newId}.";

                $max = $database->max("messages", "ids", [
//                    "gender" => "female"
                ]);


                if ($result) {

                    //  smtpmailer($to, $from, $name, $subj, $msg);

                    //-------------------------------------  email ------------------------------->
//            if (smtpmailer($to, $from, $name, $subj, $msg)) {
//                echo "ส่งผลแจ้งการดำเนินการเรียบร้อยแล้ว";
//            }else {
//                if (!smtpmailer($to, $from, $name, $subj, $msg, false)) {
//                    if (!empty($error)) echo $error;
//                } else {
//                    echo "<font color=red>**</font>ไม่สามารถส่งได้";
//                }
//                 echo "<font color=red>**</font>ไม่สามารถส่งได้";
//
//                  }
                    //-----------------------------------------
                    echo " <script>alert('ส่งข้อมูลเรียบร้อยแล้ว ! '); </script><br> ";
                    ?>
                    <meta http-equiv="refresh" content="0; url='https://e.sc.kku.ac.th/complain/sent_mail_message.php?ids=<?=$max?>'" />
                    <?php

//                    if($email !=""){
//                        ?>
<!--                        <meta http-equiv="refresh" content="0; url='https://e.sc.kku.ac.th/complain/sent_mail_message.php?email1=--><?//=$email?><!--&idsearch=--><?//=$idsearch?><!--&cat_id=--><?//=$cat_id?><!--'" />-->
<!--                        --><?php
//                    }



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

        function checkuserex($typeid)
        {
        $database = new medoo_complain();
//         $database = new medoo();
        $datas = $database->query("
      SELECT
title.id,
title.title_name,
title.user_ex
FROM
title  where  id = '$typeid'
                    ")->fetchAll();
        foreach ($datas as $data) {
            $userexid = $data['user_ex'];
        }
            return $userexid;
        }

        ?>
        <!-- top news end here -->

        <!-- bottom content start here -->
        <section id="bottom-content">
            <div class="row">
            </div>
        </section>
        <!-- bottom content end here -->
<!---->
<!--        --><?php
//        include("footer.php");
//        ?>

<!--        <script>$('#noscript').remove();</script>-->
        </body>
        </html>