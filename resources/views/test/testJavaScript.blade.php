<!DOCTYPE html>
<html>
<body>

<h1>JavaScript Operators</h1>
<h2>The typeof Operator</h2>
<p>The typeof operator returns the type of a variable or an expression.</p>

<p id="demo"></p>

<script>
let header="JavASCRIPT Lessons";
let tag=['introduction','operators','functions'];

let thing=`<h2> ${header}</h2><ul>`;

for(const t of tag){
    thing+=`<li>${t}</li>`;

}
thing+='</ul>';

document.getElementById("demo").innerHTML=thing;    

</script>
<select id="rolefilter" onchange="filterUsers()">
    <option value="all">All</option>
    <option value="Student">Student</option>
    <option value="Lecturer">Lecturer</option>
    <option value="Admin">Admin</option>
</select>   

<ul id="userList"></ul>

<script>
let users = [
  { id: 1, name: "Madhavi", role: "Student" },
  { id: 2, name: "Nimal", role: "Lecturer" },
  { id: 3, name: "Kamal", role: "Student" },
  { id: 4, name: "Saman", role: "Admin" }
];

displayUsers(users);

function filterUsers() {
    let selectedRole = document.getElementById("rolefilter").value;

    if (selectedRole === "all") {
        displayUsers(users);
    } else {
        let filtered = users.filter(u => u.role === selectedRole);
        displayUsers(filtered);
    }
}

function displayUsers(userArray) {
    let list = document.getElementById("userList");
    list.innerHTML = "";

    userArray.forEach(u => {
        let li = document.createElement("li");
        li.textContent = u.name + " - " + u.role;
        list.appendChild(li);
    });
}
</script>


              
  

</body>
</html>
