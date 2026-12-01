<?php
  $link = $_GET['page'] ?? 'index';
  $directory = dirname(__DIR__) . '/resources/views/';

  if($link !== null && file_exists($directory . $link . '.php')){
   require $directory . $link . '.php';
  }
  else{
    http_response_code(404);
    echo "Page not found";
  }

?>