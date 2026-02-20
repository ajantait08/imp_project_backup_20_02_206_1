let userContainer = document.querySelector('.userContainer');
let searchInput = document.querySelector('#searchInput');
const users = [
   {
      profileUrl : 'https://img.freepik.com/free-photo/young-sensitive-man-thinking_23-2149459724.jpg?semt=ais_hybrid&w=740',
      name : 'Luella Hettinger',
      email : 'luella.hettinger@testing.com'
   },
   {
    profileUrl : 'https://media.istockphoto.com/id/906808234/photo/handsome-man.jpg?s=612x612&w=0&k=20&c=Ec8IY-ETslaS56vmO77BJyEOpPM1hzJlLbs6xeKRoAc=',
    name : 'Rudolph Doyle',
    email : 'rudolph.doyle@testing.com'
    },
    {
    profileUrl : 'https://media.istockphoto.com/id/1411160666/photo/confident-female-with-bold-personality-and-cool-attitude-portrait-of-an-edgy-young-woman.jpg?s=612x612&w=0&k=20&c=qfAQM7x5YwXDayf04bmq7SHsqUWlZP-gA6cO4pKaGcc=',
    name : 'Nickolas Schowalter',
    email : 'nickolas.schowalter@testing.com'
    },
    {
    profileUrl : 'https://img.freepik.com/free-photo/young-sensitive-man-thinking_23-2149459724.jpg?semt=ais_hybrid&w=740',
    name : 'Stone Pacocha',
    email : 'stone.pacocha@testing.com'
    },
    {
    profileUrl : 'https://static.vecteezy.com/system/resources/thumbnails/047/065/658/small/a-stunning-woman-model-in-a-vibrant-outfit-poses-against-a-bold-orange-and-pink-backdrop-photo.jpeg',
    name : 'Itzel Goodwin',
    email : 'itzel.goodwin@testing.com'
    }
]

function renderedUsers(arr){
userContainer.innerHTML = "";
arr.map((obj) => {
  let {profileUrl , name , email} = obj
  let divElem = document.createElement('div');
  divElem.className = 'userItem';
  divElem.innerHTML = `<div class="image">
                <img src="${profileUrl}" alt="error loading image">
                </div>
                <div class="userDetails">
                <h3>${name}</h3>
                <p>${email}</p>
                </div>`;
  userContainer.append(divElem);  
});
}

renderedUsers(users);

function handleSearch(e){
  let searchValue = e.target.value;
  console.log(searchValue);
  let filteredUsers = users.filter(obj => {
      //console.log(obj.name.toLowerCase().includes(searchValue.toLowerCase()));
      return obj.name.toLowerCase().includes(searchValue.toLowerCase())
  });
  renderedUsers(filteredUsers);
}

searchInput.addEventListener('input',handleSearch)
