document.addEventListener('DOMContentLoaded', function(){
  const input = document.querySelector('.search-form input[name=q]');
  if(!input) return;
  input.addEventListener('keydown', function(e){
    if(e.key === 'Enter') return; // allow normal submit
  });
});


// Simple Auto Slider
let slideIndex = 0;
showSlides();

function showSlides() {
  let slides = document.getElementsByClassName("slides");
  for (let i = 0; i < slides.length; i++) {
    slides[i].style.display = "none";
  }
  slideIndex++;
  if (slideIndex > slides.length) {slideIndex = 1}
  slides[slideIndex-1].style.display = "block";
  setTimeout(showSlides, 4000); // Change every 4s
}
