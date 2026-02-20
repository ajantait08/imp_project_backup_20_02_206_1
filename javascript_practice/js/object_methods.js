document.getElementById('changeWithJSExampleFiles').innerText = "Object Methods";

const jonas = {
    firstName : 'Jonas',
    lastName : 'xyzLastName',
    birthYear : 1991,
    job: 'teacher',
    friends : ['Michael','Peter','Steven'],
    hasDriversLicense : true,
    // calcAge : function(birthYear){
    //     return 2037 - birthYear;
    // }
    // calcAge : function(){
    //     console.log(this);
    //     return 2037 - this.birthYear;
    // }
    calcAge : function(){
        this.age = 2037 - this.birthYear;
        return this.age;
    },

    summarizePerson : function(){
        return `${this.firstName} is a ${this.calcAge()} old ${this.job} , and he has   driver's license.`
    }

};

//console.log(jonas.calcAge(1991));
//console.log(jonas['calcAge'](1991));
console.log(jonas['calcAge']());
console.log(jonas.summarizePerson());
// console.log(jonas.age);
// console.log(jonas.age);
// console.log(jonas.age);
