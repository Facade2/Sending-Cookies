<?php //script 9.1-customize.php

ini_set('display_errors', 1);//let me learn from my mistakes
error_reporting(E_ALL); //show me all the possible problems!

//handle the form if it has been submitted:
if (isset($_POST['font_size'], $_POST['font_color'])) {
	
	//send the cookies:
	setcookie('font_size', $_POST['font_size']);
	setcookie('font_color', $_POST['font_color']);
	
	//message to be printed later:
	$msg = '<p> Your stting have been entered! Now you can see them <a href="view_settings.php">
	in action</a>. </p>';

} //end of subbmitted if.
?>	
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Customize Your Settings</title>
</head>
<body>
<?php // If the cookies were sent, print a message.
if (isset($msg)) {
	print $msg;
}
?>

<p>Use this form to set your preferences:</p> 

<form action="customize.php" method = "post">
	<select name ="font_size">
	<option value= "" >Font size</option>
	<option value= "xx-small" >xx-small</option>
	<option value= "x-small">x-small </option>
	<option value= "small">small </option>
	<option value= "medium">medium </option>
	<option value= "large">large </option>
	<option value= "x-large">x-large </option>
	<option value= "xx-large">xx-large </option>
	</select>
	<select name="font_color">
	<option value="">Font Color</option>
	<option value="999">Gray</option>
	<option value="0c0">Green</option>
	<option value="00f">Blue</option>
	<option value="c00">Red</option>
	<option value="000">Black</option>
	</select>
	<input type = "submit" name = "submit" value ="Set my preferences">
</form>
</body>
</html>