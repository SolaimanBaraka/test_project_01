<?php

function ctrlTest1($request, $response, $container) {
    $response->setTemplate('test1View.php');
    return $response;
}
