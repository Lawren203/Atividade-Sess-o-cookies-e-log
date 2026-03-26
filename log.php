<?php

function log_access($message) {

    $log = date('Y-m-d H:i:s') . ' - ' . $message . PHP_EOL;

    file_put_contents(LOG_FILE, $log, FILE_APPEND);

}

?>