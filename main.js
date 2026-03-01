const bar = document.getElementById('bar');
const close = document.getElementById('close');
const nav = document.getElementById('navbar');

if (bar) {
    bar.addEventListener('click', () => {
        nav.classList.add('active');
    })
}

if (close) {
    close.addEventListener('click', () => {
        nav.classList.remove('active');
    })
}

let cartCount = 0;

const cartDisplay = document.getElementById("cart-count");
const addButtons = document.querySelectorAll(".add-cart");

addButtons.forEach(button => {
    button.addEventListener("click", () => {
        cartCount++;
        cartDisplay.textContent = cartCount;
    });
});





const modal = document.getElementById("signupModal");
const patternFileInput = document.getElementById("pattern-file");
const closeBtn = document.querySelector(".close");

const buyButtons = document.querySelectorAll(".buy-pattern-btn");

// Open signup modal when buy button clicked
buyButtons.forEach(btn => {
    btn.addEventListener("click", () => {
        const pdfName = btn.getAttribute("data-pattern");
        const title = btn.getAttribute("data-title");

        document.getElementById("modal-title").innerText = "Signup to get: " + title;
        patternFileInput.value = pdfName;

        modal.style.display = "flex";
    });
});

// Close modal
closeBtn.addEventListener("click", () => {
    modal.style.display = "none";
});

// Click outside modal to close
window.addEventListener("click", e => {
    if(e.target == modal) {
        modal.style.display = "none";
    }
});