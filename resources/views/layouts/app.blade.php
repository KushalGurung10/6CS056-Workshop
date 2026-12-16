<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Home') | Training Institute</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="min-h-screen flex flex-col bg-gray-50">

    <!-- Sticky Header -->
    <div class="sticky top-0 z-50 bg-white shadow-sm">

        @include('partials.navbar')

    </div>

    <main class="flex-1 w-full max-w-7xl mx-auto px-4 py-6 sm:px-6 lg:px-8">

        <x-alert />

        @yield('content')

    </main>

    @include('partials.footer')


    <!-- Confirmation Modal -->
    <div
        id="confirmation-modal"
        class="fixed inset-0 z-[100] hidden items-center justify-center bg-gray-900/60 p-4"
        aria-hidden="true">

        <div
            class="w-full max-w-md bg-white rounded-2xl shadow-xl p-6"
            role="dialog"
            aria-modal="true"
            aria-labelledby="confirmation-title">

            <!-- Modal heading -->
            <div class="flex items-center gap-3 mb-4">

                <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center">

                    <svg class="w-6 h-6 text-red-600"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M12 9v4m0 4h.01M10.3 3.9 2.7 17.2A2 2 0 0 0 4.4 20h15.2a2 2 0 0 0 1.7-2.8L13.7 3.9a2 2 0 0 0-3.4 0Z">
                        </path>

                    </svg>

                </div>

                <h2 id="confirmation-title"
                    class="text-xl font-bold text-gray-800">
                    Are you sure?
                </h2>

            </div>

            <!-- Confirmation message -->
            <p id="confirmation-message"
                class="text-gray-600 text-sm mb-6">

                Are you sure you want to continue?

            </p>

            <!-- Yes and No buttons -->
            <div class="flex flex-col-reverse sm:flex-row justify-end gap-3">

                <button
                    type="button"
                    id="confirmation-cancel"
                    class="px-4 py-2 rounded-lg bg-gray-200 text-gray-800 hover:bg-gray-300 cursor-pointer">

                    No, Cancel

                </button>

                <button
                    type="button"
                    id="confirmation-confirm"
                    class="px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700 cursor-pointer">

                    Yes, Continue

                </button>

            </div>

        </div>

    </div>


    <!-- JavaScript -->
    <script>
        // ==========================================
        // 1. CONFIRMATION MODAL
        // ==========================================

        const confirmationModal =
            document.querySelector('#confirmation-modal');

        const confirmationTitle =
            document.querySelector('#confirmation-title');

        const confirmationMessage =
            document.querySelector('#confirmation-message');

        const confirmationCancel =
            document.querySelector('#confirmation-cancel');

        const confirmationConfirm =
            document.querySelector('#confirmation-confirm');


        // Store the form waiting for confirmation
        let pendingForm = null;


        // Open the modal when a form needs confirmation
        document.addEventListener('submit', function(event) {

            const form = event.target;

            // Ignore forms that do not need confirmation
            if (!(form instanceof HTMLFormElement)) {
                return;
            }

            if (!form.hasAttribute('data-confirm')) {
                return;
            }

            // Allow the form to submit after confirmation
            if (form.dataset.confirmed === 'true') {

                delete form.dataset.confirmed;

                return;
            }

            // Stop normal form submission
            event.preventDefault();

            // Store the selected form
            pendingForm = form;

            // Get information from the form
            confirmationTitle.textContent =
                form.dataset.confirmTitle || 'Are you sure?';

            confirmationMessage.textContent =
                form.dataset.confirmMessage || 'Are you sure you want to continue?';

            confirmationConfirm.textContent =
                form.dataset.confirmAction || 'Yes, Continue';


            // Change button color for dangerous actions
            if (form.dataset.confirmVariant === 'danger') {

                confirmationConfirm.className =
                    'px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700 cursor-pointer';

            } else {

                confirmationConfirm.className =
                    'px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 cursor-pointer';

            }


            // Show modal
            confirmationModal.classList.remove('hidden');
            confirmationModal.classList.add('flex');

            confirmationModal.setAttribute('aria-hidden', 'false');

            confirmationCancel.focus();

        });


        // Close modal
        function closeConfirmationModal() {

            confirmationModal.classList.add('hidden');
            confirmationModal.classList.remove('flex');

            confirmationModal.setAttribute('aria-hidden', 'true');

            pendingForm = null;

        }


        // No button: cancel the action
        confirmationCancel.addEventListener('click', function() {

            closeConfirmationModal();

        });


        // Yes button: continue the action
        confirmationConfirm.addEventListener('click', function() {

            if (!pendingForm) {
                return;
            }

            const form = pendingForm;

            // Allow this form to submit without showing the modal again
            form.dataset.confirmed = 'true';

            closeConfirmationModal();

            // Submit the original form
            form.requestSubmit();

        });


        // Close modal when clicking outside the popup
        confirmationModal.addEventListener('click', function(event) {

            if (event.target === confirmationModal) {

                closeConfirmationModal();

            }

        });


        // Close modal using Escape key
        document.addEventListener('keydown', function(event) {

            if (
                event.key === 'Escape' &&
                !confirmationModal.classList.contains('hidden')
            ) {

                closeConfirmationModal();

            }

        });



        // ==========================================
        // 2. CHECK LOGIN SESSION
        // ==========================================

        window.addEventListener('pageshow', function() {

            // Only check protected Courses and Students pages
            const isProtectedPage =
                /^\/(courses|students)(\/|$)/.test(window.location.pathname);

            if (!isProtectedPage) {
                return;
            }

            // Ask Laravel whether the user is logged in
            fetch('/session-status', {

                    method: 'GET',

                    credentials: 'same-origin',

                    cache: 'no-store'

                })
                .then(response => {

                    // Redirect if the user is logged out
                    if (response.status === 401) {

                        window.location.replace('/login');

                    }

                })
                .catch(error => {

                    console.error('Session check failed:', error);

                });

        });
    </script>


</body>

</html>