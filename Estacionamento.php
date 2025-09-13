<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST">
        <label>Informe o tipo de seu veiculo</label></br>
        <input type="text" name="tipoVeiculo" placeholder="Digite o tipo do seu veiculo"></br></br>
        <label>Informe o tempo de permanencia no estacionamento</label></br>
        <input type="text" name="tempo" placeholder="Digite o tempo de permanencia no estcionamento"></br></br>
        
       
        <input type="submit" name="enviar" value="Salvar">
    </form>
   <?php 
     if ($_SERVER['REQUEST_METHOD'] == 'POST'){
        $tipoVeiculo = $_POST['tipoVeiculo'];
        $tempo = $_POST['tempo'];
        if ($tipoVeiculo == "moto" || $tipoVeiculo == "Moto"){
            if ($tempo <= 1){
                $valor = 3;
            } elseif ($tempo > 1 && $tempo <= 3){
                $valor = 5;
            } else {
                $valor = 7;
            }
            echo "Tipo de veiculo: $tipoVeiculo </br> Tempo de permanencia: $tempo horas </br> Valor a ser cobrado: R$ $valor,00";
        } elseif ($tipoVeiculo == "carro" || $tipoVeiculo == "Carro"){
            if ($tempo <= 1){
                $valor = 6;
            } elseif ($tempo > 1 && $tempo <= 3){
                $valor = 10;
            } else {
                $valor = 15;
            }
            echo "Tipo de veiculo: $tipoVeiculo </br> Tempo de permanencia: $tempo horas </br> Valor a ser cobrado: R$ $valor,00";
        } 
       
       
     }
    
   ?>
</body>
</html>