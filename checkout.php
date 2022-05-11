<?php
session_start();
require_once "./functions/database_functions.php";
// print out header here
$title = "Checking out";
require "./template/header.php";
if (!isset($_SESSION['user'])) {
	echo '<div class="alert alert-danger" role="alert">
		You Need to <a href="Signin.php">Signin</a> First! 
	  </div>';
}
if (isset($_SESSION['cart']) && (array_count_values($_SESSION['cart']))) {
?>
	<table class="table">
		<tr>
			<th>Item</th>
			<th>Price</th>
			<th>Quantity</th>
			<th>Total</th>
		</tr>
		<?php
		foreach ($_SESSION['cart'] as $isbn => $qty) {
			$conn = db_connect();
			$book = mysqli_fetch_assoc(getBookByIsbn($conn, $isbn));
		?>
			<tr>
				<td><?php echo $book['book_title'] . " by " . $book['book_author']; ?></td>
				<td><?php echo "₹" . $book['book_price']; ?></td>
				<td><?php echo $qty; ?></td>
				<td><?php echo "₹" . $qty * $book['book_price']; ?></td>
			</tr>
		<?php } ?>
		<tr>
			<th>&nbsp;</th>
			<th>&nbsp;</th>
			<th><?php echo $_SESSION['total_items']; ?></th>
			<th><?php echo "₹" . $_SESSION['total_price']; ?></th>
		</tr>
	</table>
<?php
	if (isset($_SESSION['user'])) {
		echo '<form method="post" action="purchase.php" class="form-horizontal">
			<div class="form-group" style="margin-left:0px">
				<a href="cart.php" class="btn btn-primary">Edit Cart</a> 
			</div>
		
		<p class="lead">Please press Purchase to confirm your purchase, or Edit Cart to add or remove items.</p>
		<div class="panel panel-default">
			<!-- Default panel contents -->
			<div class="panel-heading"><h3 style="margin:0">Cart Summary</h3></div>
			
			<ul class="list-group" style="">
				<li class="list-group-item">
					<div style="display:grid;grid-template-columns:repeat(2,1fr);width:95%;margin:auto">
						<p>Cart Subtotal</p>
						<p>' . "₹" . $_SESSION['total_price'] . '</p>
					</div>
					<hr style="margin:2px 0">
					<div style="display:grid;grid-template-columns:repeat(2,1fr);width:95%;margin:auto">
						<p>Shipping</p>
						<p>₹ 0 [Free Shiping]</p>
					</div>
				</li>
				<li class="list-group-item" style="border-bottom:none">
					<div style="display:grid;grid-template-columns:repeat(2,1fr);width:95%;margin:auto">
					<h4><b>Total</b></h4>
					<h4><b>' . "₹" . $_SESSION['total_price'] . '</b></h>
					</div>
				</li>

				<div style="width:92.5%;margin:auto;padding-bottom:15px">
					<div class="input-group" style="display:flex">
					<input type="radio" name="payMode" style="cursor:pointer" checked required> <b style="margin-left:20px">payment On Delivery</b>
					</div>
					<div class="input-group" style="display:flex">
					<input type="radio" name="payMode" style="cursor:pointer" disabled> <b style="margin-left:20px">Online Payment</b>
					</div>
				</div>
			</ul>
			<br>
			<div class="alert" role="alert" style="width:92.5%;margin:auto;border:2px solid green;text-align:center">
				<input class="alert-link" type="submit" style="text-decoration:none;color:green;border:none;cursor:pointer;width:8%" value="Order Now">
				</div>
			<br>
			</div>
		</form>';
	}
} else {
	echo "<p class=\"text-warning\">Your cart is empty! Please make sure you add some books in it!</p>";
}
if (isset($conn)) {
	mysqli_close($conn);
}
require_once "./template/footer.php";
?>