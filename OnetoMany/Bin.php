<?php require_once 'core/dbConfig.php'; ?>
<?php require_once 'core/models.php'; ?>
<?php  
if (!isset($_SESSION['username'])) {
	header("Location: login.php");
}
?>
<html>
<head>
    <meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Recycle Bin</title>
</head>
<body>
    <a href="Images.php">Back To Images</a>
    <?php $getAllPhotos = getBinnedPhotos($pdo); ?>
	<?php foreach ($getAllPhotos as $row) { ?>

	<div class="images" style="display: flex; justify-content: center; margin-top: 25px;">
		<div class="photoContainer" style="background-color: ghostwhite; border-style: solid; border-color: gray;width: 50%;">

			<img src="RecycleBin/<?php echo $row['photo_name']; ?>" alt="" style="width: 100%;">

			<div class="photoDescription" style="padding:25px;">
				<a href="profile.php?username=<?php echo $row['username']; ?>"><h2><?php echo $row['username']; ?></h2></a>
				<p><i><?php echo $row['date_added']; ?></i></p>
				<h4><?php echo $row['descriptions']; ?></h4>

				<?php if ($_SESSION['username'] == $row['username']) { ?>
                    <a href="core/handleForms.php?restorePhotoBtn=1&photo_id=<?php echo $row['photo_id']; ?>">Restore</a>
				<?php } ?>
			</div>
		</div>
	</div>
	<?php } ?>
</body>
</html>