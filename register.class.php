<?php
//Classe responsável por registrar/logar usuarios usando um arquivo JSON armazenamento

class registerUser{
    
    
    private $username; 
    private $email;
    private $raw_password;              // Aqui é a senha que o user escrever, o que vai ser verificado pra comparar com o bd
    private $password_criptografada;    //HASH que será salvo no JSON e usado para comparar ao tentar logar
    
    public $erro;                       //imprime mensagens de erro como email já cadastrado, campos não preenchidos
    
    private $storage = "data.json";     //arquivo onde os usuarios são salvos 
    private $stored_users;              // array com os usuários lidos do arquivo
    private $new_user;                   //aqui o array com os dados que foram colocados no formulário, a ser verificado se os dados são novos ou se batem com o de outra conta
 
    private $token;                      //ao criar um user novo, ele vai com um token, esse token será usado para a url de convite de outros usuarios
    private $emissor;                   // aqui, o nome da pessoa que convidou, não foi requisito mas decidi colocar, então aqui vai o nome, que será salvo no usuario como quem o convidou
    private $emissorToken;              //aqui o token de quem convidou, aqui é o token que vai ser verificado para adicionar o ponto a pessoa que convidou outros

//recebe dados do formulário, sanitiza e cria/loga
    public function __construct($username, $email, $password, $emissor, $emissorToken){
        date_default_timezone_set("America/Sao_Paulo");
        

        $this->username = trim($username); //limpa o nome de espaço no inicio e final
        $this->username = filter_var($this->username, FILTER_SANITIZE_SPECIAL_CHARS); //limpa o "nome" de qualquer variavel especial esquisita


        $this->email = filter_var(trim($email), FILTER_SANITIZE_EMAIL);


        $this->raw_password = trim($password); 
        $this->password_criptografada = password_hash($this->raw_password, PASSWORD_DEFAULT);

        $this->stored_users = json_decode(file_get_contents($this->storage), true); //todos os usuarios são salvos aqui por verificação
        $this->storage = "data.json";
        

        $this->emissorToken = $emissorToken; 

        //verifica se a pessoa foi convidada por alguem
        if ($emissor != null) {
        $this->emissor = filter_var(trim($emissor), FILTER_SANITIZE_SPECIAL_CHARS);
        } else{
        $this->emissor = null;
        }

        //construtor com as informações principais, nome, user, token, inicia pontuação com 0, data que fez o login, escolhe uma imagem baseada nisso(vai vir uma variavel que vai associar esse numero a uma variavel dps)
        $this-> new_user = [
            "nome" => $this->username,
            "email" => $this->email,
            "password" => $this->password_criptografada,
            "data_login" => date("H:i:s d/m/Y"),//ver se n da errado
            "token" => $this->generateToken(),
            "emissor" => $this->emissor,
            "pontos" => 0,     
            "imageNum" => (int) ((date("s")) % 6),       
        ];

        
        if($this->checkFieldValues()){
            $this->proceedUser();
        }
    }

//verifica se username, password e email digitados pelo user no form não estão vazios
    private function checkFieldValues(){
        if(empty($this->username) || empty($this->raw_password) || empty($this->email)){
            $this->erro = "Todos os campos são necessários para cadastro/login";
            return false;
        }else{ return true ;}

    }

//verifica se um email já existe no storage
//se email existe e pertecen a um nome + senha que batem, o usuario será logado
//se não, apresenta senha incorreto(caso nome + email sejam validos mas senha não) ou email já cadastrado(se apenas email existe)
private function EmailTakenVerify(){
    foreach($this->stored_users as $user){
        if($this->email == $user['email']){

            // Se o nome é igual (mesmo ignorando maiúsculas/minúsculas)
            if (strtolower($this->username) === strtolower($user['nome'])) {

                // Verifica a senha
                if(password_verify($this->raw_password, $user['password'])){

                    $_SESSION['user'] = $user;
                    header("Location: Logged.php");
                    exit; 
                    return true;
                } else {
                    $this->erro = "Senha incorreta"; //em caso de nome e email certos mas não senha
                    return true;
                }

            } else {
                $this->erro = "email já cadastrado"; //em caso de apenas email já existente
                return true;
            }
        }
    }
    // Se passou por todos e não achou o email
    return false;
}

    //verificar se o usuario já existe a partir da função "email taken verify"
    //se todas as informações são novas e validas, então, cria um usuario no JSON e mandar a pessoa para a pagina de logado
    private function proceedUser(){
        if($this->EmailTakenVerify() == FALSE){
            array_push($this->stored_users, $this->new_user);
            if(file_put_contents($this->storage, json_encode($this->stored_users, JSON_PRETTY_PRINT))){

                //aqui, a sessão especifica que cria um novo usuario, essas informações são mandadas em "file_put_encoder"

                $_SESSION['user'] = [
                "nome" => $this->username,
                "email" => $this->email,
                "data_login" => $this->new_user['data_login'],
                "token" => $this->new_user['token'],
                "emissor" => $this->emissor,
                "imageNum" => $this->new_user['imageNum'],
                ];

                //aqui, o "nome" "data login" e "imagem num" do novo usuario são mandados dentro de "receptores"(se tiver) para quem mandou o convite, apenas por questão estética para mais tarde mostrar uma lista de quem a pessoa chamou sem ter que chamar o json inteiro
                //e aumenta um ponto para o sistema de pontuação
                if($this->emissor != null &&  isset($this->emissorToken)){
                    foreach($this->stored_users as &$emissorGetter){
                        if($emissorGetter['token'] == $this->emissorToken){
                            if(!isset($emissorGetter['receptores'])) {$emissorGetter['receptores'] = [];}

                            $emissorGetter['receptores'][]=[
                                'nome' => $this->username,
                                'data_login' => $this->new_user['data_login'],
                                "imageNum" => $this->new_user['imageNum']
                            ];

                            $emissorGetter['pontos'] += 1;
                            break;

                        }
                    }
                    file_put_contents($this->storage, json_encode($this->stored_users, JSON_PRETTY_PRINT));
                }

                header("Location: Logged.php");
                exit;
            }else{return $this->erro = "Erro ao logar";}
        }
    }

    private function generateToken($tamanho = 16) {
        return bin2hex(random_bytes($tamanho));
    }



}