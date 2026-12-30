'use strict';

/* ========================================
   STUDENT MANAGEMENT SYSTEM
   MAIN JAVASCRIPT
======================================== */

/**
 * Wait until the DOM is fully loaded.
 */
document.addEventListener('DOMContentLoaded', function () {

    initializeAlerts();

    initializeDeleteConfirmation();

    initializeMobileNavigation();

});


/**
 * Automatically hide alert messages.
 */
function initializeAlerts() {

    const alerts = document.querySelectorAll('.alert');

    alerts.forEach(function (alert) {

        setTimeout(function () {

            alert.style.transition = 'opacity 0.5s ease';

            alert.style.opacity = '0';

            setTimeout(function () {
                alert.remove();
            }, 500);

        }, 5000);

    });

}


/**
 * Confirm before deleting records.
 */
function initializeDeleteConfirmation() {

    const deleteButtons = document.querySelectorAll('[data-confirm]');

    deleteButtons.forEach(function (button) {

        button.addEventListener('click', function (event) {

            const message = button.dataset.confirm ||
                'Are you sure you want to continue?';

            if (!window.confirm(message)) {
                event.preventDefault();
            }

        });

    });

}


/**
 * Mobile navigation initialization.
 */
function initializeMobileNavigation() {

    const menuButton = document.querySelector('.menu-toggle');

    const navigation = document.querySelector('.navbar-menu');

    if (!menuButton || !navigation) {
        return;
    }

    menuButton.addEventListener('click', function () {

        navigation.classList.toggle('is-open');

    });

}