<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>

<style>
.row br {height: 0px;}
</style>
</head>

<body>

<?php

error_reporting(E_ALL);
ini_set('display_errors', '1');

$dir = './';
if (is_dir($dir)){
	if ($dh = opendir($dir)){
		while (($file = readdir($dh))!==false){
		

				$handle = @fopen("./KJVBible.html", "r");
				if ($handle) {
					while (($buffer = fgets($handle)) !== false) {
						$str = strtoupper($buffer);
						if($str == $buffer) {
							echo "<div class=\"row\"><h1>";
							echo $buffer; 
							echo "</h1></div>";
						} else {
							echo "<div class=\"row\">";
							echo $buffer; 
							echo "</div>";	
						}
					}
					if (!feof($handle)) {
						echo "Error: unexpected fgets() fail\n";
					}
					fclose($handle);
				}
				
				
		
				
				
			
		}
		
		closedir($dh);
	}

}


?>

</body>
</html>