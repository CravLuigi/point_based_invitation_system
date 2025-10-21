<?php
session_start();

// se o usuário não estiver logado, volta pro cadastro
if (!isset($_SESSION['user'])) {
    header("Location: cadastro.php");
    exit;
}
//$_SESSION['user'] deve ter as informações recebidas pelo register user pelo login/cadastro
$user = $_SESSION['user'];
unset($_SESSION['user']['password']);
$linkConvite = "cadastro.php?token=" . urlencode($_SESSION['user']['token']) . 
"&emissor=" . urlencode($_SESSION['user']['nome']);

?>






<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href ="css/style.css">
    <script src="js/script.js" defer></script>
    <title>Conta</title>
</head>
<body>
    <div class="wallet-container">
        <div class="wallet user">

        <!-- Aqui tem duas divs, uma para manter foto, nome e botão de mostrar amigos na parte de cima, e uma para manter o paragrafo de "nome" e o nome do user em si, um acima do outro -->
            
            <div class="usernameinterface">
                <img src="#" alt="error" class="animalImage" data-number="<?php echo $_SESSION['user']['imageNum']; ?>">
                
                <!---div que deixará o nome e o ['user']['name'] juntos ---->
                <div class="usernameinfo">
                    <p>Nome</p>
                    <p><?php echo $_SESSION['user']['nome']; ?></p>
                </div> 
                
                <!-- if user receptores existir e ele não estiver vazio => mostre um botão que permite que o user veja a sua lista de amigos -->
                <?php if(isset($_SESSION['user']['receptores']) && $_SESSION['user']['receptores'] != null){ ?>
                <button id="friendlistButton">Show Friend List</button>
                    <?php 
                }?>

            </div>

            <hr style="height:1px;border-top:1px solid rgb(46, 28, 28)" />
            <p>Login date</p>
            <p><?php echo $_SESSION['user']['data_login']; ?></p>
            <hr style="height:1px;border-top:1px solid rgb(46, 28, 28)" />

                <!--- Quem convidou o usuario atual ---->
            <p>usercaller</p>
            <p><?php echo $_SESSION['user']['emissor']; ?></p>
            <hr style="height:1px;border-top:1px solid rgb(46, 28, 28)" />


            <p>Friends Point</p>
            <p><?php echo isset($_SESSION['user']['pontos'])? $_SESSION['user']['pontos'] : 0; ?></p>
            <!--- acima, a pontuação de amigos, abaixo, codigo que vai imprimir até 7 fotos de uma coruja baseado em quantas pessoas o usuario chamou
            se ela tiver chamado mais de 7 pessoas, mostrará apenas 6 corujas e um sinal de mais ---->
            <div class="friendspoints">
                <?php
                $pontos = $_SESSION['user']['pontos'] ?? 0;

                if ($pontos >= 8){
                    for($i = 0; $i < 6; $i++){
                        echo '<img src="user/images/OwlFriend.png" class="OwlFriend">';
                    }
                    echo '<img src="user/images/Plus.png" class="OwlFriend" "PlusImg">';
                } else {
                    for($i = 0; $i < $pontos; $i++){
                        echo '<img src="user/images/OwlFriend.png" class="OwlFriend">';
                    }
                }
                ?>

            </div>
                <!-- gera link ao clicar no botão com o token e o nome da pessoa que chamou --->
            <button onclick="navigator.clipboard.writeText('<?php echo $linkConvite; ?>')">Copiar link</button>
        </div>

        <!-- essa lista só será disponivel conforme a pessoa clique no botão "Show Friend List", que só é disponivel se ela tiver amigos a mostrar
         aqui é a lista de convidados que a pessoa conseguiu chamar--->
        <div class="friendlist wallet" id="friendlist">
            <?php
            // se a lista da pessoa n for nula, pra cada convidado que ela tiver vai imprimir na lista com o nome, data que logou e foto, tal a div de user
            if(isset($_SESSION['user']['receptores']) && $_SESSION['user']['receptores'] != null){
	            foreach ($_SESSION['user']['receptores'] as $amigo) {
	        	  ?>
            <div class="usernameinterface">
                <img src="#" alt="error" class="animalImage" data-number="<?php echo $amigo['imageNum']; ?>">
                <div class="usernameinfo">
                    <p>Friend Name</p>
                    <p> <?php echo $amigo['nome'];?></p>
		    <p>Login Date</p>
              	    <p><?php echo $amigo['data_login']; ?></p>
                </div>
            </div>
                <?php
            }}?>
        </div>
    </div>
</body>
</html>