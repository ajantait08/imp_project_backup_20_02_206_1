function x(){
    var b = 7;
    var a= 100 + 1;
    return function y(){
        //a= 100 + 1;
        
        console.log(a);
        console.log(b);
        
    }
    
    //return y;
    
}
var z = x();
z();
z();
z();