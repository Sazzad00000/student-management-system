<?php

class SessionManager {
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function isLoggedIn() {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }

    public function login($username) {
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $username;
    }

    public function logout() {
        session_destroy();
    }

    public function protectPage() {
        if (!$this->isLoggedIn()) {
            header('Location: login.php');
            exit;
        }
    }
}

class FileManager {
    private $filePath;

    public function __construct($filePath) {
        $this->filePath = $filePath;
    }

    public function readData() {
        if (file_exists($this->filePath)) {
            $content = file_get_contents($this->filePath);
            return json_decode($content, true) ?? [];
        }
        return [];
    }

    public function writeData($data) {
        file_put_contents($this->filePath, json_encode($data, JSON_PRETTY_PRINT));
    }
}

class User {
    private $fileManager;

    public function __construct() {
        $this->fileManager = new FileManager('users.json');
    }

    public function authenticate($username, $password) {
        $users = $this->fileManager->readData();
        foreach ($users as $user) {
            if ($user['username'] === $username && $user['password'] === $password) {
                return true;
            }
        }
        return false;
    }
}

class Student {
    private $fileManager;
    private $students;

    public function __construct() {
        $this->fileManager = new FileManager('students.json');
        $this->students = $this->fileManager->readData();
    }

    public function getAll() {
        return $this->students;
    }

    public function add($name, $age, $email, $course) {
        $id = count($this->students) + 1;
        $this->students[] = [
            'id' => $id,
            'name' => $name,
            'age' => (int)$age,
            'email' => $email,
            'course' => $course
        ];
        $this->fileManager->writeData($this->students);
    }

    public function edit($id, $name, $age, $email, $course) {
        foreach ($this->students as &$student) {
            if ($student['id'] == $id) {
                $student['name'] = $name;
                $student['age'] = (int)$age;
                $student['email'] = $email;
                $student['course'] = $course;
                break;
            }
        }
        $this->fileManager->writeData($this->students);
    }

    public function delete($id) {
        $this->students = array_filter($this->students, function($student) use ($id) {
            return $student['id'] != $id;
        });
        // Re-index IDs
        $this->students = array_values($this->students);
        foreach ($this->students as $key => &$student) {
            $student['id'] = $key + 1;
        }
        $this->fileManager->writeData($this->students);
    }

    public function getById($id) {
        foreach ($this->students as $student) {
            if ($student['id'] == $id) {
                return $student;
            }
        }
        return null;
    }
}
