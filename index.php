<?php 
$root = realpath($_SERVER["DOCUMENT_ROOT"]);
$sub = "/";
$page = "bible";
include "{$root}{$sub}/include/head.php"; 
include("common.php");
include 'top.php';
?>



<script>
var book = <?php echo json_encode($_REQUEST['book'] ?? 1, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
</script>
<?php
include 'bot.php';
?>
