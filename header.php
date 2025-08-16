<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cadastrar cliente</title>

    <link rel="stylesheet" href="http://localhost/loja_tenis/css/estilo.css">
    <?php if($_SERVER['REQUEST_URI'] == '/loja_tenis/index.php'){ ?>
        <link rel="stylesheet" href="css/index.css">
    <?php }elseif($_SERVER['REQUEST_URI'] == '/loja_tenis/cadastrar_cliente.php'){?>
        <link rel="stylesheet" href="css/cadastro.css"> 
    <?php }?>
   

</head>

        

    <body>

    <header class="header">       
        <nav>
            <a class="logo" href="http://localhost/loja_tenis/index.php">👟Runway Sneakers</a>
            <ul class="nav-list">
                <li><a href="http://localhost/loja_tenis/contato.php" class="cabecalho">Contato </a></li>
                <li><a href="#" class="cabecalho">Notícias </a></li>
                <li><a href="http://localhost/loja_tenis/blog.php" class="cabecalho">Blog</a></li>
                <li><a href="http://localhost/loja_tenis/cadastrar_cliente.php" class="cabecalho"> Cadastro </a></li>
            </ul>               
        </nav>
    </header>
            

          <div class="divheader">

                    <div id="myheader">