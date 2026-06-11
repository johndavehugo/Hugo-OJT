<?php

require_once dirname(__DIR__) . '/../config/db_connect.php';

class StudentsController {
    private $con;

    public function __construct() {
        global $con;
        $this->con = $con;
    }

    /**
     * @param array
     * @return array 
     */

    public function getStudents() {
        try {
            $stmt = $this->con->prepare("SELECT * FROM tblstudents");
            $stmt->execute();
            $students = $stmt->fetchAll();
            return ['status' => 'success', 'data' => $students];
        } catch (PDOException $e) {
            return ['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()];
        }
    }

    public function getStudentById($id) {
        try {
            $stmt = $this->con->prepare("SELECT * FROM tblstudents WHERE id = ?");
            $stmt->execute([$id]);
            $student = $stmt->fetch();
            if ($student) {
                return ['status' => 'success', 'data' => $student];
            } else {
                return ['status' => 'error', 'message' => 'Students not found.'];
            }
        } catch (PDOException $e) {
            return ['status' => 'error', 'message' => 'Database error: ' . 
            $e->getMessage()];
        }
    }

    public function addStudent(array $data) {
        $fullname           = trim($data['full_name'] ?? '');
        $grade              = trim($data['grade'] ?? '');
        $section            = trim($data['section'] ?? '');

        if (empty($fullname) || empty($grade) || empty($section)) {
            return ['status' => 'error', 'message' => 'All fields are required.'];
        }

        $sql = "INSERT INTO tblstudents
                   (fullname, grade, section)
                VALUES
                   (?, ?, ?)";
        try {
            $ins = $this->con->prepare($sql);
            $ins->execute([$fullname, $grade, $section]);

            return ['status' => 'success', 'message' => 'Student has been added.'];
        } catch (PDOException $e) {
            return ['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()];
        }
    }

    public function editStudent(array $data) {
        $id                 = trim($data['id'] ?? '');
        $full_name          = trim($data['full_name'] ?? '');
        $grade              = trim($data['grade'] ?? '');
        $section            = trim($data['section'] ?? '');
        
        if (empty($id) || empty($full_name) || empty($grade) || empty($section)) {
            return ['status' => 'error', 'message' => 'All fields are required.'];
        }

        $params = [$full_name, $grade, $section];
        
        $sql = "UPDATE tblstudents SET fullname = ?, grade = ?, section = ? WHERE id = ?";
        
        $params[] = $id;

        try {
            $stmt = $this->con->prepare($sql);
            $stmt->execute($params);

            if ($stmt->rowCount() > 0) {
                return ['status' => 'success', 'message' => 'Student updated successfully.'];
            } else {
                return ['status' => 'error', 'message' => 'No changes were made or student not found.'];
            }
        } catch (PDOException $e) {
            return ['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()];
        }
    }

    public function deleteStudent($id) {
        try {
            $stmt = $this->con->prepare("DELETE FROM tblstudents WHERE id = ?");
            $stmt->execute([$id]);
            return ['status' => 'success', 'message' => 'Student deleted successfully'];
        } catch (PDOException $e) {
            return ['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()];
        }
    }

}
