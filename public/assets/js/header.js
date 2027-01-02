
document.addEventListener('DOMContentLoaded', function () {

    const profileButton = document.getElementById('profileButton');
    const profileDropdown = document.getElementById('profileDropdown');
    const dropdownArrow = document.getElementById('dropdownArrow');

    // Check elements
    if (!profileButton || !profileDropdown || !dropdownArrow) {
        console.error('Header elements not found!');
        return;
    }

    // Click profile button to open/close dropdown
    profileButton.addEventListener('click', function (event) {

        event.stopPropagation();

        profileDropdown.classList.toggle('show');
        dropdownArrow.classList.toggle('active');

    });

    // Click outside to close dropdown
    document.addEventListener('click', function () {

        profileDropdown.classList.remove('show');
        dropdownArrow.classList.remove('active');

    });

    // Prevent dropdown click from closing unexpectedly
    profileDropdown.addEventListener('click', function (event) {
        event.stopPropagation();
    });

});
