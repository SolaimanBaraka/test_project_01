<?php

function ctrlHome($request, $response, $container) {
    $response->setTemplate('homeView.php');
    return $response;
}
