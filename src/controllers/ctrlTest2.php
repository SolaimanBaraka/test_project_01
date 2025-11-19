<?php

function ctrlTest2($request, $response, $container) {
    $response->setTemplate('test2View.php');
    return $response;
}
