<?php 
include('conexao.php'); 

$slq_clientes = "SELECT * FROM clientes";
$query_clientes = $mysqli->query($slq_clientes) or die($mysqli->error);
$num_clientes = $query_clientes->num_rows;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Clientes</title>

    <link rel="stylesheet" href="estilo.css">

</head>
<body>
    <h1>Lista de Clientes</h1>
    <p>Estes são os clientes cadastrados no seu sistema:</p>
    <table border="1" cellpadding="10">
        <thead> 
            <th>ID</th>
            <th>Nome</th>
            <th>E-mail</th>
            <th>Telefone</th>
            <th>Nascimento</th>
            <th>Data de Cadastro</th>
            <th>ações</th>
        </thead>

        <tbody>
            <?php
            if($num_clientes == 0) { ?>
             <tr>
                <td colspan="7">Nenhum cliente foi Cadastrado</td>
             </tr>              
             <?php
             } else {     
                 while ($clientes = $query_clientes->fetch_assoc())  { 

            $telefone = "Não informado";        
            if(!empty($clientes['telefone'])) {
                $telefone = formatar_telefone($cliente['telefone']);  

            }
            $nascimento = "Não informada";
            if(!empty($cliente['nascimento'])) {
                $nascimento = formatar_data($cliente['nascimento']);

            }
            $data_cadastro = date("d/m/Y H:i", strtotime($clientes['data']));
            ?>
            <tr>
                <td><?php echo $clientes['id']; ?></td>
                <td><?php echo $clientes['nome']; ?></td>
                <td><?php echo $clientes['email']; ?></td>
                <td><?php echo $telefone; ?></td>
                <td><?php echo $nascimento; ?></td>
                <td><?php echo $data_cadastro; ?></td>
                <td>
                    <a href="editar_cliente.php?id=<?php echo $clientes['id']; ?>">Editar</a>
                    <a href="deletar_cliente.php?id=<?php echo $clientes['id']; ?>">Deletar</a>
                </td>
            </tr>   
            <?php
                 }
             } ?>                             
        </tbody>
    </table>
</body>
</html>