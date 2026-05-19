<?php 

require 'Cliente.php';
require 'Locacao.php';
require 'Veiculo.php';

$cliente1 = new Cliente();
$cliente1->setNome('Luis');
$cliente1->setCpf('123');

$cliente2 = new Cliente();
$cliente2->setNome('Jonas');
$cliente2->setCpf('321');

$carro1 = new Veiculo();
$carro1->fabricante = "maclaren";
$carro1->cor = 'vermelho';
$carro1->placa = 'fff-1262';

$carro2 = new Veiculo();
$carro2->fabricante = 'honda';
$carro2->cor = 'preto';
$carro2->placa = 'gfs-5434';

$locacao1 = new Locacao();
$locacao1->setDataEntrega("18/05/2026");
$locacao1->setValor("100");
$locacao1->setVeiculo($carro1);
$locacao1->setCliente($cliente2);

$locacao2 = new Locacao();
$locacao2->setDataEntrega("18/05/2027");
$locacao2->setValor("200");
$locacao2->setVeiculo($carro2);
$locacao2->setCliente($cliente1);

echo $locacao1->getCliente()->getNome();
echo $locacao2->getVeiculo()->placa;


?>