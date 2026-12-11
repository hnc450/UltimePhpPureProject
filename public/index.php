<?php
 require dirname(__DIR__) . DIRECTORY_SEPARATOR .'vendor' . DIRECTORY_SEPARATOR . 'autoload.php';

 $router = new AltoRouter();

 $router->map('GET','/',function(){
     require dirname(__DIR__) . DIRECTORY_SEPARATOR . 'ressources' . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR . 'index.php';
 },'home');


$match = $router->match();

if($match && is_callable($match['target']))
{
    call_user_func_array($match['target'],$match['params']);
}

else
{
  http_response_code(404);
  echo "Page not found";
}

?>