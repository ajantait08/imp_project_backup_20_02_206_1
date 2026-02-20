

// let div = document.querySelector('.box');
// console.log(div);
// div.setAttribute('class',`${div.getAttribute('class')} box2`);


// let grandParent = document.querySelector('.grandParent');
// let parent = document.querySelector('.parent');
// let child = document.querySelector('.child');

// grandParent.addEventListener('click',function(event){
//     alert("GrandParent pe click hua !!");
//     console.log(event.target);
//     console.log(event.currentTarget);
//     console.log(this);
// },true);

// parent.addEventListener('click',function(event){
//     //alert("Parent pe click hua !!");
//     alert("Parent pe click hua !!");
//     console.log(event.target);
//     console.log(event.currentTarget);
//     console.log(this);
// },true);

// child.addEventListener('click',function(event){
//     alert("Child pe click hua !!");
//     console.log(event.target);
//     console.log(event.currentTarget);
//     console.log(this);
// },true);


// By default the event bubbling phase is enabled , in event bubbling the events travel from child to grandparent.
// On enabling true as other option , the event capturing phase is enabled , in event capturing phase , the events travel from grandparents to child.

let container = document.querySelector('.container');

// container.childNodes.forEach((elem) => {
//    elem.addEventListener('click',()=>{
//        console.log(elem.innerText);
//    });
// });
container.addEventListener('click',(event)=>{
    //console.log(event.target);
    //console.log(event.currentTarget);
    let targetElem = event.target;
    if(targetElem.className === 'box'){
        console.log(targetElem.textContent);
    }
});







