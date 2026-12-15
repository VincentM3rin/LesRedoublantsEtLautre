const connect = document.querySelector("#connect");
const create = document.querySelector("#create")

console.log(connect)
console.log(create)

connect.addEventListener("click", toggleConnect)
create.addEventListener("click", toggleCreate)

function toggleConnect(){

    connect.classList.remove("desactive")
    create.classList.add("desactive")
}

function toggleCreate(){
    create.classList.remove("desactive")
    connect.classList.add("desactive")
}