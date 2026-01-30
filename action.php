<?php

session_start();
if ($_SESSION['username'] = "Ali1234") {
    echo "Session set successfully";
} else {
    echo "Session is not set";
}
