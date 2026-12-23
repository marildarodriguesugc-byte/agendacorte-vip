<?php
$path=parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH)?:'/';
if(preg_match('#(?:^|/)(?:data|storage)(?:/|$)#i',$path)||preg_match('#(?:^|/)\.env[^/]*(?:/|$)#i',$path)||preg_match('/\.(?:sqlite|db|ini)$/i',$path)){http_response_code(404);header('Content-Type: text/plain; charset=utf-8');echo 'Not found';return true;}
if($path==='/'||$path==='/index.php'){require __DIR__.'/index.php';return true;}
$file=__DIR__.$path;
if(is_file($file)&&str_ends_with($path,'.php')){require $file;return true;}
if(is_file($file))return false;
http_response_code(404);echo 'Not found';return true;
