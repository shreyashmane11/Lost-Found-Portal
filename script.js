let items = [];
let currentType = "lost";

const board = document.getElementById("board");
const overlay = document.getElementById("overlay");

/* -------------------- Load Items -------------------- */

async function loadItems() {

    const response = await fetch("api/get_items.php");

    items = await response.json();

    render();

}

loadItems();

/* -------------------- Render Cards -------------------- */

function render() {

    const search = document
        .getElementById("searchInput")
        .value
        .toLowerCase();

    const filter = document
        .getElementById("statusFilter")
        .value;

    board.innerHTML = "";

    const data = items.filter(item => {

        const matchSearch =
            item.title.toLowerCase().includes(search) ||
            item.location.toLowerCase().includes(search);

        const matchFilter =
            filter === "all" ||
            item.type === filter;

        return matchSearch && matchFilter;

    });

    if (data.length === 0) {

        board.innerHTML =
        "<h2 style='text-align:center;'>No Items Found</h2>";

        return;
    }

    data.forEach(item => {

        board.innerHTML += `

        <div class="card">

            <span class="status ${item.type}">
                ${item.type.toUpperCase()}
            </span>

            <h3>${item.title}</h3>

            <p>${item.description}</p>

            <p><b>Location :</b> ${item.location}</p>

            <p><b>Date :</b> ${item.item_date}</p>

            <p><b>Posted :</b> ${item.posted_at}</p>

            <button
            class="showBtn"
            onclick="showContact('${item.contact}')">

            Contact

            </button>

            <button
            class="deleteBtn"
            onclick="deleteItem(${item.id})">

            Delete

            </button>

        </div>

        `;

    });

}

/* -------------------- Search -------------------- */

document
.getElementById("searchInput")
.addEventListener("input",render);

document
.getElementById("statusFilter")
.addEventListener("change",render);

/* -------------------- Modal -------------------- */

document
.getElementById("openModal")
.onclick=()=>{

overlay.style.display="flex";

};

document
.getElementById("closeModal")
.onclick=()=>{

overlay.style.display="none";

};

document
.getElementById("cancelModal")
.onclick=()=>{

overlay.style.display="none";

};

/* -------------------- Type Button -------------------- */

document
.querySelectorAll(".type")
.forEach(button=>{

button.onclick=function(){

document
.querySelectorAll(".type")
.forEach(btn=>btn.classList.remove("active"));

this.classList.add("active");

currentType=this.dataset.type;

}

});

/* -------------------- Add Item -------------------- */

document
.getElementById("submitModal")
.onclick=async()=>{

const item={

type:currentType,

title:document.getElementById("f-title").value,

description:document.getElementById("f-desc").value,

location:document.getElementById("f-location").value,

item_date:document.getElementById("f-date").value,

contact:document.getElementById("f-contact").value

};

const response=await fetch("api/add_item.php",{

method:"POST",

headers:{

"Content-Type":"application/json"

},

body:JSON.stringify(item)

});

const result=await response.json();

if(result.success){

alert("Item Added Successfully");

overlay.style.display="none";

loadItems();

document.getElementById("f-title").value="";
document.getElementById("f-desc").value="";
document.getElementById("f-location").value="";
document.getElementById("f-date").value="";
document.getElementById("f-contact").value="";

}else{

alert("Failed");

}

};

/* -------------------- Delete -------------------- */

async function deleteItem(id){

if(confirm("Delete this item?")){

const response=await fetch("api/delete_item.php",{

method:"POST",

headers:{

"Content-Type":"application/json"

},

body:JSON.stringify({

id:id

})

});

const result=await response.json();

if(result.success){

loadItems();

}

}

}

/* -------------------- Contact -------------------- */

function showContact(contact){

alert("Contact : " + contact);

}