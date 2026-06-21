<?php
function writeLog($message){
    $file=__DIR__."/../log/log_".gmdate("Ymd").".txt";
    file_put_contents($file,$message,FILE_APPEND);
}
