
<!--[if lt IE 7]> <html class="no-js lt-ie9 lt-ie8 lt-ie7" lang="en""> <![endif]-->
<!--[if IE 7]>    <html class="no-js lt-ie9 lt-ie8" lang="en"> <![endif]-->
<!--[if IE 8]>    <html class="no-js lt-ie9" lang="en"> <![endif]-->
<!--[if gt IE 8]><!--> 

<?php /*
<html class="no-js" lang="en"> <!--<![endif]--><head>  
  <meta charset="utf-8">

  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <meta name="author" content="Corbin Rose" />
  <meta name="keywords" content="Graphics, design, Corbin, Rose, Corbin Rose, Haynes, website, videos, puns, madlib, mad lib" />
  <meta name="description" content="The website for Corbin Rose - graphic designer, musician, video-editor, and superhero" />
  <meta name="robots" content="all" />
  <meta name="viewport" id="viewport" content="width=device-width,minimum-scale=1.0,maximum-scale=10.0,initial-scale=1.0" /> 
  <meta property="fb:admins" content="51902802" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
  
  <link rel="profile" href="http://gmpg.org/xfn/11" />
  <link rel="shortcut icon" href="http://www.corbdesign.com/favicon.ico" />
  
  

  <meta property="og:site_name" content="Corbdesign">
  
  <!-- /// get meta information // -->
  <meta property="fb:app_id" content="375047015868306" />		 
		
		
		
<meta property="og:image" content="http://corbdesign.com/corb.jpg"/>
<meta name="og:description" content="Corbdesign - www.corbdesign.com - website for Corbin Rose graphic designer, musician, video-editor, and superhero" />


<title>
CorbDesign - Bible
</title>
*/
?>


 

	<header class="clearfix">
		
		<section class="bar">
			<div>
		<nav class="reflex container clearfix" id="topNav">
			<ul>
				<li class="bibleList">
					
					<select class="form-control" id="bookSelect">
					<?php 
						$books = mysqli_query($conn, "SELECT * FROM books");
						while($bookresult = mysqli_fetch_array( $books )) {
							echo "<option value='" . $bookresult['number'] . "' data-chapters='" . $bookresult['chapters'] . "'>" .$bookresult['book'] ."</option>";
						}
					?>
					</select>
					
						
					
					<select class="form-control" id="bookChapter">
						<option value="1">...</option>
					</select>
					<!--
					<a href="javascript:;" class="linkBtn " id="chooseVerses">
						<i class="fa fa-book"></i>
					<span id="book" style="position: absolute;">
						<?php echo htmlspecialchars($bookName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>&nbsp;
					<span id="chapter">
						<?php 
							if($fullBook){
								// nothing
							} else {
								echo htmlspecialchars((string)$startChap, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
							}
						?>
					</span>
					<span id="verseStart"></span>
					<span id="range"></span>
					<span id="verseEnd"></span>
					</a> 
					-->
				</li>

				<li class="searcher">
					
					<a href="javascript:;" class="linkBtn ">
						<i class="fa fa-search"></i>
					</a>
				</li>
				
			</ul>
		</nav>
	</div>
		</section>
		

		<div id="options">
			<div class="container">
			<section class="searchList">
				<form name="searcher">
					<div class="formRow input-group">
						<label class="input-group-addon">Search:</label>
						<input type="text" class="form-control" id="searchText" name="search"/></label>
						<div class="input-group-addon">
							<button type="button" id="searchBtn" class="btn btn-primary">Search</button>
						</div>
					</div>
				</form>
				
			</section>
			<section class="bookList">
					
					
							<form name="list">
<fieldset >
		<legend>Book: Chapter : Verse</legend>
							<select name="book" class="">
				
							<?php 
							// List all Books
							$bookMatch = 0;
							if(isset($_GET['book'])) {
								$bookMatch = $_GET['book'];
							}
							$resultBook = mysqli_query($conn, "SELECT * FROM books");
							$index = 1;
							while($row = mysqli_fetch_array($resultBook, 1))
							  {
							  	if($index==$bookMatch) {
							  		echo "<option name='book" . $index . "' value='" . $index  . "' selected>" .  $row['book'] . "</option>";
							  	} else {
							  		echo "<option name='book" . $index . "' value='" . $index  . "'>" .  $row['book'] . "</option>";
							  	}
							   $index++;
							  }
							
							?>		
							</select>

							
				
					<!--
					<select name="book">
						<option value="0">Book</option>
						<option value="<?php echo htmlspecialchars((string)($number ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>" selected><?php echo htmlspecialchars($bookName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></option>
					</select>

					<?php if(isset($_GET['chapter'])) {
						?>
					<select name="chapter">
						<option value="0">Chapter</option>
						<option value="<?php echo htmlspecialchars((string)$startChap, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>" selected><php echo $startChap; ?></option>
					</select>
				-->
					<?php } ?>

					<?php if(isset($_GET['verse'])) {
						?>
						<input name="verse" type="text" value="<?php echo htmlspecialchars((string)($verseStart ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>" />
						<?php
					}
					?>
					<!--
					<select name="verseStartForm">
						<option value="0">Verse [Start]</option>
						<option value="1" selected>1</option>
					</select>

					<select name="verseEndForm">
						<option value="-1">Verse [End]</option>
						<option value="0" selected>[All]</option>
					</select>
					-->
					<input type="submit" />
					
					</fieldset>

							
							</form>
						
				</section>
			

			<form name="process">
				<?php /*
				<fieldset>
					<legend>Paragraphs</legend>
					<label><input type="radio" name="p" value="true" <?php if($paragraphs){echo "checked";} ?>>Yes</label>
					<label><input type="radio" name="p" value="false" <?php if($paragraphs){} else {echo "checked";} ?>>No</label>
				</fieldset>
				*/ ?>

				<div style="position: absolute; top: -999em">
				<fieldset>
					<legend>Strongs #s</legend>
					<label><input type="radio" name="strongs" value="true" <?php if($showStrongs){echo "checked";} ?>>Yes</label>
					<label><input type="radio" name="strongs" value="false" <?php if($showStrongs){}else {echo "checked";} ?>>No</label>
				</fieldset>
				<select name="book" style="display: none">
						<option value="0">Book</option>
						<option value="<?php echo htmlspecialchars((string)($number ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>" selected><?php echo htmlspecialchars($bookName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></option>
					</select>


				<input type="submit" />
				</div>
			</form>
			</div>
		</div>


	</header>
	<main class="reflex container">
		<div class="awesome" id="loader">