<?php require_once 'core/dbConfig.php'; ?>
<?php require_once 'core/models.php'; ?>
<?php
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recycle Bin</title>
    <style>
        table, th, td { border: 1px solid black; border-collapse: collapse; padding: 8px; }
        .photoContainer { background-color: ghostwhite; border: 1px solid gray; width: 300px; display: inline-block; margin: 10px; vertical-align: top; }
        .photoContainer img { width: 100%; }
        .photoContainer div { padding: 15px; }
        section { margin-bottom: 40px; }
    </style>
</head>
<body>
	<a href="homepage.php" style="font-size: 30px;">Home</a> <br>
    <a href="index.php" style="font-size: 30px;">Back To index</a>

    <section>
        <h2>Deleted Tutors</h2>
        <?php $deletedTutors = getDeletedTutors($pdo); ?>
        <?php if (count($deletedTutors) == 0) { ?>
            <p>No deleted tutors.</p>
        <?php } else { ?>
        <table>
            <tr>
                <th>Tutor ID</th><th>First Name</th><th>Last Name</th><th>Specialty</th><th>Deleted By</th><th>Date Deleted</th><th>Action</th>
            </tr>
            <?php foreach ($deletedTutors as $tutor) { ?>
            <tr>
                <td><?php echo $tutor['tutor_id']; ?></td>
                <td><?php echo htmlspecialchars($tutor['first_name']); ?></td>
                <td><?php echo htmlspecialchars($tutor['last_name']); ?></td>
                <td><?php echo htmlspecialchars($tutor['specialty']); ?></td>
				<td><?php echo htmlspecialchars($tutor['deleted_by']); ?></td>
				<td><?php echo $tutor['date_deleted']; ?></td>
                <td><a href="core/handleForms.php?restoreItem=1&type=tutor&id=<?php echo $tutor['tutor_id']; ?>">Restore</a></td>
            </tr>
            <?php } ?>
        </table>
        <?php } ?>
    </section>

    <section>
        <h2>Deleted Students</h2>
        <?php $deletedStudents = getDeletedStudents($pdo); ?>
        <?php if (count($deletedStudents) == 0) { ?>
            <p>No deleted students.</p>
        <?php } else { ?>
        <table>
            <tr>
                <th>Student ID</th><th>First Name</th><th>Last Name</th><th>Email</th><th>Deleted By</th><th>Date Deleted</th><th>Action</th>
            </tr>
            <?php foreach ($deletedStudents as $student) { ?>
            <tr>
                <td><?php echo $student['student_id']; ?></td>
                <td><?php echo htmlspecialchars($student['first_name']); ?></td>
                <td><?php echo htmlspecialchars($student['last_name']); ?></td>
                <td><?php echo htmlspecialchars($student['email']); ?></td>
				<td><?php echo htmlspecialchars($student['deleted_by']); ?></td>
				<td><?php echo $student['date_deleted']; ?></td>
                <td><a href="core/handleForms.php?restoreItem=1&type=student&id=<?php echo $student['student_id']; ?>">Restore</a></td>
            </tr>
            <?php } ?>
        </table>
        <?php } ?>
    </section>

    <section>
        <h2>Deleted Photos</h2>
        <?php $deletedPhotos = getDeletedPhotos($pdo); ?>
        <?php if (count($deletedPhotos) == 0) { ?>
            <p>No deleted photos.</p>
        <?php } else { ?>
        <?php foreach ($deletedPhotos as $photo) { ?>
        <div class="photoContainer">
            <img src="RecycleBin/<?php echo $photo['photo_name']; ?>" alt="">
            <div>
                <p><i><?php echo $photo['date_added']; ?></i></p>
                <h4><?php echo htmlspecialchars($photo['descriptions']); ?></h4>
				<p>Deleted by: <?php echo htmlspecialchars($photo['deleted_by']); ?></p>
				<p>Date Deleted: <?php echo $photo['date_deleted']; ?></p>
                <a href="core/handleForms.php?restoreItem=1&type=photo&id=<?php echo $photo['photo_id']; ?>">Restore</a>
            </div>
        </div>
        <?php } ?>
        <?php } ?>
    </section>
</body>
</html>
