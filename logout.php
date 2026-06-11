<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
// Clear all session data completely
$_SESSION = array();
session_unset();
session_destroy();

// immediate browser redirection back to the marketplace home screen
header("Location: index.php");
?>
<script type="text/javascript">
    window.location.href = "index.php";
</script>
<noscript>
    <meta http-equiv="refresh" content="0;url=index.php" />
</noscript>
<?php
exit;
?>