<?php
$result = shell_exec('/var/www/html/python-env/bin/python /var/www/html/python-env/iss.py 2>&1');
echo $result;
?>