
<?php

session_start();

/* hapus semua session */
session_destroy();

/* aragkan ke landing page */
header("Location: index.php");
exit;

?>
```
