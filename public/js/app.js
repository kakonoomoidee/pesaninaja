/**
 * PesanInAja - Client-side JavaScript
 *
 * Handles interactive behaviors including mobile menu toggle,
 * flash alert auto-dismiss, payment proof image preview,
 * and star rating selection.
 */

document.addEventListener('DOMContentLoaded', function () {

    // Mobile menu toggle
    var mobileMenuBtn = document.getElementById('mobile-menu-btn');
    var mobileMenu = document.getElementById('mobile-menu');

    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', function () {
            mobileMenu.classList.toggle('hidden');
        });
    }

    // Auto-dismiss flash alerts after 5 seconds
    var flashAlert = document.getElementById('flash-alert');
    if (flashAlert) {
        setTimeout(function () {
            flashAlert.classList.add('animate-slide-out');
            setTimeout(function () {
                if (flashAlert.parentNode) {
                    flashAlert.remove();
                }
            }, 300);
        }, 5000);
    }

    // Payment proof image preview
    var paymentInput = document.getElementById('payment-proof-input');
    var paymentPreview = document.getElementById('payment-preview');
    var paymentPreviewImg = document.getElementById('payment-preview-img');

    if (paymentInput && paymentPreview && paymentPreviewImg) {
        paymentInput.addEventListener('change', function (e) {
            var file = e.target.files[0];
            if (file) {
                var reader = new FileReader();
                reader.onload = function (ev) {
                    paymentPreviewImg.src = ev.target.result;
                    paymentPreview.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // Star rating interactive selection
    var starRatings = document.querySelectorAll('.star-rating');
    starRatings.forEach(function (container) {
        var labels = container.querySelectorAll('label');

        labels.forEach(function (label, index) {
            label.addEventListener('click', function () {
                var radio = label.querySelector('input[type="radio"]');
                radio.checked = true;

                labels.forEach(function (l, i) {
                    var svgSpan = l.querySelector('span');
                    if (i <= index) {
                        svgSpan.classList.remove('text-gray-600');
                        svgSpan.classList.add('text-amber-400');
                    } else {
                        svgSpan.classList.remove('text-amber-400');
                        svgSpan.classList.add('text-gray-600');
                    }
                });
            });

            label.addEventListener('mouseenter', function () {
                labels.forEach(function (l, i) {
                    var svgSpan = l.querySelector('span');
                    if (i <= index) {
                        svgSpan.classList.add('text-amber-400');
                        svgSpan.classList.remove('text-gray-600');
                    }
                });
            });

            label.addEventListener('mouseleave', function () {
                var checkedRadio = container.querySelector('input[type="radio"]:checked');
                var checkedIndex = -1;
                if (checkedRadio) {
                    checkedIndex = parseInt(checkedRadio.value) - 1;
                }

                labels.forEach(function (l, i) {
                    var svgSpan = l.querySelector('span');
                    if (i <= checkedIndex) {
                        svgSpan.classList.add('text-amber-400');
                        svgSpan.classList.remove('text-gray-600');
                    } else {
                        svgSpan.classList.remove('text-amber-400');
                        svgSpan.classList.add('text-gray-600');
                    }
                });
            });
        });
    });

    // Confirm before form submissions with destructive actions
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!confirm(form.dataset.confirm)) {
                e.preventDefault();
            }
        });
    });

});
