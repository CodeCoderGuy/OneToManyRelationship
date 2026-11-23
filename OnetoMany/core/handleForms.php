<?php
require_once 'dbConfig.php';
require_once 'models.php';
require_once 'validate.php';
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (isset($_POST['insertNewTutor'])) {
    $firstName = sanitizeInput(trim($_POST['firstName']));
    $lastName = sanitizeInput(trim($_POST['lastName']));
    $email = sanitizeInput(trim($_POST['email']));
    $phone_number = sanitizeInput(trim($_POST['phone_number']));
    $specialty = sanitizeInput(trim($_POST['specialty']));

    if (!empty($firstName) && !empty($lastName) && !empty($email) && !empty($phone_number) && !empty($specialty)) {
    $query = insertTutor($pdo, $firstName, $lastName, $email, $phone_number, $specialty, $_SESSION['username']);
    
        if ($query) {
            header("Location: ../index.php");
        } else {
            echo "Error inserting tutor.";
        }
    } else {
        echo "Please fill in all required fields.";
    }    

}
if (isset($_POST['deleteTutorBtn'])) {
    $query = deleteTutor($pdo, $_GET['tutor_id']);
    
    if ($query) {
        $_SESSION['message'] = "Student deleted successfully by " . $_SESSION['username'] . ".";
        header("Location: ../index.php");
    } else {
        echo "Error deleting tutor.";
    }
}

if (isset($_POST['editTutorBtn'])) {
    $tutor_id = $_POST['tutor_id'];
	$firstName = sanitizeinput(trim($_POST['firstName']));
	$lastName = sanitizeInput(trim($_POST['lastName']));
	$email = sanitizeInput(trim($_POST['email']));
	$phone_number = sanitizeInput(trim($_POST['phone_number']));
	$specialty = sanitizeInput(trim($_POST['specialty']));


	if (!empty($tutor_id) && !empty($firstName) && !empty($lastName) && !empty($email) && !empty($phone_number) && !empty($specialty)) {

		$query = updateTutor($pdo, $tutor_id, $firstName, $lastName, $email, $phone_number, $specialty, $_SESSION['username']);

		if ($query) {
            $_SESSION['message'] = "Tutor updated successfully by " . $_SESSION['username'] . ".";
			header("Location: ../index.php");
            
		}
		else {
			echo "Update failed";
		}

	}
	else {
		echo "Make sure that no fields are empty";
	}

}

if (isset($_POST["insertStudentBtn"])) {
    $firstName = sanitizeInput(trim($_POST["firstName"]));
    $lastName = sanitizeInput(trim($_POST['lastName']));
    $email = sanitizeInput(trim($_POST['email']));
    $phone_number = sanitizeInput(trim($_POST['phone_number']));
   $query = insertStudent($pdo, $firstName, $lastName, $email, $phone_number, $_GET["tutor_id"], $_SESSION['username']);
    if ($query) {
        header("Location: ../viewStudents.php?tutor_id=" . $_GET['tutor_id']);
    } else {
        echo "Error inserting student.";
    }
}

if (isset($_POST["editStudentBtn"])) {
    $firstName = sanitizeInput(trim($_POST["firstName"]));
    $lastName = sanitizeInput(trim($_POST['lastName']));
    $email = sanitizeInput(trim($_POST['email']));
    $phone_number = sanitizeInput(trim($_POST['phone_number']));
        $query = updateStudent($pdo, $firstName,$lastName, $email, $phone_number, $_SESSION['username'], $_POST['student_id']);
        if ($query) {
            $student = getStudent($pdo, $_POST['student_id']);
            $_SESSION['message'] = "Student updated successfully by " . $_SESSION['username'] . ".";
            header("Location: ../viewStudents.php?tutor_id=" . (int)$_POST['tutor_id']);
        } else {
            echo "Error updating student.";
        }
} 



if (isset($_POST["deleteStudentBtn"])) {
    $student = getStudent($pdo, $_GET["student_id"]);
    $query = deleteStudent($pdo, $_GET["student_id"]);
    if ($query) {
        $_SESSION['message'] = "Student deleted successfully by " . $_SESSION['username'] . ".";
         header("Location: ../viewStudents.php?tutor_id=" . (int)$student['tutor_id']);
    }
    else {
        echo "Error deleting student.";
    }
}

if (isset($_POST["insertNewUser"])) {
    $username = sanitizeInput(trim($_POST["username"]));
    $pass_word = sanitizeInput(trim($_POST["pass_word"]));

    if (!empty($username) && !empty($pass_word)) {
        if (validatePassword($pass_word)){
            $query = insertNewUser($pdo, $username, sha1($pass_word));

             if ($query) {
                header("Location: ../index.php");
            } else {
                $_SESSION['message'] = "Error inserting user.";
                header("Location: ../register.php");
            }
        } else {
            $_SESSION['message'] = "Password must be 8 characters long and have uppercase, lowercase, and numbers";
            header('Location: ../register.php');
        }   
    } else {
        $_SESSION['message'] = "Please fill in all required fields.";
        header("Location: ../register.php");
    }
    
}

if (isset($_POST["loginUser"])) {
    $username = sanitizeInput(trim($_POST["username"]));
    $pass_word = sanitizeInput(trim(sha1($_POST["pass_word"])));

    if (!empty($username) && !empty($pass_word)) {
        $query = loginUser($pdo, $username, $pass_word);

        if ($query) {
            header("Location: ../homepage.php");
        } else {
            $_SESSION['message'] = "Invalid username or password.";
            header("Location: ../login.php");
        }
    } else {
        $_SESSION['message'] = "Please fill in all required fields.";
        header("Location: ../login.php");
    }
}

if (isset($_GET["logout"])) {
    unset($_SESSION["username"]);
    header("Location: ../homepage.php");
}

if (isset($_GET["deleteUser"])) {
    $sql = "DELETE FROM passwords WHERE user_id = ?";
    $stmt = $pdo->prepare($sql);
    $query = $stmt->execute([$_GET["deleteUser"]]);
    if ($query) {
        header("Location: ../homepage.php");
        exit;
    } else {

}
}

if (isset($_POST['insertPhotoBtn'])) {

	// Get Description
	$description = $_POST['photoDescription'];

	// Get file name
	$fileName = $_FILES['image']['name'];

	// Get temporary file name
	$tempFileName = $_FILES['image']['tmp_name'];

	// Get file extension
	$fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);

	// Generate random characters for image name
	$uniqueID = sha1(md5(rand(1,9999999)));

	// Combine image name and file extension
	$imageName = $uniqueID.".".$fileExtension;

	// If we want edit a photo
	if (isset($_POST['photo_id'])) {
		$photo_id = $_POST['photo_id'];
	}
	else {
		$photo_id = "";
	}

	// Save image 'record' to database
	$saveImgToDb = insertPhoto($pdo, $imageName, $_SESSION['username'], $description, $photo_id);

	// Store actual 'image file' to images folder
	if ($saveImgToDb) {

		// Specify path
		$folder = "../images/".$imageName;

		// Move file to the specified path 
		if (move_uploaded_file($tempFileName, $folder)) {
			header("Location: ../Images.php");
		}
	}

}

if (isset($_GET["deletePhotoBtn"])) {
    $photo = getPhotoById($pdo, $_GET["photo_id"]);

    $source = "../Images/" . $photo['photo_name'];
    $destination = "../RecycleBin/" . $photo['photo_name'];
    if (rename($source, $destination)) {
        $sql = "UPDATE photos SET is_binned = 1 WHERE photo_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$_GET["photo_id"]]);

        header("Location: ../Images.php");
        exit;
    } else {
        $_SESSION['message'] = "Error moving file to bin.";
        header("Location: ../Images.php");
    }
}

if (isset($_GET["restorePhotoBtn"])) {
    $photo = getPhotoById($pdo, $_GET["photo_id"]);

    $source = "../RecycleBin/" . $photo['photo_name'];
    $destination = "../Images/" . $photo['photo_name'];

    if (rename($source, $destination)) {
        $sql = "UPDATE photos SET is_binned = 0 WHERE photo_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$_GET["photo_id"]]);
        header("Location: ../Bin.php");
        exit;
    } else {
        $_SESSION['message'] = "Error restoring file.";
    }
}
