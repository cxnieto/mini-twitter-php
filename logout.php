<?php

require_once 'config/session.php';

require_post();

session_unset();

session_destroy();

header("Location: index.php");
exit();
