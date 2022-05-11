<?php
session_start();

require_once "./functions/database_functions.php";
// print out header here
$title = "Purchase Process";
require "./template/header.php";
// connect database
$conn = db_connect();

$firstname = trim($_POST['firstname']);
$firstname = mysqli_real_escape_string($conn, $firstname);

$lastname = trim($_POST['lastname']);
$lastname = mysqli_real_escape_string($conn, $lastname);


$address = trim(trim($_POST['address']));
$address = mysqli_real_escape_string($conn, $address);

$city = trim($_POST['city']);
$city = mysqli_real_escape_string($conn, $city);

$zipcode = trim($_POST['zipcode']);
$zipcode = mysqli_real_escape_string($conn, $zipcode);

// find customer
$customer = getCustomerIdbyEmail($_SESSION['email']);
$id = $customer['id'];
$query = "UPDATE customers set firstname='$firstname', lastname='$lastname' , address='$address', city='$city', zipcode='$zipcode' where id='$id'";
mysqli_query($conn, $query);
$date = date("Y-m-d H:i:s");

$inv = 'INV-' . strtotime(date("Y-m-d H:i:s"))* 1000;

foreach ($_SESSION['cart'] as $isbn => $qty) {
	$bookprice = getbookprice($isbn);
	$res = updateQty($isbn,$qty);

	if($res == 1){
		$query = "INSERT INTO orders(customerid,productid,quantity,invoice,order_date) VALUES ('$id', '$isbn', '$qty','$inv','$date')";
		$result = mysqli_query($conn, $query);
		if (!$result) {
			echo "Insert value false!" . mysqli_error($conn2);
			exit;
		}

		unset($_SESSION['total_price']);
		unset($_SESSION['cart']);
		unset($_SESSION['total_items']);

		echo '<p class="lead text-success" id="p">Your order has been processed sucessfully..</p>
		<script>
			window.setTimeout(function() {
		
				window.location.href = "http://localhost/onlineBookStore/index.php";
		
			}, 3000);
		</script>';

	} else {
		echo '
		<p class="lead text-success" id="p">cart value is high of book '.$isbn.'</p>
		<script>
			window.setTimeout(function() {
		
				window.location.href = "http://localhost/onlineBookStore/book.php?bookisbn='.$isbn.'";
		
			}, 3000);
		</script>';
	}
	
}

?>

<?php
if (isset($conn)) {
	mysqli_close($conn);
}
require_once "./template/footer.php";
?>