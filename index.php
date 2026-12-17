<meta http-equiv=Content-Type content="text/html; charset=utf-8">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Sarabun:ital,wght@0,200;1,100&display=swap" rel="stylesheet">

<style>
    table, th, td {
        border:0px solid black;
        border-collapse: collapse;
    }
    body {
        margin-left: 0px;
        margin-top: 0px;
        margin-right: 0px;
        margin-bottom: 0px;
    }
</style>




<style>
    body, h1, h2, h3, h4, h5, h6 {
        font-family: 'Sarabun', sans-serif;
    }
</style>

<style type="text/css">
    <!--
    .pp {
        font-size: 36px;
        font-weight: bold;
    }
    -->
</style>

<?php //session_start();

//include("header.php");
//include("dbmain5.php");
include('dbconnection.php');
include('function.php');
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

    $mail->SMTPOptions = array(
        'ssl' => array(
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        )
    );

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
<div class="eight column">
    <div class="row">
        <h3 class="title-line"><span>สายตรงคณบดี</span></h3></div>

    <div class="newsletter-box">
        <div class="row">
            <form class="twelve column" role="form" action="" method="post" onsubmit="return chk_form()">
                <fieldset>

                    <div class="form-group">
                        <label class="col-sm-3 control-label" for="expiry-month">ประเภทที่ร้องเรียน</label>
                        <div class="row">
                            <div class="row">
                                <div class="col-xs-4">
                                    <select class="form-control" name="cat_id">
                                        <option>-เลือก-</option>
                                        <option value="2">ด้านการบริการ</option>
                                        <option value="1">ด้านการบริหาร</option>
                                        <option value="3">ด้านอาคารสถานที่และสาธารณูปโภค</option>
                                        <option value="4">ด้านการจัดการเรียนการสอน</option>
                                        <option value="5">ด้านบุคลากร</option>
                                        <option value="6">เสนอแนะอื่นๆ</option>
                                    </select>
                                </div>

                            </div>
                        </div>
                    </div>



                    <div class="form-group">
                        <label class="col-sm-3 control-label">ผู้ส่งเรื่อง</label>
                        <div class="col-sm-9">
                            <input type="text"  name="name">
                            <!--                                    class="form-control"-->
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-sm-3 control-label" for="expiry-month">ประเภท</label>
                        <div class="row">
                            <div class="row">
                                <div class="col-xs-4">
                                    <select class="form-control" name="type_id">
                                        <option>-เลือก-</option>
                                        <option value="1">บุคลากรภายนอกคณะวิทยาศาสตร์</option>
                                        <option value="2">บุคลากรภายในคณะวิทยาศาสตร์</option>
                                        <option value="3">นักศึกษาภายนอกคณะวิทยาศาสตร์</option>
                                        <option value="4">นักศึกษาภายในคณะวิทยาศาสตร์</option>
                                    </select>
                                </div>

                            </div>
                        </div>
                    </div>

                    <!--                            <div class="form-group">-->
                    <!--                                <label class="col-sm-3 control-label">ที่อยู่</label>-->
                    <!--                                <div class="col-sm-9">-->
                    <!--                                    <textarea id="textarea" cols="45" rows="3" name="address"></textarea>-->
                    <!--                                </div>-->
                    <!--                            </div>-->

                    <div class="form-group">
                        <label class="col-sm-3 control-label">โทรศัพท์<br>
                            <!--                                    <font color="red"> [หากประสงค์ให้ทรงคณะฯติดต่อกลับ]</font>-->
                        </label>
                        <div class="col-sm-9">
                            <input type="text"  name="tel" placeholder="*หากประสงค์ให้ทางคณะฯ ติดต่อกลับ">
                        </div>
                    </div>

                    <!--                            class="form-control"-->

                    <div class="form-group">
                        <label class="col-sm-3 control-label">อีเมล์</label>
                        <div class="col-sm-9">
                            <input type="email"  name="email" placeholder="*หากประสงค์ให้ทางคณะฯ ติดต่อกลับ">
                        </div>
                    </div>

                    <!--                            <div class="form-group">-->
                    <!--                                <label class="col-sm-3 control-label">หัวข้อเรื่องร้องเรียน</label>-->
                    <!--                                <div class="col-sm-9">-->
                    <!--                                    <input type="text" class="form-control" name="topic">-->
                    <!--                                </div>-->
                    <!--                            </div>-->

                    <div class="form-group">
                        <label class="col-sm-3 control-label">รายละเอียดเรื่องที่เสนอ</label>
                        <div class="col-sm-9">
                                    <textarea class="form-control" id="textarea" cols="45" rows="5"
                                              name="detail"></textarea>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-sm-3 control-label">รหัสป้องกัน spam</label>
                        <div class="col-sm-4">
                            <!--
                              <input type="text" class="form-control" placeholder="Security Code" name="code_input">
                           <iframe name="a" src="http://www.sc.kku.ac.th/sciweb/pic_text.php"  frameborder="0" width="110" height="45" scrolling="no"></iframe>

                        <a href="http://www.sc.kku.ac.th/sciweb/pic_text.php" target="a">
                            <img src="https://sc5.kku.ac.th/sci-eoffice/complain/images/refresh.gif" width="10" height="10"  border="0" alt="เปลี่ยนภาพใหม่" /></a>
                           -->
                            <div class="g-recaptcha"
                                 data-sitekey="6LdUHBATAAAAALd8fhJ9VDI3ueLkJbcVbe_qt6QL"></div>
                        </div>

<!--                        <div class="g-recaptcha"-->
<!--                             data-sitekey="6LcxmxslAAAAAB1bCuRS5tufGSfKRT4gI8C1xpAo"></div>-->
<!--                    </div>-->


                    </div>
                    <div class="form-group">
                        <div class="col-sm-offset-3 col-sm-9">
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
    </div>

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
        $to = 'jaroonluk@kku.ac.th';
        $from = 'noreply@kku.ac.th';
        $name = 'คณะวิทยาศาสตร์';


        $save_date = date("YmdHis");
        $save_dates = explode(" ", $save_date);  //2022-10-28 12:39:05
        $save_dates1 = explode("-", $save_dates[0]);
        $save_dates2 = explode(":", $save_dates[1]);
        $idsearch= $save_dates1[0].$save_dates1[1].$save_dates1[2].$save_dates2[0].$save_dates2[1].$save_dates2[2];  //2022110211265520221102112655
        // echo "xxxxx : ".$idsearch;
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
            'write_date' => "$save_date",
            'idsearch' =>"$idsearch"

        ));
//		echo $database->last_query();
        //send mail
        //echo "TTTTTTTTTTTTT . ".$to;
        if ($result) {
            //  smtpmailer($to, $from, $name2, $subj, $msg);

            //-------------------------------------  email ------------------------------->
            if (smtpmailer($to, $from, $name, $subj, $msg)) {
                echo "ส่งผลแจ้งการดำเนินการเรียบร้อยแล้ว";
            }else //{
//                if (!smtpmailer($to, $from, $name, $subj, $msg, false)) {
//                    if (!empty($error)) echo $error;
//                } else {
//                    echo "<font color=red>**</font>ไม่สามารถส่งได้";
//                }
                // echo "<font color=red>**</font>ไม่สามารถส่งได้";

                //  }
                //-----------------------------------------
                echo " <script>alert('ส่งข้อมูลเรียบร้อยแล้ว ! ท่านสามารถตรวจสอบสถานะคำร้องโดยใช้รหัส :  $idsearch  ในการสืบค้นค่ะ'); </script><br> ";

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
<!-- top news end here -->

<!-- bottom content start here -->
<section id="bottom-content">
    <div class="row">
    </div>
</section>
<!-- bottom content end here -->

<?php
//include("footer.php");
?>

<script>$('#noscript').remove();</script>
</body>
</html>