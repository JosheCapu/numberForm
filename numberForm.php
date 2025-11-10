
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
	<h2>Number Form</h2>
	<h3>Type in a number and we will square it for you!</h3>
	<?php 
		$displayForm = true;
		$number = "";

		// check top see if the form has been submitted yet
		if(isset($_POST["Submit"])) {
			// now that we know the form was submitted, let's grab the input and check if they entered a number or not
			$number = $_POST["data"];

			if (is_numeric($number)) {
				$displayForm = false;
			} else {
				echo "<p style='color: red;'>Please only enter a NUMERIC value!</p> ";
				$displayForm = true;
			} // end of nested IF/ELSE 
		} // end of MAIN IF statement

		if($displayForm) {
			// If displayForm has a TRUE value, we want to build the HTML form in the document 
			?>
			<form name="numberForm" action="numberForm.php" method="post">
				<label for="data">Enter the number:</label>
				<input type="text" name="data" id="data" autofocus value="<?php echo $number; ?>">
				<br/>
				<p><input type="submit" name="Submit" value="Send Form"> </p>
			</form>
			<?php
		} else {
			echo "<p>Thank you for entering your number.</p>";
			echo "Your number. $number squared is: ", ($number * $number), "!</p>";
			echo "<p><a href='numberForm.php'> Try Again?</a></p>";
		} // end of IF/ELSE
		
	 ?>
</body>
</html>