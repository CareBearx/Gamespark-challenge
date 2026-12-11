const ratingDropdown = document.getElementById("rating-dropdown");

if (ratingDropdown) {

    window.addEventListener('scroll', () => {

        ratingDropdown.open = false;

    })

    window.addEventListener('click', (event) => {
        if (!ratingDropdown.contains(event.target)) {
            ratingDropdown.open = false;
        }
    });

}


// hamburger menu
const hamburger = document.querySelector(".hamburger");
const navMenu = document.querySelector(".nav-menu")

if (hamburger && navMenu) {
    hamburger.addEventListener("click", () => {
        hamburger.classList.toggle("active");
        navMenu.classList.toggle("active");

        console.log("Clicked");

    });

    document.querySelectorAll(".nav-link").forEach(n => n.addEventListener("click", () => {
        hamburger.classList.remove("active");
        navMenu.classList.remove("active");

         console.log("Clicked");
    }));

}

console.log('Javascript geladen');




// wishlist modal
const wishlistModal = document.querySelector(".wishlist-modal");

const wishlistButton = document.querySelector(".wishlist-button");

const wishlistClose = document.querySelector(".wishlist-close");


wishlistButton.addEventListener('click', () => {
    wishlistModal.style.display = "block";
    console.log('clicked');
});

wishlistClose.addEventListener('click' , () => {
    wishlistModal.style.display = "none";
});



wishlistModal.addEventListener('click' , (e) => {

if (e.target === wishlistModal) {

    wishlistModal.style.display = "none"; }
    
});

console.log('javascript loaded');