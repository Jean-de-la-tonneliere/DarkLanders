
"use strict";

// ==================================================
// CONFIGURATION
// ==================================================

const API_URL = "../api/admin.php";

let data = null;
let currentCategory = null;
let currentAction = null;
let selectedItemKey = null;

// BOOTSTRAP ELEMENTS
const modalElement = document.getElementById("adminModal");
const adminModal = new bootstrap.Modal(modalElement);
const adminForm = document.getElementById("adminForm");
const itemSelect = document.getElementById("itemSelect");
const selectionContainer =
    document.getElementById("selectionContainer");
const musicFields = document.getElementById("musicFields");
const concertFields = document.getElementById("concertFields");
const deleteConfirmation =
    document.getElementById("deleteConfirmation");
const submitButton = document.getElementById("submitButton");
const adminMessage = document.getElementById("adminMessage");

// API REQUEST HANDLER
async function apiRequest(method, payload = null) {
    const options = {
        method: method,
        credentials: "same-origin",
        headers: {
            "Accept": "application/json"
        }
    };

    if (payload !== null) {
        options.headers["Content-Type"] = "application/json";
        options.body = JSON.stringify(payload);
    }

    const response = await fetch(API_URL, options);
    const result = await response.json();

    if (!response.ok) {
        if (response.status === 401) {
            throw new Error(
                "Accès refusé. Veuillez vous connecter en tant qu'administrateur."
            );
        }
        throw new Error(
            result.error || "Une erreur est survenue."
        );
    }
    return result;
}

// LOAD JSON DATA
async function loadData() {
    try {
        data = await apiRequest("GET");
        console.log("JSON loaded:", data);
        return true;
    } catch (error) {
        console.error(error);
        showMessage(error.message, "danger");
        return false;
    }
}

// DISPLAY MESSAGES
function showMessage(message, type = "success") {
    adminMessage.textContent = message;
    adminMessage.className = `alert alert-${type} mt-3`;
}

// FORM UTILITIES
function toggleSection(section, visible) {
    section.hidden = !visible;
    section.querySelectorAll("input, textarea, select").forEach(
        field => {
            field.disabled = !visible;
        }
    );
}

function resetForm() {
    adminForm.reset();
    selectedItemKey = null;

    itemSelect.innerHTML =
        '<option value="">Choisir un élément</option>';

    itemSelect.required = false;

    toggleSection(selectionContainer, false);
    toggleSection(musicFields, false);
    toggleSection(concertFields, false);

    deleteConfirmation.hidden = true;
}

// POPULATE SELECT
function populateSelection(items, type) {
    itemSelect.innerHTML =
        '<option value="">Choisir un élément</option>';

    Object.entries(items).forEach(([key, item]) => {
        const option = document.createElement("option");
        option.value = key;

        if (type === "music") {
            option.textContent =
                `${item.title} - ${item.artist}`;

        } else {
            option.textContent =
                `${key} - ${item.title}`;
        }
        itemSelect.appendChild(option);
    });
}

// OPEN MODAL
async function openAdminModal(category, action) {
    if (!data) {
        const loaded = await loadData();
        if (!loaded) return;
    }

    resetForm();
    currentCategory = category;
    currentAction = action;

    const isMusic = category === "music";
    const isAdd = action === "add";
    const isEdit = action === "edit";
    const isRemove = action === "remove";

    // MODAL TITLE
    let title;

    if (isMusic) {
        title = {
            add: "Ajouter une musique",
            edit: "Modifier une musique",
            remove: "Retirer une musique"
        }[action];
    } else {
        const categoryName =
            category === "past"
                ? "un concert passé"
                : "un concert à venir";

        title = {
            add: `Ajouter ${categoryName}`,
            edit: `Modifier ${categoryName}`,
            remove: `Retirer ${categoryName}`
        }[action];
    }
    document.getElementById("adminModalTitle").textContent = title;

    // SELECT EXISTING ITEM
    if (!isAdd) {
        toggleSection(selectionContainer, true);
        itemSelect.required = true;
        if (isMusic) {
            populateSelection(
                data["music-set"],
                "music"
            );
        } else {
            populateSelection(
                data.concerts[category],
                "concert"
            );
        }
    }

    // MUSIC FIELDS
    if (isMusic && !isRemove) {
        toggleSection(musicFields, true);
    }

    // CONCERT FIELDS
    if (!isMusic && !isRemove) {
        toggleSection(concertFields, true);
    }

    // DELETE
    if (isRemove) {
        deleteConfirmation.hidden = false;
    }

    // BUTTON
    submitButton.textContent =
        isRemove ? "Supprimer" : "Valider";
    submitButton.className =
        isRemove
            ? "btn btn-danger w-100"
            : "btn btn-dark w-100";
    adminModal.show();
}

// BUTTON EVENTS
document.querySelectorAll("[data-category][data-action]").forEach(
    button => {
        button.addEventListener("click", () => {
            openAdminModal(
                button.dataset.category,
                button.dataset.action
            );
        });
    }
);

// SELECT EXISTING ITEM
itemSelect.addEventListener("change", () => {
    selectedItemKey = itemSelect.value;
    if (!selectedItemKey) return;


    // MUSIC
    if (currentCategory === "music") {
        if (currentAction === "edit") {
            const music =
                data["music-set"][selectedItemKey];
            document.getElementById("musicTitle").value =
                music.title;
            document.getElementById("musicArtist").value =
                music.artist;
        }
        return;
    }

    // CONCERTS
    if (currentAction === "edit") {
        const concert =
            data.concerts[currentCategory][selectedItemKey];
        document.getElementById("concertDate").value =
            selectedItemKey;
        document.getElementById("concertTitle").value =
            concert.title;
        document.getElementById("concertDescription").value =
            concert.description;
        document.getElementById("concertUrl").value =
            concert.url;
        document.getElementById("concertAltUrl").value =
            concert.alt_url;
        document.getElementById("concertTime").value =
            concert.time;
        document.getElementById("concertLocation").value =
            concert.location;
    }
});

// GET MUSIC FORM DATA
function getMusicFormData() {
    return {
        title:
            document.getElementById("musicTitle").value.trim(),
        artist:
            document.getElementById("musicArtist").value.trim()
    };
}

// GET CONCERT FORM DATA
function getConcertFormData() {
    return {
        title:
            document.getElementById("concertTitle").value.trim(),
        description:
            document.getElementById("concertDescription").value.trim(),
        url:
            document.getElementById("concertUrl").value.trim(),
        alt_url:
            document.getElementById("concertAltUrl").value.trim(),
        time:
            document.getElementById("concertTime").value.trim(),
        location:
            document.getElementById("concertLocation").value.trim()
    };
}

// MUSIC OPERATIONS
async function addMusic() {
    const result = await apiRequest("POST", {
        resource: "music",
        data: getMusicFormData()
    });
    showMessage(result.message, "success");
}

async function editMusic() {
    const result = await apiRequest("PUT", {
        resource: "music",
        key: selectedItemKey,
        data: getMusicFormData()
    });
    showMessage(result.message, "success");
}

async function removeMusic() {
    const result = await apiRequest("DELETE", {
        resource: "music",
        key: selectedItemKey
    });
    showMessage(result.message, "success");
}

// CONCERT OPERATIONS
async function addConcert() {
    const result = await apiRequest("POST", {
        resource: "concert",
        category: currentCategory,
        date: document.getElementById("concertDate").value,
        data: getConcertFormData()
    });
    showMessage(result.message, "success");
}

async function editConcert() {
    const result = await apiRequest("PUT", {
        resource: "concert",
        category: currentCategory,
        key: selectedItemKey,
        date: document.getElementById("concertDate").value,
        data: getConcertFormData()
    });
    showMessage(result.message, "success");
}

async function removeConcert() {
    const result = await apiRequest("DELETE", {
        resource: "concert",
        category: currentCategory,
        key: selectedItemKey
    });
    showMessage(result.message, "success");
}

adminForm.addEventListener("submit", async (event) => {
    event.preventDefault();
    if (!adminForm.reportValidity()) return;
    if (
        currentAction !== "add" &&
        !selectedItemKey
    ) {
        showMessage(
            "Veuillez sélectionner un élément.",
            "warning"
        );
        return;
    }

    if (currentAction === "remove") {
        const confirmed = confirm(
            "Voulez-vous vraiment supprimer cet élément ?"
        );
        if (!confirmed) return;
    }

    submitButton.disabled = true;
    submitButton.textContent = "Traitement en cours...";

    try {
        // MUSIC
        if (currentCategory === "music") {
            if (currentAction === "add") {
                await addMusic();
            }
            else if (currentAction === "edit") {
                await editMusic();
            }
            else if (currentAction === "remove") {
                await removeMusic();
            }
        }

        // CONCERTS
        else {
            if (currentAction === "add") {
                await addConcert();
            }
            else if (currentAction === "edit") {
                await editConcert();
            }
            else if (currentAction === "remove") {
                await removeConcert();
            }
        }

        // Reload the actual server data.
        await loadData();
        // Notify other tabs that the dataset has changed.
        localStorage.setItem('darkLandersDataUpdated', Date.now().toString());

        adminModal.hide();
    }

    catch (error) {
        console.error(error);
        showMessage(error.message, "danger");
    }
    finally {
        submitButton.disabled = false;
        submitButton.textContent =
            currentAction === "remove" ? "Supprimer" : "Valider";
    }
});

document.addEventListener("DOMContentLoaded", async () => {
    await loadData();
});
