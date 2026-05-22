function togglePassword(fieldId, element) {
    const input = document.getElementById(fieldId);

    if (input.type === "password") {
        input.type = "text";
        element.innerHTML = "🙈";
    } else {
        input.type = "password";
        element.innerHTML = "👁";
    }
}

document.addEventListener("DOMContentLoaded", function(){

let slides = document.querySelectorAll(".slide");
let index = 0;

function showSlides(){

slides.forEach(slide => slide.classList.remove("active"));

index++;

if(index > slides.length){
index = 1;
}

slides[index-1].classList.add("active");

}

showSlides();
setInterval(showSlides,2000);

});