<?php
// app/models/StudentModel.php

require_once __DIR__ . '/../../config/DataBase.php';

class StudentModel {

    // Khai báo các thuộc tính
    public $student_id;
    public $fullname;
    public $email;
    public $phone;
    public $class_code;
    public $class_name;
    public $major_name;

    private $db;

    // Hàm khởi tạo
    public function __construct(
        DataBase $db,
        $id = null,
        $fullname = '',
        $email = '',
        $phone = '',
        $class_code = ''
    ) {
        $this->db = $db;
        $this->student_id = $id;
        $this->fullname = $fullname;
        $this->email = $email;
        $this->phone = $phone;
        $this->class_code = $class_code;
    }


    // ========================================================
    // LẤY DANH SÁCH VÀ TÌM KIẾM SINH VIÊN
    // ========================================================

    public function all($class_code_filter = null, $keyword = '') {

    $pdo = $this->db->getConnection();

    $sql = "SELECT s.*, c.class_name, m.major_name
            FROM students s
            JOIN classes c ON s.class_code = c.class_code
            JOIN majors m ON c.major_code = m.major_code";

    $conditions = [];
    $params = [];

    // Giữ chức năng lọc theo lớp từ menu bên trái
    if ($class_code_filter !== null && $class_code_filter !== '') {

        $conditions[] = "s.class_code = :class_code";

        $params[':class_code'] = $class_code_filter;
    }

    // Loại bỏ khoảng trắng thừa
    $keyword = trim($keyword);

    // Tìm kiếm theo họ tên, MSSV, tên lớp hoặc mã lớp
    if ($keyword !== '') {

        $keyword = str_replace(
            ['!', '%', '_'],
            ['!!', '!%', '!_'],
            $keyword
        );

        // Các điều kiện tìm kiếm
        $conditions[] = "(
            s.fullname LIKE :keyword_name ESCAPE '!'
            OR s.student_id LIKE :keyword_id ESCAPE '!'
            OR c.class_name LIKE :keyword_class ESCAPE '!'
            OR s.class_code LIKE :keyword_class_code ESCAPE '!'
        )";

        $params[':keyword_name'] = '%' . $keyword . '%';
        $params[':keyword_id'] = '%' . $keyword . '%';
        $params[':keyword_class'] = '%' . $keyword . '%';
        $params[':keyword_class_code'] = '%' . $keyword . '%';
    }

    // Kết hợp các điều kiện
    if ($conditions) {

        $sql .= ' WHERE ' . implode(' AND ', $conditions);
    }

    // Sắp xếp theo mã số sinh viên
    $sql .= ' ORDER BY s.student_id DESC';

    $stmt = $pdo->prepare($sql);

    // Gán giá trị cho các tham số
    foreach ($params as $name => $value) {

        $stmt->bindValue($name, $value, PDO::PARAM_STR);
    }

    $stmt->execute();

    // Tạo danh sách sinh viên
    $list = [];

    foreach ($stmt->fetchAll() as $row) {

        $st = new StudentModel(
            $this->db,
            $row['student_id'],
            $row['fullname'],
            $row['email'],
            $row['phone'],
            $row['class_code']
        );

        $st->class_name = $row['class_name'];
        $st->major_name = $row['major_name'];

        $list[] = $st;
    }

    return $list;
}



    // Tìm sinh viên theo mã số sinh viên
    public function findById($id) {

        $pdo = $this->db->getConnection();

        $sql = "SELECT s.*, c.class_name, m.major_name
                FROM students s
                JOIN classes c ON s.class_code = c.class_code
                JOIN majors m ON c.major_code = m.major_code
                WHERE s.student_id = :id LIMIT 1";

        $stmt = $pdo->prepare($sql);

        $stmt->bindValue(':id', $id, PDO::PARAM_STR);

        $stmt->execute();

        $row = $stmt->fetch();

        // Không tìm thấy sinh viên
        if (!$row) return null;

        // Tạo đối tượng sinh viên
        $st = new StudentModel(
            $this->db,
            $row['student_id'],
            $row['fullname'],
            $row['email'],
            $row['phone'],
            $row['class_code']
        );

        $st->class_name = $row['class_name'];

        $st->major_name = $row['major_name'];

        return $st;
    }


    // Thêm mới hoặc cập nhật sinh viên
    public function save($is_update = false) {

        $pdo = $this->db->getConnection();

        if ($is_update) {

            // Cập nhật thông tin sinh viên
            $sql = "UPDATE students
                    SET fullname = :fullname,
                        email = :email,
                        phone = :phone,
                        class_code = :class_code
                    WHERE student_id = :id";

        } else {

            // Thêm sinh viên mới
            $sql = "INSERT INTO students
                    (student_id, fullname, email, phone, class_code)
                    VALUES
                    (:id, :fullname, :email, :phone, :class_code)";
        }

        $stmt = $pdo->prepare($sql);

        $stmt->bindValue(
            ':id',
            $this->student_id,
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':fullname',
            $this->fullname,
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':email',
            $this->email,
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':phone',
            $this->phone,
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':class_code',
            $this->class_code,
            PDO::PARAM_STR
        );

        return $stmt->execute();
    }


    // Xóa sinh viên
    public function delete() {

        if (!$this->student_id) return false;

        $pdo = $this->db->getConnection();

        $stmt = $pdo->prepare(
            "DELETE FROM students WHERE student_id = :id"
        );

        $stmt->bindValue(
            ':id',
            $this->student_id,
            PDO::PARAM_STR
        );

        return $stmt->execute();
    }
}