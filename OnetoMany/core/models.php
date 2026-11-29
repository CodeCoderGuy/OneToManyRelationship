<?php
require_once 'dbConfig.php';
function insertTutor($pdo, $firstName, $lastName, $email, $phone_number, $specialty, $added_by) {
    $sql = "INSERT INTO tutors (first_name, last_name, email, phone_number, specialty, added_by, updated_by)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$firstName, $lastName, $email, $phone_number, $specialty, $added_by, $added_by]);
}

function seeTutorsbyID($pdo, $tutor_id) {
    $sql = "SELECT * FROM tutors WHERE tutor_id = ? AND is_deleted = 0";
    $stmt = $pdo->prepare($sql);
    $executequery = $stmt->execute([$tutor_id]);
    if($executequery) {
        return $stmt->fetch();
    }
}

function seeAllTutors($pdo) {
    $sql = "SELECT * FROM tutors WHERE is_deleted = 0";
    $stmt = $pdo->prepare($sql);
    $executequery = $stmt->execute();   
    if($executequery) {
        return $stmt->fetchAll();
    }
}

function getTutor($pdo, $tutor_id) {
    $sql = "SELECT * FROM tutors WHERE tutor_id = ? AND is_deleted = 0";
    $stmt = $pdo->prepare($sql);
    if($stmt->execute([$tutor_id])) {
        return $stmt->fetch();
    }
}
function getStudent($pdo, $student_id) {
    $sql = "SELECT * FROM students WHERE student_id = ? and is_deleted = 0";
    $stmt = $pdo->prepare($sql);
    if($stmt->execute([$student_id])) {
        return $stmt->fetch();
    }
}
function updateTutor($pdo, $tutor_id, $firstName, $lastName, $email, $phone_number, $specialty, $updated_by) {
    $sql = "UPDATE tutors
            SET first_name = ?, last_name = ?, email = ?, phone_number = ?, specialty = ?, updated_by = ?
            WHERE tutor_id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$firstName, $lastName, $email, $phone_number, $specialty, $updated_by, $tutor_id]);
}

function deleteTutor($pdo, $tutor_id, $deleted_by) {
    $stmt = $pdo->prepare("UPDATE tutors SET is_deleted = 1, deleted_by = ?, date_deleted = NOW() WHERE tutor_id = ?");
    return $stmt->execute([$deleted_by, $tutor_id]);
}

function getStudentsbyTutor($pdo, $tutor_id) {
    $sql = "SELECT students.student_id, students.first_name, students.last_name, students.email, students.phone_number,
                   students.date_added, students.last_updated, students.added_by, students.updated_by, students.photo_name,
                   CONCAT(tutors.first_name, ' ', tutors.last_name) AS tutor_name
            FROM students
            JOIN tutors ON students.tutor_id = tutors.tutor_id
            WHERE students.tutor_id = ? AND students.is_deleted = 0
            ORDER BY students.last_name";
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute([$tutor_id])) {
        return $stmt->fetchAll();
    }
}

function insertStudent($pdo, $firstName, $lastName, $email, $phone_number, $tutor_id, $added_by, $photo_name) {
    $sql = "INSERT INTO students (first_name, last_name, email, phone_number, tutor_id, added_by, updated_by, photo_name)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$firstName, $lastName, $email, $phone_number, $tutor_id, $added_by, $added_by, $photo_name]);
}

function updateStudent($pdo, $firstName, $lastName, $email, $phone_number, $updated_by, $student_id) {
    $sql = "UPDATE students
            SET first_name = ?, last_name = ?, email = ?, phone_number = ?, updated_by = ?
            WHERE student_id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$firstName, $lastName, $email, $phone_number, $updated_by, $student_id]);
}

function deleteStudent($pdo, $student_id, $deleted_by) {
    $stmt = $pdo->prepare("UPDATE students SET is_deleted = 1, deleted_by = ?, date_deleted = NOW() WHERE student_id = ?");
    return $stmt->execute([$deleted_by, $student_id]);
}

function insertNewUser($pdo, $username, $pass_word) {
    $checkUserSql = "SELECT * FROM passwords WHERE username = ?";
    $checkUserSql = $pdo->prepare($checkUserSql);
    $checkUserSql->execute([$username]);
    if ($checkUserSql->rowCount() == 0) {
        $sql = "INSERT INTO passwords (username, pass_word) VALUES (?, ?)";
        $stmt = $pdo->prepare($sql);
        $executequery = $stmt->execute([$username, $pass_word]);
        if ($executequery) {
            $_SESSION['message'] = "User registered successfully!";
            return true;
        }
        else {
            $_SESSION["message"] = "Error registering user.";
        }

    } else {
        $_SESSION["message"] = "Username already exists.";
    }

}

function loginUser($pdo, $username, $pass_word) {
    $sql = "SELECT * FROM passwords WHERE username = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$username]);

    if ($stmt->rowCount() == 1){  
        $userInfoRow = $stmt->fetch();
        $userID = $userInfoRow['user_id'];
        $userDB = $userInfoRow['username'];
        $pass_wordDB = $userInfoRow['pass_word'];
    
        if ($pass_word = $pass_wordDB) {
            $_SESSION['user_id'] = $userID;
            $_SESSION['username'] = $userDB;
            $_SESSION['message'] = "Login successful!";
            return true;
        } 
        else {
            $_SESSION['message'] = 'Password is invalid, For User: "insert User" ' ;
        }
    }
    if ($stmt->rowCount() == 0){
        $_SESSION['message'] = 'User does not Exist, please register first';
    }
}



function getAllUsers($pdo) {
    $sql = "SELECT * FROM passwords";
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute()) {
        return $stmt->fetchAll();
    }
}

function getUserbyID($pdo, $user_id) {
    $sql = "SELECT * FROM passwords WHERE user_id = ?";
    $stmt = $pdo->prepare($sql);
    $executequery = $stmt->execute([$user_id]);
    if ($executequery) {
        return $stmt->fetch();
    }
}
function searchUsers($pdo, $searchTerm) {
    $sql = "SELECT * FROM passwords WHERE username LIKE ?";
    $stmt = $pdo->prepare($sql);
    $executequery = $stmt->execute(['%' . $searchTerm . '%']);
    if ($executequery) {
        return $stmt->fetchAll();
    }
}
function searchTutors($pdo, $searchTerm) {
    $sql = "SELECT * FROM tutors WHERE concat(first_name, last_name, email, phone_number, specialty) LIKE ?";
    $stmt = $pdo->prepare($sql);
    $executequery = $stmt->execute(['%' . $searchTerm . '%']);
    if ($executequery) {
        return $stmt->fetchAll();
    } 
}
function searchStudents($pdo, $searchTerm, $tutor_id) {
    $sql = "SELECT * FROM students 
            WHERE tutor_id = ? 
            AND concat_ws(' ', first_name, last_name, email, phone_number) LIKE ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$tutor_id, '%' . $searchTerm . '%']);
    return $stmt->fetchAll();
}

function checkIfExists($pdo, $first_name) {
    $response = array();
    $sql = 'SELECT FROM tutors WHERE first_name = ?';
    $stmt = $pdo->prepare($sql);

    if ($stmt->execute([$first_name])) {
        $infoArray = $stmt->fetch();
            if ($stmt->rowCount() > 0) {
                $response = array( "results"=> true, "status"=> "200", "InfoArray" => $infoArray);
            }
            else {
                $response = array("status"=> "400", "message"=> "Tutor/Student does not Exist from the Database" );

            }
    } return $response;
}

function getPhotoById($pdo, $photo_id) {
    $sql = "SELECT * FROM photos WHERE photo_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$photo_id]);
    return $stmt->fetch();
}

function getBinnedPhotos($pdo) {
    $sql = "SELECT * FROM photos WHERE is_binned = 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
}

function getDeletedTutors($pdo) {
    $stmt = $pdo->query("SELECT *, 'tutor' AS type FROM tutors WHERE is_deleted = 1");
    return $stmt->fetchAll();
}
function getDeletedStudents($pdo) {
    $stmt = $pdo->query("SELECT *, 'student' AS type FROM students WHERE is_deleted = 1");
    return $stmt->fetchAll();
}
function getDeletedPhotos($pdo) {
    $stmt = $pdo->query("SELECT *, 'photo' AS type FROM photos WHERE is_deleted = 1");
    return $stmt->fetchAll();
}
