const form = document.querySelector("#tuit-form");
const textarea = document.querySelector("#content");
const counter = document.querySelector("#counter");

const MAX = 140;

textarea.addEventListener("input", (e) => {
    const value = e.target.value;
    const restantes = MAX - value.length;

    counter.innerText = restantes >= 0 ? `Te quedan ${restantes}` : `Te pasaste por ${-restantes}`;

    counter.classList.toggle("low", restantes < 20);
    form.querySelector("button").disabled = restantes < 0;
});

form.addEventListener("submit", (e) => {
    const value = textarea.value;

    if (value.length > MAX) {
        e.preventDefault();
        alert("El tuit supera los 140 caracteres.");
    }
});
