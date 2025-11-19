<?php

function ctrlTest3($request, $response, $container) {
    $response->setTemplate('test3View.php');
    return $response;
}
