<?php
ini_set('session.save_path', sys_get_temp_dir());
session_start();

$_SESSION['test'] = 'OK';

echo "Session path: " . session_save_path() . "<br>";
echo "Session value: " . $_SESSION['test'];
