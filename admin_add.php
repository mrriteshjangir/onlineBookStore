<?php
	session_start();
	if((!isset($_SESSION['manager'])  && !isset($_SESSION['expert']))){
		header("Location:index.php");
	}
	$title = "Add new book";
	require "./template/header.php";
	require "./functions/database_functions.php";
	$conn = db_connect();

	if(isset($_POST['add'])){
		$isbn = "BN".round(microtime(true));
		
		$title = trim($_POST['title']);
		$title = mysqli_real_escape_string($conn, $title);

		$author = trim($_POST['author']);
		$author = mysqli_real_escape_string($conn, $author);
		
		$descr = trim($_POST['descr']);
		$descr = mysqli_real_escape_string($conn, $descr);
		
		$price = floatval(trim($_POST['price']));
		$price = mysqli_real_escape_string($conn, $price);
		
		$category = trim($_POST['category']);
		$category = mysqli_real_escape_string($conn, $category);

		$stock = trim($_POST['stock']);
		$stock = mysqli_real_escape_string($conn, $stock);


		// add image
		if(isset($_FILES['image']) && $_FILES['image']['name'] != ""){
			
			$temp = explode(".",$_FILES['image']['name']);
			$newName = "BOOK-".round(microtime(true)).".".end($temp);

			$directory_self = str_replace(basename($_SERVER['PHP_SELF']), '', $_SERVER['PHP_SELF']);
			$uploadDirectory = $_SERVER['DOCUMENT_ROOT'] . $directory_self . "bootstrap/img/";
			$uploadDirectory .= $newName;
			move_uploaded_file($_FILES['image']['tmp_name'], $uploadDirectory);
		}

			
		$query = "INSERT INTO books VALUES ('" . $isbn . "', '" . $title . "', '" . $author . "', '" . $newName . "', '" . $descr . "', '" . $price . "', '" . $category . "',".$stock.")";
		$result = mysqli_query($conn, $query);
		if(!$result){
			echo "Can't add new data " . mysqli_error($conn);
			exit;
		} else {
			echo "<script>alert('Book added');</script>";
			header("Location: admin_book.php");
		}
	}
	
	if (isset($_SESSION['manager']) && $_SESSION['manager'] == true) {
		echo '
		<div>
			<a href="admin_signout.php" class="btn btn-danger"><span class="glyphicon glyphicon-off"></span>&nbsp;Logout</a>
			<a href="admin_book.php" class="btn btn-primary"><span class="glyphicon glyphicon-book"></span>&nbsp;Books</a>
			<a href="admin_publishers.php" class="btn btn-primary"><span class="glyphicon glyphicon-paperclip"></span>&nbsp;Author</a>
			<a href="admin_categories.php" class="btn btn-primary"><span class="glyphicon glyphicon-list-alt"></span>&nbsp;Categories</a>
			<a href="orders.php" class="btn btn-primary"><span class="glyphicon glyphicon-list-alt"></span>&nbsp;Orders</a>
			<a class="btn btn-primary" href="admin_add.php"><span class="glyphicon glyphicon-plus"></span>&nbsp;Add Book</a>
			<input class="btn btn-primary" action="action" onclick="window.history.go(-1); return false;" type="submit" value="Back" />
		</div>';
	}
?>
	<form method="post" action="admin_add.php" enctype="multipart/form-data">
		<table class="table">
			<tr>
				<th>Title</th>
				<td><input type="text" name="title" required></td>
			</tr>
			<tr>
				<th>Author</th>
				<td>
					<select type="text" name="author" required>
					<?php
						$sql = "SELECT * FROM author";
						$result = $conn->query($sql);
						if ($result->num_rows > 0) {
						  while($row = $result->fetch_assoc()) {
						  	echo'
						  	<option value="'.$row["author_name"].'">'.$row["author_name"].'</option>
						  	';
						  }
						}?>
					</select>
				</td>
			</tr>
			<tr>
				<th>Image</th>
				<td><input type="file" name="image"></td>
			</tr>
			<tr>
				<th>Description</th>
				<td><textarea name="descr" cols="40" rows="5"></textarea></td>
			</tr>
			<tr>
				<th>Price</th>
				<td><input type="number" name="price" required></td>
			</tr>
			<tr>
				<th>Category</th>
				<td>
					<select type="text" name="category" required>
					<?php
						$sql = "SELECT * FROM category";
						$result = $conn->query($sql);
						if ($result->num_rows > 0) {
						  while($row = $result->fetch_assoc()) {
						  	echo'
						  	<option value="'.$row["categoryid"].'">'.$row["category_name"].'</option>
						  	';
						  }
						}?>
					</select>
				</td>
			</tr>
			<tr>
				<th>Stock</th>
				<td><input type="number" name="stock" required></td>
			</tr>
		</table>
		<input type="submit" name="add" value="Add new book" class="btn btn-primary">
		<input type="reset" value="cancel" class="btn btn-default">
	</form>
	<br/>
<?php
	if(isset($conn)) {mysqli_close($conn);}
	require_once "./template/footer.php";
?>