<div id="feedbackPopup"
    class="fixed inset-0 bg-black/50 flex justify-center items-center z-[9999] opacity-0 pointer-events-none transition-opacity duration-500">

    <div id="feedbackContent"
        class="bg-white p-6 rounded-xl shadow-lg w-11/12 sm:w-96 transform scale-90 transition-transform duration-500">

        <button id="closeFeedback"
            class="absolute top-3 right-3 text-gray-500 hover:text-gray-800 font-bold text-xl">&times;</button>

        <h2 class="text-xl font-bold mb-4">
            How was your first experience with ToSpace?
        </h2>

        <h2 class="text-xl font-bold mb-4">
            if you have a different feature you can tell us about it
        </h2>

        <p class="text-sm mb-4">
            Your opinion is very important in developing the platform ❤️
        </p>

        <div id="ratingButtons" class="flex flex-col gap-3">
            <button class="rate-btn" data-rate="good">👍 Good experience</button>
            <button class="rate-btn" data-rate="neutral">😐 Normal</button>
            <button class="rate-btn" data-rate="bad">👎 Bad</button>
        </div>

        <textarea id="feedbackMessage" class="hidden w-full p-2 border rounded-lg mt-4"
            placeholder="Write your notes (optional)..."></textarea>

        <button id="sendFeedback" class="hidden mt-4 w-full bg-black text-white p-2 rounded-lg">
            Send
        </button>

        <p id="thankYouMsg" class="hidden text-center mt-4 font-semibold text-green-600">
            Thank you for your opinion!
        </p>

    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        const popup = document.getElementById("feedbackPopup");
        const content = document.getElementById("feedbackContent");
        const thankYouMsg = document.getElementById("thankYouMsg");
        const closeBtn = document.getElementById("closeFeedback");

        // يظهر بعد 3 دقائق مع انيميشن
        setTimeout(() => {
            popup.classList.remove("opacity-0", "pointer-events-none");
            content.classList.remove("scale-90");
        }, 180000);

        let selectedRating = null;

        document.querySelectorAll(".rate-btn").forEach(btn => {
            btn.addEventListener("click", () => {
                selectedRating = btn.dataset.rate;

                document.getElementById("feedbackMessage").classList.remove("hidden");
                document.getElementById("sendFeedback").classList.remove("hidden");
            });
        });

        document.getElementById("sendFeedback").addEventListener("click", () => {
            let message = document.getElementById("feedbackMessage").value;

            fetch("{{ route('feedback.store') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    rating: selectedRating,
                    message: message
                })
            }).then(res => res.json()).then(data => {

                // اخفاء الفورم
                document.getElementById("ratingButtons").classList.add("hidden");
                document.getElementById("feedbackMessage").classList.add("hidden");
                document.getElementById("sendFeedback").classList.add("hidden");

                // اظهار رسالة شكر
                thankYouMsg.classList.remove("hidden");

                // اغلاق البوب اب بعد 2 ثانية مع انيميشن
                setTimeout(() => {
                    content.classList.add("scale-90");
                    popup.classList.add("opacity-0", "pointer-events-none");
                }, 2000);
            });
        });




        closeBtn.addEventListener("click", () => {
            content.classList.add("scale-90");
            popup.classList.add("opacity-0");
            setTimeout(() => popup.classList.add("pointer-events-none"), 500);
        });
    });
</script>
