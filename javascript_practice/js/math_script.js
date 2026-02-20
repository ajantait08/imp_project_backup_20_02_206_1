console.log(Math.round(123.56));
console.log(Math.floor(123.78));
console.log(Math.ceil(123.78));
console.log(Math.floor(1));
console.log(Math.floor(1.5));
console.log(Math.floor(1.9));
console.log(Math.floor(2.6));
console.log(Math.floor(-2.6));
console.log('Minimum Number'+' '+ Math.min(...[2,3,5,6]));
console.log('Maximum Number' +' '+ Math.max(...[2,3,6,7]));

let obj1 = [{price :  50}, {price : 60}, {price : 70}];

const marks1 = obj1.map((marks) => {
    return marks.price;
});

console.log(marks1);

console.log('Marks Minimum'+' '+ Math.min(...marks1));
console.log('Marks Maximum' +' '+ Math.max(...marks1));

const min = 5;
const max = 25;
console.log(Math.random() * (max - min + 1) + min);

// Here Math.random() is a function that returns a random number between 0 and 1.
// (max - min + 1) is the range of the random number.
// + min is the minimum number of the random number.
// Math.random() * (max - min + 1) + min is the random number between the minimum and maximum number.




