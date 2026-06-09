<!DOCTYPE html>
<html>
<head>
    <title>Contact</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-4xl mx-auto mt-10 bg-white p-6 rounded shadow">

    <h1 class="text-2xl font-bold mb-5">
        Contact
    </h1>

    <form method="POST" action="/contact">
        @csrf

        <input type="text"
               name="platform_name"
               placeholder="Platform Name"
               class="w-full border p-2 rounded mb-3">

        <input type="text"
               name="contact_value"
               placeholder="Contact Value"
               class="w-full border p-2 rounded mb-3">

        <button class="bg-red-600 text-white px-4 py-2 rounded">
            Simpan
        </button>

    </form>

</div>

</body>
</html>