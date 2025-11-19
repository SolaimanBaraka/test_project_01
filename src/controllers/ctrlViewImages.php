<?php

function ctrlViewImages($request, $response, $container) {
    $itemModel = $container->Item();
    $items = $itemModel->getAll();
    
    $response->set('items', $items);
    $response->setTemplate('viewImagesView.php');
    return $response;
}
