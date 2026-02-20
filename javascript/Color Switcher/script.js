let randomBtn = document.querySelector('.randomBtn')
let colorInput = document.querySelector('#colorInput')
let applyBtn = document.querySelector('.applyBtn')
//let currentColor = document.querySelector('.currentColor')
let currentColorValue = document.querySelector('.currentColorValue')
let container = document.querySelector('.container')

const colorArray = ['red', 'green', 'blue', 'yellow', 'purple', 'orange','lightseagreen','cyan','tomato','violet','pink','black','lightcoral','aqua'];

const generateRandomColor = () => {
    const randomNumber = Math.floor(Math.random()*colorArray.length)
    return colorArray[randomNumber]
}



const changeColor = (color) => {
    container.style.backgroundColor = color
}

const handleRandomBtnClick = () => {    
    let color = generateRandomColor();
    changeColor(color);
    currentColorValue.innerText = color;
}

const handleApplyBtnClick = () => {
   const color = colorInput.value;   
   changeColor(color);
   currentColorValue.innerText = color;
   colorInput.value = '';
   colorInput.focus();
   colorInput.blur();        
}


randomBtn.addEventListener('click', handleRandomBtnClick)
applyBtn.addEventListener('click',handleApplyBtnClick)
