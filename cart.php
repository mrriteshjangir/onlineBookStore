<?php

	session_start();
	require_once "./functions/database_functions.php";
	require_once "./functions/cart_functions.php";
	$conn = db_connect();
	// book_isbn got from form post method, change this place later.
	if(isset($_POST['bookisbn'])){
		$book_isbn = $_POST['bookisbn'];
	}

	if(isset($book_isbn)){
		// new iem selected
		if(!isset($_SESSION['cart'])){
			// $_SESSION['cart'] is associative array that bookisbn => qty
			$_SESSION['cart'] = array();

			$_SESSION['total_items'] = 0;
			$_SESSION['total_price'] = '0.00';
		}

		if(!isset($_SESSION['cart'][$book_isbn])){
			$_SESSION['cart'][$book_isbn] = 1;
		} elseif(isset($_POST['cart'])){
			$_SESSION['cart'][$book_isbn]++;
			unset($_POST);
		}
	}

	// if save change button is clicked , change the qty of each bookisbn
	if(isset($_POST['save_change'])){
		foreach($_SESSION['cart'] as $isbn =>$qty){
			if($_POST[$isbn] == '0'){
				unset($_SESSION['cart']["$isbn"]);
			} else {
				$_SESSION['cart']["$isbn"] = $_POST["$isbn"];
			}
		}
	}

	// print out header here
	$title = "Your shopping cart";
	require "./template/header.php";

	if(isset($_SESSION['cart']) && (array_count_values($_SESSION['cart']))){
		$_SESSION['total_price'] = total_price($_SESSION['cart']);
		$_SESSION['total_items'] = total_items($_SESSION['cart']);
?>
   	<form action="cart.php" method="post">
	   	<table class="table">
	   		<tr>
	   			<th>Item</th>
	   			<th>Price</th>
	  			<th>Quantity</th>
	   			<th>Total</th>
	   		</tr>
	   		<?php
		    	foreach($_SESSION['cart'] as $isbn => $qty){
					$conn = db_connect();
					$book = mysqli_fetch_assoc(getBookByIsbn($conn, $isbn));
			?>
			<tr>
				<td><?php echo $book['book_title'] . " by " . $book['book_author']; ?></td>
				<td><?php echo "₹" . $book['book_price']; ?></td>
				<td><input type="text" value="<?php echo $qty; ?>" size="2" name="<?php echo $isbn; ?>"></td>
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
		   <button type="submit" class="btn btn-primary" name="save_change"><span class="glyphicon glyphicon-ok"></span>&nbsp;Save Changes</button>
	  
	</form>
	<br/><br/>
	<a href="checkout.php" class="btn btn-primary">Go To Checkout</a> 
	<a href="books.php" class="btn btn-primary">Continue Shopping</a>
<?php
	} else {
		echo "<p class=\"text-warning\">Your cart is empty! Please make sure you add some books in it!</p>";
	}
	if(isset($_SESSION['user'])){
		$row = getCustomerIdbyEmail($_SESSION['email']);
		$customerid = $row['id'];

		$resultC = getCustOrders($conn,$customerid);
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
				<?php $sr=1; $total = 0; $resultO = getOrdersByUsr($conn,  $rowC['invoice'],$customerid); while ($rowO = mysqli_fetch_assoc($resultO)) { ?>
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
	<?php
		}
	}
	if(isset($conn)){ mysqli_close($conn); 
}