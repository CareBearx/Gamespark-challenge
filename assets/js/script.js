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

console.log('Javascript geladen');