<?php
$db=getenv('MYSQL_DATABASE');
$user=getenv('DB_USER');
$ps=getenv('MYSQL_ROOT_PASSWORD');
$host=getenv('DB_HOST');

try{
 $conex=new PDO("mysql:host={$host};dbname={$db};charset=utf8mb4",$user,$ps);
 $conex->setATTRIBUTE(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
 $conex->setATTRIBUTE(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);

}catch(PDOEXCEPTION $e){
        die("message :".$e->getmessage());
}
// $e objet de type pdoexception contient getmessage , getcode , getfile , getline ,  get trace , getTraceAsString
?>