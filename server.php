<?php

ksort($_SERVER);

echo "<pre>";
foreach ($_SERVER as $key => $value) {
    echo $key . " : " . $value . "<br>";
}
echo "</pre>"
?>