'use strict';

/*
 * Site scripts (plain JavaScript, no jQuery):
 * 1. Highlights the navbar link of the section the user is reading.
 * 2. Closes the mobile navbar after a link is clicked.
 * 3. Checks Bootstrap forms before they are sent.
 * The item details are rendered by PHP, so no script is needed for them.
 */
document.addEventListener('DOMContentLoaded', () => {

    // 1. Navbar active link

    const sections = document.querySelectorAll(
        '#home-section, #services, #about, #portfolio, #team, #contact'
    );
    const navLinks = document.querySelectorAll('#navbar-main .nav-link');

    // Finds the last section whose top has passed the top of the screen.
    // The height of the fixed navbar is added so the section is highlighted when it is under the navbar.
    function updateActiveLink() {
        const navbar = document.querySelector('#navbar-main nav');
        const navbarHeight = navbar ? navbar.offsetHeight : 0;
        const currentPosition = window.scrollY + navbarHeight + 1;

        // Pages without sections (such as the cart) have no active link
        let currentSection = sections[0];
        if (!currentSection) {
            return;
        }

        sections.forEach((section) => {
            const sectionTop = section.getBoundingClientRect().top + window.scrollY;
            if (currentPosition >= sectionTop) {
                currentSection = section;
            }
        });

        navLinks.forEach((link) => {
            const linkHash = new URL(link.href, window.location.href).hash;
            link.classList.toggle('active', linkHash === `#${currentSection.id}`);
        });
    }

    window.addEventListener('scroll', updateActiveLink, { passive: true });
    window.addEventListener('resize', updateActiveLink);
    window.addEventListener('load', updateActiveLink);
    window.addEventListener('hashchange', updateActiveLink);
    updateActiveLink();


    // 2. Mobile navbar: close the menu after a link is clicked

    const menu = document.getElementById('navbarNav');

    if (menu) {
        // toggle: false stops Bootstrap from opening or closing the menu when it is created
        const collapse = bootstrap.Collapse.getOrCreateInstance(menu, { toggle: false });

        menu.querySelectorAll('.nav-link').forEach((link) => {
            link.addEventListener('click', () => {
                if (menu.classList.contains('show')) {
                    collapse.hide();
                }
            });
        });
    }


    // 3. Bootstrap form validation

    document.querySelectorAll('.needs-validation').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }

            // Bootstrap uses this class to show the validation messages
            form.classList.add('was-validated');
        });
    });

});
