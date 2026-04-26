
<?php

include "config.php";

session_start();

session_unset();

session_destroy();

// header("Location: {$hostname}/admin/");
echo "<script>
              alert('You Are Logout');
              window.location.href = '{$hostname}/admin/post.php';
      </script>";

?>
