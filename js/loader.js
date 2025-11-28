document.addEventListener("DOMContentLoaded", function() {
    // Dapatkan path dasar dari atribut data di body
    const basePath = document.body.getAttribute('data-base-path') || '.';

    // Muat footer
    fetch(`${basePath}/includes/footer.html`)
        .then(response => response.text())
        .then(data => {
            const placeholder = document.getElementById('footer-placeholder');
            if (placeholder) {
                placeholder.innerHTML = data;
            }
        });
});