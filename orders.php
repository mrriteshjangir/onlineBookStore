<?php
session_start();
if ((!isset($_SESSION['manager'])  && !isset($_SESSION['expert']))) {
	header("Location:index.php");
}
$title = "List book";
require_once "./template/header.php";
require_once "./functions/database_functions.php";
$conn = db_connect();
$resultC = getCust($conn);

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
<?php while ($rowC = mysqli_fetch_assoc($resultC)) { ?>
<div style="margin: 2% 0;border-radius:5px;box-shadow:2px 2px 5px darkgrey;padding:2%">
	<div style="display: flex;justify-content:space-between">
		<div><b>Invoice Number :</b> <span style="color:red"> <?php echo $rowC['invoice']; ?> </span> </div>
		<div><b>Date Of Perchage :</b> <span style="color:red"> <?php echo date("d-m-Y h:i A", strtotime($rowC['order_date'])); ?> </span> </div>
	</div>
	<h4>Name : <?php echo $rowC['firstname']. ' '. $rowC['lastname']; ?> (<a href="mailto:<?php echo $rowC['email']; ?>"><?php echo $rowC['email']; ?></a>)</h4>
	
	<address><?php echo $rowC['address']. ', '. $rowC['city'].' - '. $rowC['zipcode'];; ?></h4></address>
	<table class="table" style="margin-top: 20px">
		<tr>
			<th><b>#</b></th>
			<th>ISBN</th>
			<th>Title</th>
			<th>Price</th>
			<th>Qty</th>
			<th>Total</th>
		</tr>
		<?php $sr=1; $total = 0; $resultO = getOrders($conn,  $rowC['invoice']); while ($rowO = mysqli_fetch_assoc($resultO)) { ?>
			<tr>
				<td><b><?php echo $sr++; ?></b></td>

				<td><?php echo $rowO['book_isbn']; ?></td>
				<td><?php echo $rowO['book_title']; ?></td>

				<td><?php echo $rowO['book_price']; ?></td>

				<td><?php echo $rowO['quantity']; ?></td>

				<td>
					<?php 
						echo $rowO['quantity']*$rowO['book_price'];
						$total = $total + ($rowO['quantity']*$rowO['book_price']);
					 ?>
				</td>
			</tr>
		<?php }?>
		<tr>
			<td colspan="5" style="text-align: right;"><b>Total Bill = </b></td>
			<td ><b><?php echo $total;?></b> </td>
		</tr>
	</table>
</div>

<?php }

	if (isset($conn)) {
		mysqli_close($conn);
	}

	require_once "./template/footer.php";
?>