<?php 

session_start();

require("register.class.php"); 

//pega as informações de quem mandou o token pela url
$emissor = $_GET['emissor'] ?? null;
$emissorToken   = $_GET['token'] ?? null;


if(isset($_POST['submit'])){
    $user = new registerUser($_POST['nome'], $_POST['email'], $_POST['senha'], $emissor, $emissorToken);
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href ="css/style.css">
    <script src="js/scriptCadastro.js" defer></script>
    <title>Cadastro</title>
</head>
<body>

    <div class="wallet-container">
        <div class="wallet user">
            <!--- Formulário de cadastro E login, manda para a mesma página, o back-end valida informações cruciais e o front lida com informações visuais, tipo se a senha tem caractere especial, letras, numeros--->
            <form action="" method="POST" id="">
                <fieldset>
                    <legend><b>Cadastro/Login da sua conta</b></legend>
                    <br>
                    <div class ="inputBox">
                        <label for="nome">Seu nome</label>
                        <input type="text" name="nome" id="nome" class="inputUser required" required oninput="validacaoNome()">
                        <!--span para mostrar mensagens de validação em tempo real--->
                        <span class="span-required">Nome deve ter mais de 3 caracteres</span>
                    </div>
                                <hr style="height:1px;border-top:1px solid rgb(46, 28, 28)" />
                    <div class ="inputBox">
                        <label for="email">Seu e-mail</label>
                        <input type="email" name="email" id="email" class="inputUser required" required oninput="emailValidate()">
                        <span class="span-required">Digite um email valido</span>
                    </div>
                                <hr style="height:1px;border-top:1px solid rgb(46, 28, 28)" />
                    <div class ="inputBox">
                        <label for="senha">Senha</label>
                        <input type="password" name="senha" id="senha" class="inputUser required" required oninput="mainPasswordValidate()">
                        <span class="span-required">Digite uma senha valido</span>
                    </div>
                                <hr style="height:1px;border-top:1px solid rgb(46, 28, 28)" />
                    <?php if (!empty($emissor)): ?>
                        <p class="emissor">Convidado por: <?php echo htmlspecialchars($emissor); ?></p>
                    <?php endif; ?>

                                <hr style="height:1px;border-top:1px solid rgb(46, 28, 28)" />
                    <input type="submit" name="submit" id="submit">

                    <!--há dupla verificação de dados, um a front end, verificando se o email, nome e senha são validos, e outro a backend, se o email já n foi um posto
                    se a senha esta correta, se tudo roda levemente--->
                    <p class="erro"><?php echo @$user->erro ?></p>
                    <p class="sucesso"><?php echo @$user->sucesso ?></p>
                    
                </fieldset>
            </form>
            
            
        </div>
    </div>
</body>
</html>