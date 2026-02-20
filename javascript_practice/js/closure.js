const secureBooking = function() {
    let passengerCount = 0;
    passengerCount++; // 
    
    return function(){
        
          // passenger Count defined in the parent function. 
        console.log(`${passengerCount} passenger${passengerCount > 1 ? 's' : ''}`);

    }
}

const booker = secureBooking(); // Here the Global Scope only contains secure bookings.
//console.log(booker);
console.log(booker());
console.log(booker());
//console.log(passengerCount);

