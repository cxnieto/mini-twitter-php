const form = document.querySelector("#tuit-form");
const textarea = document.querySelector("#content");
const counter = document.querySelector("#counter");

const MAX = 140;

// PHP counts characters, and an emoji is one.
const size = (text) => [...text.trim()].length;

textarea.addEventListener("input", (e) => {
    const restantes = MAX - size(e.target.value);

    counter.innerText = restantes >= 0 ? `Te quedan ${restantes}` : `Te pasaste por ${-restantes}`;

    counter.classList.toggle("low", restantes < 20);
    form.querySelector("button").disabled = restantes < 0;
});

form.addEventListener("submit", (e) => {
    if (size(textarea.value) > MAX) {
        e.preventDefault();
        alert("El tuit supera los 140 caracteres.");
    }
});
