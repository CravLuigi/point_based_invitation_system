const animalImages = document.querySelectorAll('.animalImage');

animalImages.forEach(image => {
const valor = parseInt(image.dataset.number);

let imageFile;

//os valores de ['user']['imageNum'] são associados a imagem nesse codigo, com 6 opções possiveis
switch(valor){
    case 0:
        imageFile = "user/images/GreenTurtle.jpg"
        break;
    case 1:
        imageFile = "user/images/BlueFish.png"
        break;
    case 2:
        imageFile = "user/images/RedBird.jpg"
        break;
    case 3:
        imageFile = "user/images/OrangeDog.jpg"
        break;
    case 4:
        imageFile = "user/images/BlackCat.jpg"
        break;
    case 5:
        imageFile = "user/images/WhiteBunny.jpg"
        break;
    default:
        imageFile = "user/images/DefaultError.jpg"

    
}

image.src = imageFile;

});

//O botão só será mostrado se receptores não for null
const buttonFriend = document.getElementById("friendlistButton");
const friendcard = document.getElementById("friendlist");

buttonFriend.addEventListener("click", event => {
	if(friendcard.style.display === "flex"){
	friendcard.style.display = "none";
    buttonFriend.textContent = "Show Friends";
}else{
	friendcard.style.display = "flex";
	buttonFriend.textContent = "Hide";	
	}});
