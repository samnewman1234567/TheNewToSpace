<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="\img\users\ToSpace Logo.png">
    <title>ToSpace</title>
</head>

<body>

</body>

</html>







<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Report
        </h2>
    </x-slot>



    <div class="max-w-lg mx-auto mt-10 bg-white p-6 rounded-xl shadow">

        <h1 class="text-xl font-semibold mb-4">
            Report about {{ $type === 'post' ? 'Post' : ($type === 'comment' ? 'Comment' : 'User') }}
        </h1>

        <form id="reportForm" class="space-y-4">

            @csrf

            <input type="hidden" name="reportable_type" value="{{ get_class($model) }}">

            <input type="hidden" name="reportable_id" value="{{ $model->id }}">

            <div>
                <label class="block mb-1 text-sm font-medium">Reason for reporting</label>
                <select name="reason" class="w-full border rounded-lg px-3 py-2" required>
                    <option value="">Choose reason</option>
                    <option value="spam">Spam content</option>
                    <option value="abuse">Abuse / Harassment</option>
                    <option value="hate">hatred or racism</option>
                    <option value="fake">misinformation</option>
                </select>
            </div>

            <div>
                <label class="block mb-1 text-sm font-medium">
                    Additional details (optional)
                </label>
                <textarea name="details" rows="4" class="w-full border rounded-lg px-3 py-2"></textarea>
            </div>

            <button type="submit" class="w-full bg-red-600 text-white py-2 rounded-lg hover:bg-red-700">
                Send report
            </button>

            <p id="responseMsg" class="text-sm text-center hidden"></p>
        </form>

    </div>









    <script>
        document.getElementById('reportForm').addEventListener("submit", async function(e) {
            e.preventDefault();

            const form = e.target;
            const msg = document.getElementById('responseMsg');

            const response = await fetch("{{ route('reposts.store') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': form.querySelector('[name=_token]').value,
                    'Accept': 'application/json'
                },
                body: new FormData(form)
            });

            const data = await response.json();

            msg.classList.remove('hidden');
            msg.textContent = data.message;

            if (response.ok) {
                msg.classList.add('text-green-600');
                form.reset();
            } else {
                msg.classList.add('text-red-600');
            }

        });
    </script>




</x-app-layout>
