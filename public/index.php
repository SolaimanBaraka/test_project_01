<?php

include "../src/config.php";

/**
 * Carreguem les classes del Framework Emeset
 */

include "../src/Emeset/Request.php";
include "../src/Emeset/Response.php";
include "../src/Emeset/Container.php";
include "../src/Container.php";

/**
 * Carreguem els models
 */

include "../src/Models/Item.php";
include "../src/Models/Music.php";
include "../src/Models/Db.php";

/**
 * Aquest fitxer és un exemple de Front Controller, pel qual passen totes les requests.
 */

include "../src/controllers/ctrlHome.php";
include "../src/controllers/ctrlTest1.php";
include "../src/controllers/ctrlTest2.php";
include "../src/controllers/ctrlTest3.php";
include "../src/controllers/ctrlUploadImage.php";
include "../src/controllers/ctrlViewImages.php";
include "../src/controllers/ctrlUploadMusic.php";
include "../src/controllers/ctrlViewMusic.php";

$container = new Container($config);

$request = $container->request();
$response = $container->response();


/* 
  * Aquesta és la part que fa que funcioni el Front Controller.
  * Si no hi ha cap paràmetre, carreguem la pàgina d'inici.
  * Si hi ha paràmetre, carreguem la pàgina que correspongui.
  * Si no existeix la pàgina, carreguem la pàgina d'error.
  */
$r = '';
if (isset($_REQUEST["r"])) {
  $r = $_REQUEST["r"];
}

/* Front Controller, aquí es decideix quina acció s'executa */
if ($r === "" || $r === "home") {
  $response = ctrlHome($request, $response, $container);
} elseif ($r === "test1") {
  $response = ctrlTest1($request, $response, $container);
} elseif ($r === "test2") {
  $response = ctrlTest2($request, $response, $container);
} elseif ($r === "test3") {
  $response = ctrlTest3($request, $response, $container);
} elseif ($r === "uploadImage") {
  $response = ctrlUploadImage($request, $response, $container);
} elseif ($r === "viewImages") {
  $response = ctrlViewImages($request, $response, $container);
} elseif ($r === "uploadMusic") {
  $response = ctrlUploadMusic($request, $response, $container);
} elseif ($r === "viewMusic") {
  $response = ctrlViewMusic($request, $response, $container);
} else {
  echo "No existeix la ruta";
}

/* Enviem la resposta al client. */
$response->execute();
