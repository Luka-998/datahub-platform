//effects for header buttons - on click

const myButtons = document.querySelectorAll(".a1");


function colorOn() {
    this.style.backgroundColor='rgb(194, 143, 3)';
    this.style.borderRadius = "10px";
    /*
    if (this) {
        console.log("da");
    }*/
}

function colorButtons(button) {
    // mouseover only -> button.addEventListener('mouseover',ezx);
    /*debug
    if (button) {
        console.log("OKOK");
    }*/

    //mouseover + mouseleave

    // Mistake 1, if(button) does not check if mouse is on button!!! it's always truthy because it renders html
    // else would never be executed

    // Browser already registers event listeners;
    /*if (button) {
        button.addEventListener('mouseover',ezx);
    } else {
        button.addEventListener('mouseleave',() => {
            style.backgroundColor = '';
        });
    }; */

    button.addEventListener('mouseover',colorOn);
    button.addEventListener('mouseleave', (button) => {
        button.target.style.backgroundColor ="";
    })

    

};

myButtons.forEach(colorButtons);