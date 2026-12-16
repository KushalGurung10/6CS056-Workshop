@props(['type' => 'success'])

@if(session($type))

<div
    id="toast-notification"
    class="fixed top-6 left-1/2 -translate-x-1/2 z-[200]
               w-[90%] max-w-md
               rounded-xl shadow-2xl
               border border-green-200
               bg-white text-green-700
               px-5 py-4
               opacity-0 -translate-y-4
               transition-all duration-500"
    role="status"
    aria-live="polite">

    <div class="flex items-center gap-3">

        <!-- Success icon -->
        <svg class="w-6 h-6 text-green-600 shrink-0"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24">

            <path stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M5 13l4 4L19 7">
            </path>

        </svg>

        <!-- Message -->
        <p class="font-medium flex-1">
            {{ session($type) }}
        </p>

        <!-- Close button -->
        <button
            type="button"
            onclick="document.getElementById('toast-notification')?.remove()"
            class="text-gray-400 hover:text-gray-700">

            &times;

        </button>

    </div>

    <!-- Timer progress -->
    <div class="mt-3 h-1 bg-green-100 rounded-full overflow-hidden">

        <div
            id="toast-progress"
            class="h-full bg-green-500 rounded-full"
            style="width: 100%; transition: width 6s linear;">

        </div>

    </div>

</div>

<script>
    (() => {
        const toast = document.getElementById('success-toast');

        if (!toast) return;

        const closeButton = document.getElementById('success-toast-close');

        let startX = 0;
        let startY = 0;
        let timer;

        // Hide the notification
        function hideToast(direction = 0) {
            clearTimeout(timer);

            toast.style.transition = 'transform 0.35s ease, opacity 0.35s ease';

            if (direction !== 0) {
                toast.style.transform = `translateX(${direction}px)`;
            } else {
                toast.style.transform = 'translateY(-15px)';
            }

            toast.style.opacity = '0';

            setTimeout(() => {
                toast.remove();
            }, 350);
        }

        // Automatically hide after 6 seconds
        timer = setTimeout(() => {
            hideToast();
        }, 6000);

        // Close when the user clicks the close button
        closeButton?.addEventListener('click', () => {
            hideToast();
        });

        // Remember where the swipe starts
        toast.addEventListener('touchstart', (event) => {
            if (event.touches.length !== 1) return;

            startX = event.touches[0].clientX;
            startY = event.touches[0].clientY;
        }, {
            passive: true
        });

        // Follow the user's finger while swiping
        toast.addEventListener('touchmove', (event) => {
            if (event.touches.length !== 1) return;

            const moveX = event.touches[0].clientX - startX;
            const moveY = event.touches[0].clientY - startY;

            // Only move the notification for horizontal swipes
            if (Math.abs(moveX) > Math.abs(moveY)) {
                toast.style.transition = 'none';
                toast.style.transform = `translateX(${moveX}px)`;
                toast.style.opacity = Math.max(
                    0.3,
                    1 - Math.abs(moveX) / 300
                );
            }
        }, {
            passive: true
        });

        // Dismiss or restore when the swipe ends
        toast.addEventListener('touchend', (event) => {
            const endX = event.changedTouches[0].clientX;
            const endY = event.changedTouches[0].clientY;

            const differenceX = endX - startX;
            const differenceY = endY - startY;

            if (
                Math.abs(differenceX) > 80 &&
                Math.abs(differenceX) > Math.abs(differenceY)
            ) {
                hideToast(differenceX > 0 ? window.innerWidth : -window.innerWidth);
            } else {
                toast.style.transition = 'transform 0.3s ease, opacity 0.3s ease';
                toast.style.transform = 'translateX(0)';
                toast.style.opacity = '1';
            }
        }, {
            passive: true
        });
    })();
</script>

@endif