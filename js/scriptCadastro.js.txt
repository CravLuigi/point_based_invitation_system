 const form = document.getElementById('form');
    const campos = document.querySelectorAll('.required');
    const spans = document.querySelectorAll('.span-required');
    const emailRegex = /^\w+([-.']\w+)*@\w+([-.]\w+)*\.\w+([-.]\w+)*$/; 
 
    form.addEventListener("submit", function(event) {
    const nomeValido = validacaoNome();
    const emailValido = emailValidate();
    const senhaValida = mainPasswordValidate();
        //as validações devem retornar ou true ou false
        
        //se validações falharem, previne o envio
    if (!nomeValido || !emailValido || !senhaValida) {
        event.preventDefault(); // impede o envio
        
    } });

    //mostra bora de erro e exibe span
    function setError(index, message = null){
	campos[index].style.border='2px solid #C21717';
    spans[index].style.display = 'block';
    if(message){
        spans[index].textContent = message;
    }
}
    //remove mensagem de erro
    function removeError(index){
    campos[index].style.border=''; 
    spans[index].style.display = 'none';
    }

    function emailValidate(){
        if(!emailRegex.test(campos[1].value))
        {
            setError(1);
        }
        else
        {
            removeError(1);
        }
	

} 


    function mainPasswordValidate(){
        const senha = campos[2].value;
        let mensagemErro = [];
        if(senha.length<8){	
            mensagemErro.push("A senha precisa ter pelo menos 8 caracteres");
        }

        let temMaiuscula = false;
        let temMinuscula = false;
        let temNumero = false;
        let temEspecial = false;
        let specialChar = "!@#$%&+=-_ç *()?;:~{}\[]/áâÂâãÂÃéÈíÌóÔõôÕÒúÙ"
        
        for(let i = 0; i < senha.length; i++){
            const char = senha[i];
            if(char >= 'A' && char <= 'Z'){
                temMaiuscula = true;
            }
            if(char >= 'a' && char <= 'z'){
                temMinuscula = true;
            }
            if(char >= '0' && char <= '9'){
                temNumero = true;
            }

            if(specialChar.includes(senha[i])){
                temEspecial = true;
            }
        }

        if (!temMaiuscula) mensagemErro.push("A senha precisa conter uma letra maiúscula");
        if (!temMinuscula) mensagemErro.push("A senha precisa conter uma letra minúscula");
        if (!temNumero) mensagemErro.push("A senha precisa conter um número");
        if (!temEspecial) mensagemErro.push("A senha precisa conter um caractere especial (@#$%)");


        if(mensagemErro.length > 0){
            const mensagem = mensagemErro.join(" + ");
            setError(2, mensagem);
        } else {
            removeError(2);
        }
    }


    function validacaoNome(){
        if(campos[0].value.length < 3){
            setError(0);
        } 
        else{
            removeError(0);
        }
    }