// Booking Form Validation
function bookNow(){
  alert("Your booking request has been submitted!");
}

// Contact Form Validation
function sendMessage(){
  alert("Thank you for contacting us!");
}

// Gallery Image Click
document.addEventListener("DOMContentLoaded",()=>{
  const images=document.querySelectorAll(".gallery img");
  images.forEach(img=>{
    img.addEventListener("click",()=>{
      window.open(img.src,"_blank");
    });
  });
});
