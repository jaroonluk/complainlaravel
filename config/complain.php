<?php

return [

    'public_url' => env('PUBLIC_BASE_URL', 'https://e.sc.kku.ac.th/complain'),

    'suggestion_notify_email' => env('SUGGESTION_NOTIFY_EMAIL', 'sangka@kku.ac.th'),

    'admin_notify_email' => env('ADMIN_NOTIFY_EMAIL', 'tharph@kku.ac.th'),

    'review_admin_email' => env('REVIEW_ADMIN_EMAIL', 'jaroonluk@kku.ac.th'),

    'assignment_editors' => [
        'jaroonluk@kku.ac.th',
        'sangka@kku.ac.th',
    ],

    'admin_emails' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env('GOOGLE_ADMIN_EMAILS', ''))
    ))),

    'satisfaction_url' => 'https://forms.gle/YF8hQdVKksnDF3Ha6',

    'sender_types' => [
        1 => 'บุคลากรภายนอกคณะวิทยาศาสตร์',
        2 => 'บุคลากรภายในคณะวิทยาศาสตร์',
        3 => 'นักศึกษาภายนอกคณะวิทยาศาสตร์',
        4 => 'นักศึกษาภายในคณะวิทยาศาสตร์',
    ],

    'category_order' => [1, 4, 8, 3, 7, 9, 5, 10, 6],

    'category_examples' => [
        1 => 'เช่น นโยบายหรือการตัดสินใจของหน่วยงาน',
        4 => 'เช่น ตารางสอน เนื้อหาวิชา หรือการวัดผล',
        8 => 'เช่น กิจกรรมหรือสวัสดิการนักศึกษา',
        3 => 'เช่น ห้องเรียน ไฟฟ้า น้ำ หรือความสะอาด',
        7 => 'เช่น ข่าวประชาสัมพันธ์หรือช่องทางติดต่อ',
        9 => 'เช่น ทุนวิจัยหรืออุปกรณ์วิจัย',
        5 => 'เช่น การปฏิบัติงานของบุคลากร',
        10 => 'เช่น การแข่งขันวิชาการหรือบริการวิชาการ',
        6 => 'เรื่องอื่นที่ไม่อยู่ในประเภทด้านบน',
    ],

];
