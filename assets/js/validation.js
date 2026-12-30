'use strict';

/* ========================================
   FORM VALIDATION
======================================== */

document.addEventListener('DOMContentLoaded', function () {

    initializeFormValidation();

});


/**
 * Validate forms before submission.
 */
function initializeFormValidation() {

    const forms = document.querySelectorAll('[data-validate]');

    forms.forEach(function (form) {

        form.addEventListener('submit', function (event) {

            let isValid = true;

            const requiredFields = form.querySelectorAll('[required]');

            requiredFields.forEach(function (field) {

                field.classList.remove('input-error');

                if (!field.value.trim()) {

                    isValid = false;

                    field.classList.add('input-error');

                }

            });

            const emailFields = form.querySelectorAll('input[type="email"]');

            emailFields.forEach(function (field) {

                if (field.value.trim() !== '' && !field.validity.valid) {

                    isValid = false;

                    field.classList.add('input-error');

                }

            });

            if (!isValid) {

                event.preventDefault();

                alert('Please check the required fields and try again.');

            }

        });

    });

}