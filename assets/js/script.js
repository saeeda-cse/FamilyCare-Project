const backToTop=document.getElementById("backToTop");

window.addEventListener("scroll",()=>{

if(window.scrollY>300){

backToTop.classList.add("show");

}else{

backToTop.classList.remove("show");

}

});

backToTop.addEventListener("click",()=>{

window.scrollTo({

top:0,

behavior:"smooth"

});

});

const navbar = document.querySelector(".custom-navbar");

window.addEventListener("scroll", () => {

    if (window.scrollY > 50) {
        navbar.classList.add("navbar-scrolled");
    } else {
        navbar.classList.remove("navbar-scrolled");
    }

});

const reveals=document.querySelectorAll(".reveal,.reveal-left,.reveal-right");

function revealElements(){

reveals.forEach(item=>{

const windowHeight=window.innerHeight;

const revealTop=item.getBoundingClientRect().top;

const revealPoint=120;

if(revealTop<windowHeight-revealPoint){

item.classList.add("active");

}

});

}

window.addEventListener("scroll",revealElements);

revealElements();

const counters=document.querySelectorAll(".counter");

const animateCounters=()=>{

counters.forEach(counter=>{

const target=+counter.dataset.target;

let count=0;

const increment=target/80;

const update=()=>{

count+=increment;

if(count<target){

counter.innerText=Math.ceil(count);

requestAnimationFrame(update);

}else{

counter.innerText=target;

}

};

update();

});

};

const stats=document.querySelector(".stats");

let started=false;

window.addEventListener("scroll",()=>{

if(!stats||started) return;

const top=stats.getBoundingClientRect().top;

if(top<window.innerHeight-120){

started=true;

animateCounters();
}
});
const glow=document.querySelector(".mouse-glow");
document.addEventListener("mousemove",(e)=>{
glow.style.left=e.clientX+"px";
glow.style.top=e.clientY+"px";
});
window.addEventListener("load",()=>{
const preloader=document.getElementById("preloader");
setTimeout(()=>{
preloader.classList.add("hide");
},1200);
});
function setupPasswordToggle(buttonId, inputId) {

    const button = document.getElementById(buttonId);
    const input = document.getElementById(inputId);

    if (!button || !input) return;

    button.addEventListener("click", function (e) {

        e.preventDefault();

        input.type = input.type === "password" ? "text" : "password";

        const icon = button.querySelector("i");

        if (input.type === "text") {
            icon.classList.replace("fa-eye", "fa-eye-slash");
        } else {
            icon.classList.replace("fa-eye-slash", "fa-eye");
        }

    });

}

setupPasswordToggle("togglePassword", "password");
setupPasswordToggle("toggleConfirmPassword", "confirm_password");
const email=document.getElementById("email");
if(email){
email.addEventListener("blur",()=>{
const pattern=/^[^\s@]+@[^\s@]+\.[^\s@]+$/;
if(email.value===""){
email.classList.remove("valid","invalid");
}
else if(pattern.test(email.value)){
email.classList.add("valid");
email.classList.remove("invalid");
}
else{
email.classList.add("invalid");
email.classList.remove("valid");
}
});
}
const loginForm=document.getElementById("loginForm");
if(loginForm){
loginForm.addEventListener("submit",function(e){
let valid=true;
const email=document.getElementById("email");
const password=document.getElementById("password");
const emailError=document.getElementById("emailError");
const passwordError=document.getElementById("passwordError");
emailError.textContent="";
passwordError.textContent="";
if(email.value.trim()===""){
emailError.textContent="Please enter your email.";
valid=false;
}
if(password.value.trim()===""){
passwordError.textContent="Please enter your password.";
valid=false;
}
if(!valid){
e.preventDefault();
}
});
}
const loginBtn=document.getElementById("loginBtn");
const spinner=document.getElementById("loginSpinner");
if(loginForm){
loginForm.addEventListener("submit",function(e){
if(email.value.trim()===""||password.value.trim()==="") return;
loginBtn.disabled=true;
spinner.classList.remove("d-none");
loginBtn.querySelector(".btn-text").textContent="Logging in...";
});
}