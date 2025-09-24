<?php
// กำหนดค่า Access-Control-Allow-Origin ให้เครื่องอื่น ๆ สามารถเรียกใช้งานหน้านี้ได้
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: OPTIONS,GET,POST,PUT,DELETE");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// ตั้งค่าการเชื่อมต่อฐานข้อมูล
$link = mysqli_connect('localhost', 'thodsaphon', 'macggg925', 'thodsaphon');
mysqli_set_charset($link, 'utf8');

$requestMethod = $_SERVER["REQUEST_METHOD"];
$data = file_get_contents('php://input');
$result = json_decode($data, true);

if ($requestMethod == 'GET') {
    // ตรวจสอบว่ามีการส่งค่า course_code มาหรือไม่
    if (isset($_GET['course_code']) && !empty($_GET['course_code'])) {
        $course_code = $_GET['course_code'];
        $sql = "SELECT e.course_code, e.student_code, s.student_name, e.point
                FROM exam_results e
                LEFT JOIN students s ON e.student_code = s.student_code
                WHERE e.course_code = '$course_code'";
    } else {
        $sql = "SELECT e.course_code, e.student_code, s.student_name, e.point
                FROM exam_results e
                LEFT JOIN students s ON e.student_code = s.student_code";
    }

    $query = mysqli_query($link, $sql);
    $arr = array();
    while ($row = mysqli_fetch_assoc($query)) {
        if (is_null($row['student_name'])) {
            $arr[] = array(
                "course_code" => $row['course_code'],
                "student_code" => $row['student_code'],
                "point" => $row['point'],
                "error" => "no student_code in students"
            );
        } else {
            $arr[] = $row;
        }
    }
    echo json_encode($arr);
}

// POST - เพิ่มข้อมูลใหม่
if ($requestMethod == 'POST') {
    if (!empty($result)) {
        $course_code = $result['course_code'];
        $student_code = $result['student_code'];
        $point = $result['point'];

        $sql = "INSERT INTO exam_results (course_code, student_code, point) 
                VALUES ('$course_code', '$student_code', '$point')";
        $query = mysqli_query($link, $sql);

        if ($query) {
            echo json_encode(['status' => 'ok', 'message' => 'Insert Data Complete']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Insert Failed']);
        }
    }
}

// PUT - แก้ไขข้อมูล
if ($requestMethod == 'PUT') {
    if (isset($_GET['course_code']) && isset($_GET['student_code'])) {
        $course_code = $_GET['course_code'];
        $student_code = $_GET['student_code'];

        $new_course_code = $result['course_code'];
        $new_student_code = $result['student_code'];
        $point = $result['point'];

        $sql = "UPDATE exam_results 
                SET course_code = '$new_course_code', student_code = '$new_student_code', point = '$point'
                WHERE course_code = '$course_code' AND student_code = '$student_code'";
        try {
            $query = mysqli_query($link, $sql);
            echo json_encode(['status' => 'ok', 'message' => 'Update Data Complete']);
        } catch (Exception $e) {
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'course_code and student_code required']);
    }
}

// DELETE - ลบข้อมูล
if ($requestMethod == 'DELETE') {
    if (isset($_GET['course_code']) && isset($_GET['student_code'])) {
        $course_code = $_GET['course_code'];
        $student_code = $_GET['student_code'];

        $sql = "DELETE FROM exam_results WHERE course_code = '$course_code' AND student_code = '$student_code'";
        try {
            $query = mysqli_query($link, $sql);
            echo json_encode(['status' => 'ok', 'message' => 'Delete Data Complete']);
        } catch (Exception $e) {
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'course_code and student_code required']);
    }
}
?>
