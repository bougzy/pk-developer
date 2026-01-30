/**
 * Contact Form Handler
 *
 * Client-side validation and AJAX submission.
 *
 * @package PK_Developer
 */
(function () {
    'use strict';

    function init() {
        var form = document.getElementById('pk-contact-form');
        if (!form) return;

        var statusEl = document.getElementById('form-status');
        var submitBtn = form.querySelector('.contact-form__submit');
        var submitText = form.querySelector('.contact-form__submit-text');
        var submitLoading = form.querySelector('.contact-form__submit-loading');

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            clearErrors();

            if (!validate()) return;

            setLoading(true);

            var formData = new FormData(form);
            formData.append('action', 'pk_contact_form');
            formData.append('nonce', pkContactData.nonce);

            fetch(pkContactData.ajaxUrl, {
                method: 'POST',
                body: formData,
                credentials: 'same-origin',
            })
                .then(function (response) {
                    return response.json();
                })
                .then(function (data) {
                    setLoading(false);

                    if (data.success) {
                        showStatus(data.data.message, 'success');
                        form.reset();
                    } else {
                        showStatus(data.data.message, 'error');
                        if (data.data.errors) {
                            showFieldErrors(data.data.errors);
                        }
                    }
                })
                .catch(function () {
                    setLoading(false);
                    showStatus(
                        'An unexpected error occurred. Please try again.',
                        'error'
                    );
                });
        });

        // Real-time validation on blur
        var requiredFields = form.querySelectorAll('[required]');
        requiredFields.forEach(function (field) {
            field.addEventListener('blur', function () {
                validateField(field);
            });
        });

        function validate() {
            var isValid = true;

            requiredFields.forEach(function (field) {
                if (!validateField(field)) {
                    isValid = false;
                }
            });

            if (!isValid) {
                // Focus first invalid field
                var firstInvalid = form.querySelector('[aria-invalid="true"]');
                if (firstInvalid) firstInvalid.focus();
            }

            return isValid;
        }

        function validateField(field) {
            var name = field.name;
            var value = field.value.trim();
            var errorEl = document.getElementById(name + '-error');

            // Clear previous error
            field.removeAttribute('aria-invalid');
            field.removeAttribute('aria-describedby');
            if (errorEl) errorEl.textContent = '';

            // Required check
            if (field.required && !value) {
                setFieldError(field, errorEl, getFieldLabel(name) + ' is required.');
                return false;
            }

            // Email format
            if (field.type === 'email' && value) {
                var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(value)) {
                    setFieldError(field, errorEl, 'Please enter a valid email address.');
                    return false;
                }
            }

            // Message min length
            if (name === 'message' && value && value.length < 10) {
                setFieldError(field, errorEl, 'Message must be at least 10 characters.');
                return false;
            }

            return true;
        }

        function setFieldError(field, errorEl, message) {
            field.setAttribute('aria-invalid', 'true');
            if (errorEl) {
                field.setAttribute('aria-describedby', errorEl.id);
                errorEl.textContent = message;
            }
        }

        function clearErrors() {
            form.querySelectorAll('[aria-invalid]').forEach(function (el) {
                el.removeAttribute('aria-invalid');
                el.removeAttribute('aria-describedby');
            });
            form.querySelectorAll('.contact-form__error').forEach(function (el) {
                el.textContent = '';
            });
            statusEl.hidden = true;
            statusEl.textContent = '';
            statusEl.className = 'contact-form__status';
        }

        function showFieldErrors(errors) {
            for (var field in errors) {
                if (errors.hasOwnProperty(field)) {
                    var input = form.querySelector('[name="' + field + '"]');
                    var errorEl = document.getElementById(field + '-error');
                    if (input && errorEl) {
                        setFieldError(input, errorEl, errors[field]);
                    }
                }
            }
        }

        function showStatus(message, type) {
            statusEl.textContent = message;
            statusEl.className = 'contact-form__status contact-form__status--' + type;
            statusEl.hidden = false;
            statusEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        function setLoading(loading) {
            submitBtn.disabled = loading;
            submitText.hidden = loading;
            submitLoading.hidden = !loading;
        }

        function getFieldLabel(name) {
            var labels = {
                name: 'Name',
                email: 'Email',
                subject: 'Subject',
                message: 'Message',
            };
            return labels[name] || name;
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
