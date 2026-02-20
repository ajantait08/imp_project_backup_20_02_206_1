

function prevent_variable_override(num1,num2){
    //"use strict";
    const args = Object.freeze({num1,num2}); 
    args.num1 = 2;
    args.num2 = 3;
    console.log(`num1: ${args.num1},num2 : ${args.num2}`); // This will log the values of num1 and num2 defined in the function scope.
    
}

prevent_variable_override(1,2);