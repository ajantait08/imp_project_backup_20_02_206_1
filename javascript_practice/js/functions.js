// Function Declaration
function calcAge1(birthYear){
    return 1991 - birthYear;
}

const age1 = calcAge1(1957);

// Function Expression
const calcAge2 = function(birthYear){
    return 1991 - birthYear;
}

const age2 = calcAge2(1957);

console.log(age1,age2);


