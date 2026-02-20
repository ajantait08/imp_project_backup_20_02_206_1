// This is a single line of code

console.log(100); 
// Here console is the global object and log is a method of the console object.We use '.' notation to access
// the variables and methods of the global object.
console.log("Hello World");
console.log(20,'Hello',true);
const x = 100;
console.log(x);
console.error("This is an error message");
console.warn("This is a warning message");
console.table({
    name:'Brad',
    email:'brad@gmail.com'
});
console.group('simple');
console.log(x);
console.error("This is an error message");
console.warn("This is a warning message");
console.groupEnd();

const styles = 'padding:10px;backgroud-color:white;color:green';
console.log('%c Hello World',styles);

/* Examples of
Multi-line comments is as provided
below */








