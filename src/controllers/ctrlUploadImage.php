<?php

function ctrlUploadImage($request, $response, $container) {
    $itemModel = $container->Item();
    $message = '';
    
    if ($request->get(INPUT_POST, "name")) {
        $name = $request->get(INPUT_POST, "name");
        $description = $request->get(INPUT_POST, "description");
        $imageName = null;
        
        if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../../public/images/items/';
            $imageTmpName = $_FILES['image']['tmp_name'];
            $imageExtension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
            
            if (in_array($imageExtension, $allowedExtensions)) {
                $imageName = uniqid('item_') . '.' . $imageExtension;
                $uploadPath = $uploadDir . $imageName;
                
                if (!move_uploaded_file($imageTmpName, $uploadPath)) {
                    $imageName = null;
                }
            }
        }
        
        $itemModel->create($name, $description, $imageName);
        $message = 'Imagen subida correctamente';
    }
    
    $response->set('message', $message);
    $response->setTemplate('uploadImageView.php');
    return $response;
}
