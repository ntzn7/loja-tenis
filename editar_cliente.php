<?php

include('conexao.php');
$id = intval($_GET['id']);

function limpar_texto($str){
    return preg_replace("/[^0-9]/", "", $str);
  }
         
if(count($_POST) > 0) {

    
    
    $erro = false;
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    $nascimento = $_POST['nascimento'];

    if(empty($nome)) {
        $erro = "preencha o nome";
    }       
    if(empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = "preencha o e-mail";
    } 

    if(!empty($nascimento)){
        // 20/02/1994
        // arrat(1994, 02, 28)
        // 1994-02
        $pedacos = explode('-',$nascimento);    
        if(count($pedacos) == 3) {
            //$nascimento = implode ('-' , array_reverse($pedacos));
        } else {
            $erro = "A data de nascimento deve seguir o padrão dia/mês/ano";
        }
    }

    if(empty($telefonel)) {
        $telefone = limpar_texto($telefone);
        if(strlen($telefone) != 11)
            $erro = "O teledone deve ser preenchido no padrão (11) 98888-8888";
    } 

    if($erro) {
        echo "<p><br>ERROR: $erro</br></p>";
    } else {
        $sql_code = "UPDATE clientes
        SET nome = '$nome',
        email = '$email',
        telefone = '$telefone', 
        nascimento = '$nascimento'
        WHERE id =  '$id'";
        $deu_certo = $mysqli->query($sql_code) or die($mysqli->error);
        if($deu_certo) {
            echo "<p><br>Cliente atualizado com sucesso!!!</br></p>";
            unset($_POST);         
        }
    }

}

$id = intval($_GET['id']);
$sql_cliente = "SELECT * FROM clientes WHERE id = '$id'";
$query_cliente = $mysqli->query($sql_cliente) or die($mysqli->error);
$cliente = $query_cliente->fetch_assoc();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cadastrar cliente</title>

    <link rel="stylesheet" href="estilo.css">

</head>
<body>
    <a href="clientes.php">Voltar para a lista</a>
    <form method="POST" action="">
        <p>
            <label>Nome:</label>
            <input value="<?php echo $cliente["nome"]; ?>" name="nome" type ="text">
        </p>
        <p>
            <label>E-mail:</label>
            <input value="<?php echo $cliente["email"]; ?>" name="email" type ="text">
        </p>
        <p>
            <label>Telefone:</label>
            <input value="<?php if(!empty($cliente['telefone'])) echo formatar_telefone($cliente["telefone"]); ?>" placeholder="(11) 98888-8888" name="telefone" type ="text">
        </p>
        <p>
            <label>Data de Nascimento:</label>
            <input value="<?php if(!empty($cliente['nascimento']))echo formatar_data($cliente["nascimento"]); ?>" name="nascimento" type ="date">
        </p>
        <p>
            <button type="">Salvar Cliente</button>
        </p>
    </form>
</body>
</html>