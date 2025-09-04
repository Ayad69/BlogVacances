<?php

require_once ('model/User.php');
echo("Coucou");
echo '<br>';
$u = new User();
$u -> setName("bob");
echo $u;





?>