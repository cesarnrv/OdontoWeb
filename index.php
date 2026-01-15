<?php
ini_set("session.use_only_cookies", "1");
ini_set("session.use_trans_sid", "0");
error_reporting(0);
ini_set('display_errors', 0);
session_set_cookie_params(0, "/", $HTTP_SERVER_VARS["HTTP_HOST"], 0);
session_start();

?>
<html>

<head>
    <meta charset="utf-8">
    <title>OdontoMagic</title>
    <link rel="shortcut icon" href="favicon.ico">
    <style type="text/css" title="currentStyle">
        body {
            background-color: rgb(251, 251, 251);
        }
    </style>
    <link href="./assets/css/main.css" rel="stylesheet">
</head>

<body>
    <input type='hidden' id='valini_' value="<?php echo $_SESSION['usuario']; ?>" />
    <!-- <div class="loader"></div> -->
    <div id="loader" class="loader-overlay" style="display:none;">
        <div class="loader"></div>
    </div>

</body>
<script src="./assets/vendor/jquery/jquery.min.js"></script>
<script src="./assets/vendor/bootstrap/js/bootstrap.min.js"></script>
<script language="javascript">
    $(document).ready(function($) {
        const loader_ = document.getElementById("loader");
        loader_.style.display = "flex"; 
        window.location.href = "home.php" 
    });
</script>

</html>