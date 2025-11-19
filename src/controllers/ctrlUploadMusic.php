<?php

function ctrlUploadMusic($request, $response, $container) {
    $musicModel = $container->Music();
    $message = '';
    
    if ($request->get(INPUT_POST, "name")) {
        $name = $request->get(INPUT_POST, "name");
        $description = $request->get(INPUT_POST, "description");
        $audioName = null;
        
        if (isset($_FILES['audio']) && $_FILES['audio']['error'] == UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../../public/music/items/';
            $audioTmpName = $_FILES['audio']['tmp_name'];
            $audioExtension = strtolower(pathinfo($_FILES['audio']['name'], PATHINFO_EXTENSION));
            $allowedExtensions = ['mp3', 'wav', 'ogg'];
            
            if (in_array($audioExtension, $allowedExtensions)) {
                $audioName = uniqid('music_') . '.' . $audioExtension;
                $uploadPath = $uploadDir . $audioName;
                
                if (!move_uploaded_file($audioTmpName, $uploadPath)) {
                    $audioName = null;
                }
            }
        }
        
        $musicModel->create($name, $description, $audioName);
        $message = 'Música subida correctamente';
    }
    
    $response->set('message', $message);
    $response->setTemplate('uploadMusicView.php');
    return $response;
}
