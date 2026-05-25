const viewBtn = document.getElementById("viewBtn");
const clearBtn = document.getElementById("clearBtn");
const employeeSearch = document.getElementById("employeeSearch");
const placeholderCard = document.getElementById("placeholderCard");

const rahulCard = document.getElementById("rahulCard");
const priyaCard = document.getElementById("priyaCard");
const arjunCard = document.getElementById("arjunCard");
const nehaCard = document.getElementById("nehaCard");
const karanCard = document.getElementById("karanCard");

// VIEW DETAILS
viewBtn.addEventListener("click", function () {
    const searchValue = employeeSearch.value.trim().toLowerCase();

    // RESET DISPLAY (Hide all cards initially)
    rahulCard.classList.add("d-none");
    priyaCard.classList.add("d-none");
    arjunCard.classList.add("d-none");
    nehaCard.classList.add("d-none");
    karanCard.classList.add("d-none");

    // VALIDATION
    if (!searchValue) {
        alert("Please enter employee username.");
        placeholderCard.classList.remove("d-none");
        return;
    }

    placeholderCard.classList.add("d-none");

    // SHOW PANELS
    if (searchValue === "rahul" || searchValue === "rahul sharma") {
        rahulCard.classList.remove("d-none");
    } 
    else if (searchValue === "priya" || searchValue === "priya mehta") {
        priyaCard.classList.remove("d-none");
    } 
    else if (searchValue === "arjun" || searchValue === "arjun verma") {
        arjunCard.classList.remove("d-none");
    } 
    else if (searchValue === "neha" || searchValue === "neha kapoor") {
        nehaCard.classList.remove("d-none");
    } 
    else if (searchValue === "karan" || searchValue === "karan singh") {
        karanCard.classList.remove("d-none");
    } 
    else {
        placeholderCard.classList.remove("d-none");
        alert("Employee not found.");
    }
});

// CLEAR PANEL
clearBtn.addEventListener("click", function () {
    employeeSearch.value = "";
    placeholderCard.classList.remove("d-none");

    rahulCard.classList.add("d-none");
    priyaCard.classList.add("d-none");
    arjunCard.classList.add("d-none");
    nehaCard.classList.add("d-none");
    karanCard.classList.add("d-none");
});