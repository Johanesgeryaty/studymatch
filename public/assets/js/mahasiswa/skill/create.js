/*
|--------------------------------------------------------------------------
| StudyMatch - Skill Create
|--------------------------------------------------------------------------
*/

let masterySelected = [];
let beginnerSelected = [];

/*
|--------------------------------------------------------------------------
| Init
|--------------------------------------------------------------------------
*/

document.addEventListener("DOMContentLoaded", function () {

    // Restore old selected mastery
    document.querySelectorAll(".mastery-chip.selected").forEach(chip => {
        masterySelected.push(chip.dataset.id);
    });

    // Restore old selected beginner
    document.querySelectorAll(".beginner-chip.selected").forEach(chip => {
        beginnerSelected.push(chip.dataset.id);
    });

    updateMasteryInputs();
    updateBeginnerInputs();

    updateCounter();

});


/*
|--------------------------------------------------------------------------
| Toggle Mastery
|--------------------------------------------------------------------------
*/

function toggleMastery(element) {

    const id = element.dataset.id;

    if (element.classList.contains("selected")) {

        element.classList.remove("selected");

        masterySelected = masterySelected.filter(item => item != id);

    } else {

        element.classList.add("selected");

        masterySelected.push(id);

    }

    updateMasteryInputs();
    updateCounter();
    hideAlert();

}


/*
|--------------------------------------------------------------------------
| Toggle Beginner
|--------------------------------------------------------------------------
*/

function toggleBeginner(element) {

    const id = element.dataset.id;

    if (element.classList.contains("selected")) {

        element.classList.remove("selected");

        beginnerSelected = beginnerSelected.filter(item => item != id);

    } else {

        element.classList.add("selected");

        beginnerSelected.push(id);

    }

    updateBeginnerInputs();
    updateCounter();
    hideAlert();

}


/*
|--------------------------------------------------------------------------
| Hidden Input Mastery
|--------------------------------------------------------------------------
*/

function updateMasteryInputs() {

    let container = document.getElementById("masteryInputs");

    container.innerHTML = "";

    masterySelected.forEach(function (id) {

        container.innerHTML += `
            <input
                type="hidden"
                name="mastery[]"
                value="${id}">
        `;

    });

}


/*
|--------------------------------------------------------------------------
| Hidden Input Beginner
|--------------------------------------------------------------------------
*/

function updateBeginnerInputs() {

    let container = document.getElementById("beginnerInputs");

    container.innerHTML = "";

    beginnerSelected.forEach(function (id) {

        container.innerHTML += `
            <input
                type="hidden"
                name="beginner[]"
                value="${id}">
        `;

    });

}


/*
|--------------------------------------------------------------------------
| Counter
|--------------------------------------------------------------------------
*/

function updateCounter() {

    document.getElementById("masteryNum").innerText =
        masterySelected.length;

    document.getElementById("beginnerNum").innerText =
        beginnerSelected.length;

}


/*
|--------------------------------------------------------------------------
| Alert
|--------------------------------------------------------------------------
*/

function showAlert(message) {

    const alertBox = document.getElementById("alertBox");
    const alertMsg = document.getElementById("alertMsg");

    alertMsg.innerText = message;

    alertBox.classList.add("show");

    window.scrollTo({
        top: 0,
        behavior: "smooth"
    });

}

function hideAlert() {

    document.getElementById("alertBox")
        .classList.remove("show");

}


/*
|--------------------------------------------------------------------------
| Submit
|--------------------------------------------------------------------------
*/

document.getElementById("submitBtn").addEventListener("click", function () {

    hideAlert();

    if (masterySelected.length == 0) {

        showAlert("Silakan pilih minimal satu Skill Mastery.");

        return;

    }

    if (beginnerSelected.length == 0) {

        showAlert("Silakan pilih minimal satu Skill Beginner.");

        return;

    }

    this.disabled = true;

    this.innerHTML = `
        <span class="spinner-border spinner-border-sm me-2"></span>
        Menyimpan...
    `;

    document.getElementById("skillForm").submit();

});
