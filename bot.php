<?php
$chaps = "TBD";
$fullFoot = true;	

?>

</div><!-- end class awesome -->
	</main>

	<?php if($fullFoot){?>
	<footer class="footer">
		<section class="bar" id="chapterTog">
			<div class="container">
			<ul class="footerList">
			<!--
				Could we pretend that &#9992;s in the &#9789; &#9729; are like ==&#10038;s?
			-->

				<li class="first">
					<div class="btn-group">
					<a href="#" data-action="prev" class="btn btn-default chapterToggleBtn">
						<i class="fa fa-arrow-left"></i>
					</a>
					<a href="#"  data-action="next" class="btn btn-default chapterToggleBtn">
						<i class="fa fa-arrow-right"></i>
					</a>
					</div>
				
					
				</li>

				<li class="last">

					<div class="btn-group">
						<a href="javascript:;" id="" class="btn btn-default btn-font fontMinus"><i class="fa fa-minus"></i></a>
						<a href="javascript:;" id="" class="btn btn-default btn-font fontDown"><i class="fa fa-plus"></i></a>
					</div>
					<a href="javascript:;" class="btn btn-default <?php if($showStrongs){echo 'toggleOn active';} ?>" id="strongsTog" aria-label="Toggle Strong's links" aria-pressed="<?php echo $showStrongs ? 'true' : 'false'; ?>">#</a>
					<a href="javascript:;" id="copyVerseLink" class="btn btn-default"><i class="fa fa-copy"></i></a>
					
				</li>
			</ul>
		</div>
		
	</section>
	</footer>


<aside id="copyVerses" style="display: none">
	<div>
		<label>Copy verses:</label><br>
		<textarea id="verseText" class="form-control">
		</textarea>
	</div>
</aside>
<div class="modal" id="wordModal" tabindex="-1" role="dialog" aria-modal="true" aria-labelledby="wordModalTitle">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<h2 class="modal-title" id="wordModalTitle"></h2>
			</div>
			<div class="modal-body">
				<p id="wordModalReference"></p>
				<div id="wordModalResult" aria-live="polite"></div>
			</div>
		</div>
	</div>
</div>
	<?php } ?>


<script type="text/javascript">
<?php
if(isset($_GET['highlight'])){
	$locate = (is_string($_GET['book'] ?? null) ? $_GET['book'] : '')
		. (is_string($_GET['chapter'] ?? null) ? $_GET['chapter'] : '')
		. (is_string($_GET['highlight']) ? $_GET['highlight'] : '');
	echo "var locate = " . json_encode($locate, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) . ";\n";
} else {
	echo "var locate='NULL';";
}
?>
</script>
<script src="js/app.js?v=7"></script>
</body>
</html>