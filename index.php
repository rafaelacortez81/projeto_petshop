<?php
header("Content-Type: application/json; charset=utf-8");
header("Acess-Control-Allow-Origin: *");
header("Acess-Control-Allow-Methods: GET");

require "config.php";

$rota = $_GET["rota"] ?? "teste";

function listarAnimais($con) {
  $stmt = $con->query("SELECT * FROM Animais");
   echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function listarPorEspecie($con) {
  $stmt = $con->query("SELECT especie FROM Animais");
   echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function listarRacas($con){
  $stmt = $con->query("SELECT raca FROM Animais");
   echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function calcularIdadeMedia($con){
    $stmt = $con->query("SELECT AVG(idade) AS idade_media FROM Animais");

}

function teste(){
    echo json_encode(["mensagem"=> "Escolha uma rota válida."]);

}
function servicos($con) {
  $stmt = $con->query("SELECT * FROM servicos");
   echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function listarCategoria($con) {
   $stmt = $con->query("SELECT categoria FROM servicos");
   echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function listarMediaPreco($con){
    $stmt = $con->query("SELECT AVG(preco) AS preco_medio FROM servicos");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

function calcularPrecoCaro($con){
    $stmt = $con->query("SELECT * FROM servicos ORDER BY preco DESC LIMIT 1");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

switch($rota){
    case "animais":
        listarAnimais($con);
        break;
          case "especie":
        listarEspecies($con);
        break;
    case "raca":
        listarRacas($con);
        break;
    case "calcular":
        calcularIdadeMedia($con);
        break;
    case "servicos":
        listarServicos($con);
        break;
    case "categoria":
        listarCategoria($con);
        break;
    case "preco":
        listarMediaPreco($con);
        break;
    case "caro":
        calcularPrecoCaro($con);
        break;
    default:
        teste();
        break;
}