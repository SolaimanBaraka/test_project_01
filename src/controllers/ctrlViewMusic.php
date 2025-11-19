<?php

function ctrlViewMusic($request, $response, $container) {
    $musicModel = $container->Music();
    $musicList = $musicModel->getAll();
    
    $response->set('musicList', $musicList);
    $response->setTemplate('viewMusicView.php');
    return $response;
}
