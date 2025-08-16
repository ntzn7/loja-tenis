<?php

function limpar_texto($str){
    return preg_replace("/[^0-9]/", "", $str);
  }
         

if(count($_POST) > 0) {

    include('conexao.php');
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
        $sql_code = "INSERT INTO clientes (nome, email, telefone, nascimento, data) 
        VALUES ('$nome', '$email', '$telefone', '$nascimento', NOW())";
        $deu_certo = $mysqli->query($sql_code) or die($mysqli->error);
        if($deu_certo) {
            echo "<p><br>Cliente Cadastrado com sucesso!!!</br></p>";
            unset($_POST);         
        }
    }

}
include 'header.php';
?>

<body background="imagens/fundo_cadastro.png">
                    
                        <form method="POST" action="">
                            <p>
                                <label>Nome:</label>
                                <input value="<?php if(isset($_POST['nome'])) echo $_POST["nome"]; ?>" name="nome" type ="text">
                            </p>
                            <p>
                                <label>E-mail:</label>
                                <input value="<?php if(isset($_POST['email'])) echo $_POST["email"]; ?>" name="email" type ="text">
                            </p>
                            <p>
                                <label>Telefone:</label>
                                <input value="<?php if(isset($_POST['telefone'])) echo $_POST["telefone"]; ?>" placeholder="(11) 98888-8888" name="telefone" type ="text">
                            </p>
                            <p>
                                <label>Data de Nascimento:</label>
                                <input value="<?php if(isset($_POST['nascimento'])) echo $_POST["nascimento"]; ?>" name="nascimento" type ="date">
                            </p>
                            <p> 
                                
                                <button type="" class="sv">Salvar Cliente</button>
                            
                            </p>
                            <div class="back">
                                <a href="index.php">voltar a Loja</a>
                            </div>
                        </form> 
            </div>
    <?php        
      include 'footer.php';
?>      
     
