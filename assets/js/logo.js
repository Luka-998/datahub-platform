const imageTopLeft = document.querySelector('.img1');
const homepageImg = "/WebApp/assets/artificial-intelligence-svgrepo-com.svg";
const datasetImg = '/WebApp/assets/artificial-intelligence-dataset-page-svgrepo-com.svg';

function changeColor() {
  this.style.backgroundColor = "rgb(224, 174, 80)";
  this.style.borderRadius= "25px";
};

function removeColor() {
  this.style.backgroundColor = "";
};

imageTopLeft.addEventListener('mouseover',changeColor);
imageTopLeft.addEventListener('mouseleave',removeColor);



