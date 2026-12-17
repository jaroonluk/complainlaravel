<?php session_start();

include("header_N.php");
include("dbmain5.php");
include "classes/class.phpmailer.php"; // include the class name
$secret = "6Lc9f2IrAAAAAAMNrYD5QiC2uWPjbT7XiG-xx9FK";



    ?>
    <?php

    function smtpmailer($to, $from, $from_name, $subject, $body)
    {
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
        if (!$mail->Send()) {
            $error = 'Mail error: ' . $mail->ErrorInfo;
            return false;
        } else {
            $error = 'Message sent!';
            return true;
        }
    }

    ?>

    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@100..800&display=swap" rel="stylesheet">
    <style type="text/css">
        .require {
            /*height: 20px;*/
            /*color: #FF0000;*/
            padding-left: 5px;
            padding-right: 5px;
            font-size: 12px;
            line-height: 15px;
            /*width: 100px;*/
            float: none;
        }

        body {
            font-family: 'Sarabun', sans-serif;
            /*background-color: #f4f4f4;*/
            margin: 0;
            padding: 0;
        }

        .content-wrapper {
            /*width: 100%;*/
            /*margin: 0 auto;*/
            background-color: #ffffff;
            /*padding: 20px;*/
            /*box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);*/
            /*border-radius: 8px;*/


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
            /*width: 100%;*/
            /*padding: 10px;*/
            /*border: 1px solid #ccc;*/
            /*border-radius: 4px;*/
            /*box-sizing: border-box;*/
        }

        .form-control:focus {
            /*border-color: #66afe9;*/
            /*outline: none;*/
            /*box-shadow: 0 0 8px rgba(102, 175, 233, 0.6);*/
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

        /*.btn:hover {*/
        /*    background-color: #4cae4c;*/
        /*}*/

        .newsletter-box {
            /*display: flex;*/
            /*align-items: center;*/
            /*justify-content: center;*/
            /*min-height: 50vh;*/
            /*text-align: left;*/
            /*background-color: #ffffff; !* สีพื้นหลัง *!*/
            /*padding: 80px;*/
            /*border-radius: 50px;*/
        }

        /*.newsletter-box .title-line {*/
        /*    display: flex;*/
        /*    align-items: center;*/
        /*    font-size: 24px;*/
        /*    font-weight: bold;*/
        /*    color: #333;*/
        /*}*/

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


    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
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
    <section class="content-wrapper newsletter-box">
        <!--    <h3 class="title-line"><span>สายตรงคณบดี</span></h3>-->

        <h3 class="title-line">
        <span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            <i class="fas fa-envelope"></i> สายตรงคณบดี</span>


        </h3>

        <form role="form" action="" method="post" onsubmit="return chk_form()" enctype="multipart/form-data">
            <br>
            <fieldset>
                <div class="form-group form-inline">
                    <label for="cat_id" class="mr-2">ประเภทที่ร้องเรียน</label>
                    <select class="form-control-sm" name="cat_id" id="cat_id" style="width: 300px; height: 40px;" required>
                        <option>-เลือก-</option>
                        <option value="1">ด้านการบริหารจัดการ</option>
                        <option value="4">ด้านการจัดการเรียนการสอน</option>
                        <option value="8">ด้านการพัฒนานักศึกษา</option>
                        <option value="3">ด้านอาคารสถานที่และสาธารณูปโภค</option>
                        <option value="7">ด้านข่าวสารและการสื่อสารองค์กร</option>
                        <option value="9">ด้านสนับสนุนการวิจัย</option>
                        <option value="5">ด้านบุคลากร</option>
                        <option value="10">ด้านโอลิมปิกวิชาการและบริการวิชาการต่างๆ</option>
                        <option value="6">เสนอแนะอื่นๆ</option>
<!--                        <option value="2">ด้านการบริการสารสนเทศ Test</option>-->
                    </select>
                </div>

                <div class="form-group row">
                    <!--                <label for="cat_id" class="col-sm-2 col-form-label">ผู้ส่งเรื่อง</label>-->
                    <label for="name" class="col-sm-2 col-form-label">ผู้ส่งเรื่อง</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" name="name" style="width: 300px; height: 40px;">
                    </div>
                </div>


                <div class="form-group row">
                    <label class="col-sm-2 control-label" for="expiry-month">ประเภท</label>
                    <div class="col-sm-10">
                        <select class="form-control-sm" style="width: 300px; height: 40px;"> name="type_id">
                            <option>-เลือก-</option>
                            <option value="1">บุคลากรภายนอกคณะวิทยาศาสตร์</option>
                            <option value="2">บุคลากรภายในคณะวิทยาศาสตร์</option>
                            <option value="3">นักศึกษาภายนอกคณะวิทยาศาสตร์</option>
                            <option value="4">นักศึกษาภายในคณะวิทยาศาสตร์</option>
                        </select>
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-2 control-label">โทรศัพท์</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" name="tel"
                               placeholder="*หากประสงค์ให้ทางคณะฯ ติดต่อกลับ" style="width: 300px; height: 40px;">
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-2 control-label">อีเมล์</label>
                    <div class="col-sm-10">
                        <input type="email" class="form-control" name="email"
                               placeholder="*หากประสงค์ให้ทางคณะฯ ติดต่อกลับ" style="width: 300px; height: 40px;">
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-2 control-label">รูปภาพ<br>(ถ้ามี)</label>
                    <div class="col-sm-10">
                        <input accept=".jpg, .jpeg, .png" type='file'name="image" id="pictures">

                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-2 control-label">รายละเอียดเรื่องที่เสนอ</label>
                    <div class="col-sm-10">
                        <textarea class="form-control" id="textarea" style="width: 100%; height: 150px;"
                                  name="detail" required></textarea>
                    </div>
                </div>

                <!--            <div class="form-group">-->
                <!--                <label class="col-sm-5 control-label">รหัสป้องกัน spam</label>-->
                <!--                <div class="col-sm-7">-->
                <!--                    <div class="g-recaptcha" data-sitekey="6LdUHBATAAAAALd8fhJ9VDI3ueLkJbcVbe_qt6QL"></div>-->
                <!--                </div>-->
                <!--            </div>-->
                <div>
                    <div class="g-recaptcha" data-sitekey="6Lc9f2IrAAAAAKFC6q2IBk1D0MxBpgLKVwCsAx4n"></div>
                </div>

                <div class="form-group">
                    <div class="col-sm-12">
                        <button type="submit" class="btn btn-success mx-auto d-block">ส่งเรื่อง</button>
                    </div>
                </div>
            </fieldset>
        </form>
    </section>

    <?php

    //$database = new medoo3();
    if (isset($_POST['g-recaptcha-response'])) {
        $captcha = $_POST['g-recaptcha-response'];
        $verifyResponse = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret=' . $secret .'&response=' . $captcha);
        $responseData = json_decode($verifyResponse);
        // echo $responseData;
//
//        if (!$captcha) {
//            $_SESSION['error'] = "คุณไม่ได้ป้อน ReCAPTCHA อย่างถูกต้อง";
//            header('Location: dean-direct_sent_N.php');
//        }


//    isset($_POST["code_input"]) ? $code_input = test_input($_POST['code_input']) : $code_input = '';

        //echo "cat_id : ".$cat_id;
        //exit();

        echo "xxxx0001";
    if ($_POST['cat_id'] != "-เลือก-" ) {
//        and $responseData->success
echo "xxxx0002";
//exit();
//
//// กำหนดไดเรกทอรีปลายทาง
//        $targetDir = "uploadss/";
//
//// ตรวจสอบว่าแบบฟอร์มถูกส่งมาหรือไม่
//        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['image'])) {
//            $uploadOk = 1;
//            $imageFileType = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
//            $targetFile = $targetDir . basename($_FILES['image']['name']);
//
//            // ตรวจสอบว่าไฟล์เป็นภาพหรือไม่
//            if (getimagesize($_FILES['image']['tmp_name']) === false) {
//                echo "ไฟล์ที่อัปโหลดไม่ใช่ภาพ";
//                $uploadOk = 0;
//            }
//
//            // ตรวจสอบขนาดไฟล์ (จำกัดที่ 5MB)
//            if ($_FILES['image']['size'] > 5 * 1024 * 1024) {
//                echo "ขออภัย ไฟล์ของคุณมีขนาดใหญ่เกินไป";
//                $uploadOk = 0;
//            }
//
//            // ตรวจสอบนามสกุลไฟล์
//            $allowedExtensions = array('jpg', 'jpeg', 'png');
//            if (!in_array($imageFileType, $allowedExtensions)) {
//                echo "ขออภัย เฉพาะไฟล์ JPG, JPEG และ PNG เท่านั้นที่อนุญาต";
//                $uploadOk = 0;
//            }
//
//            // ตรวจสอบว่า $uploadOk ถูกตั้งค่าเป็น 0 หรือไม่
//            if ($uploadOk == 0) {
//                echo "ขออภัย ไม่สามารถอัปโหลดไฟล์ของคุณได้";
//            } else {
//                // พยายามย้ายไฟล์ที่อัปโหลดไปยังไดเรกทอรีปลายทาง
//                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
//                    echo "ไฟล์ " . htmlspecialchars(basename($_FILES['image']['name'])) . " ได้รับการอัปโหลดแล้ว";
//                } else {
//                    echo "ขออภัย เกิดข้อผิดพลาดในการอัปโหลดไฟล์ของคุณ";
//                }
//
//                $error = error_get_last();
//                echo 'Error: ' . $error['message'];
//
//            }
//        }

        $save_datess = date("YmdHis");
        $upfiles_approve='';

        // ตั้งค่า flag สำหรับการอัพโหลด  1  คืออัพโหลดได้  0 คือ อัพโหลดไม่ได้
        $uploadOk = 1;

        // ตำแหน่งอัพโหลดไฟล์
        $target_dir = "uploadss/";
        ///////////////////////////////////////////////
//        $perms = fileperms($target_dir);
//
//        if (($perms & 0x0080) == 0x0080) {
//            echo "โฟลเดอร์ '$target_dir' สามารถอัปโหลดไฟล์ได้<br>";
//        } else {
//            echo "โฟลเดอร์ '$target_dir' ไม่สามารถอัปโหลดไฟล์ได้<br>";
//        }
        /// ////////////////////////////////////////////////

        $target_file = $target_dir.basename($_FILES["image"]["name"]);
        // ตรวจสอบชนิดของไฟล์
        $fileType = pathinfo($target_file,PATHINFO_EXTENSION);

        // ตรวจสอบว่ามีไฟล์หรือไม่
        if(isset($_FILES["image"])) {
            $type_files = strrchr($_FILES["image"]["name"], ".");

            // ตรวจสอบขนาดของไฟล์ ไม่เกิน 2 MB
            if ($_FILES["image"]["size"] > 2048000) {
                //echo "ไฟล์มีขนาดใหญ่เกินไป";
                $uploadOk = 0;
            }

            //กำหนดชนิดของไฟล์ที่สามารถอัพโหลดได้
            $allowed_upload = array("jpg", "jpeg", "png");

            if (!in_array($fileType, $allowed_upload)) {
                //echo "ไฟล์ที่สามารถอัพโหลดได้ต้องเป็นชนิดไฟล์  .doc  , .docx  หรือ  .pdf  เท่านั้น";
                $uploadOk = 0;
            }
            echo "uploadOk : $uploadOk<br>";
            if ($uploadOk == 1) {
                echo "IMAGE001 : ".$upfiles_approve."<br>";
                // เมื่อผ่านการตรวจสอบขนาด และชนิดของไฟล์แล้ว ดำเนินการอัพโหลดไฟล์ไปยัง server
                if(move_uploaded_file($_FILES["image"]["tmp_name"],"uploadss/".$save_datess."_".$type_files))
                {
                    $upfiles_approve=$save_date."_".$type_files ;
                    echo "IMAGE002 : ".$upfiles_approve."<br>";
                }
            }
        }

                        $error = error_get_last();
                echo 'Error: ' . $error['message'];
        echo "IMAGE003 : ".$upfiles_approve."<br>";
        exit();
//-------------------------------- upload รูปภาพ ----------------------------------------------

//echo "cat_id : ".$_POST['cat_id'];
//exit();
        // if($_SESSION['security_code'] ==$code_input){
//            if ($response . success == true) {
        if ($responseData->success) {

            $msg = 'สามารถเข้าดูรายละเอียดเรื่องร้องเรียนได้ที่  http://www.sc.kku.ac.th/sci-eoffice';
            $subj = 'ระบบแจ้งเตือน มีข้อความเรื่องร้องเรียน เข้ามาใหม่ในระบบ sci-eoffice';
            //$to = $objSelect['email'];
//        $to = 'jaroonluk@kku.ac.th';  //tharph@kku.ac.th
            $to = 'tharph@kku.ac.th';
            $from = 'noreply@kku.ac.th';
            $name = 'คณะวิทยาศาสตร์';


            $save_date = date("YmdHis");
            $save_dates = explode(" ", $save_date);  //2022-10-28 12:39:05
            $save_dates1 = explode("-", $save_dates[0]);
            $save_dates2 = explode(":", $save_dates[1]);
            $idsearch = $save_dates1[0] . $save_dates1[1] . $save_dates1[2] . $save_dates2[0] . $save_dates2[1] . $save_dates2[2];  //2022110211265520221102112655
            // echo "xxxxx : ".$idsearch;
            $cat_id = $_POST['cat_id'];
            $detail = test_input($_POST['detail']);
            $topic = test_input($_POST['topic']);
            $name = test_input($_POST['name']);
            $type_id = test_input($_POST['type_id']);
            $address = test_input($_POST['address']);
            $tel = test_input($_POST['tel']);
            $email = test_input($_POST['email']);
            $tomaster = checkuserex($cat_id);
            // $tomaster="test3,114650";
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
                'tomaster' => "$tomaster",
                'write_date' => "$save_date",
                'file'=> "$fileTmpName",
                'idsearch' => "$idsearch"

            ));

            if ($result) {
                echo " <script>alert('ส่งข้อมูลเรียบร้อยแล้ว ! ท่านสามารถตรวจสอบสถานะคำร้องโดยใช้ เลขที่ข้อร้องเรียน :  $idsearch  ในการสืบค้นค่ะ'); </script><br> ";
                if ($email != "") {
                    ?>
                    <meta http-equiv="refresh"
                          content="0; url='https://e.sc.kku.ac.th/complain/sent_mail.php?email1=<?= $email ?>&idsearch=<?= $idsearch ?>&cat_id=<?= $cat_id ?>'"/>
                    <?php
                }


            } else {
                echo " <script>alert('ไม่สามารถบันทึกข้อมูลได้); </script><br> ";

            }


        } else {

            echo " <script>alert('คุณใส่รหัสตัวอักษรไม่ถูกต้องกรุณากรอกใหม่'); </script><br> ";
        }
    }else{
        echo " <script>alert('กรุณาเลือกประเภทที่ร้องเรียน !!'); </script><br> ";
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
    </body>
    </html>


<!--6LdIgGArAAAAAELkKtqSiKL5sjzEGMFxs-AW-NmE-->
<!--6LdIgGArAAAAAP7TfnvWc-QWE7KQDVVZwTEpmJGQ-->

<!--6Lc9f2IrAAAAAKFC6q2IBk1D0MxBpgLKVwCsAx4n-->
<!--6Lc9f2IrAAAAAAMNrYD5QiC2uWPjbT7XiG-xx9FK-->

