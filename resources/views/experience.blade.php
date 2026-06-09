<!DOCTYPE html>
<html>
<head>
    <title>Experience</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-4xl mx-auto mt-10 bg-white p-6 rounded shadow">

    <h1 class="text-2xl font-bold mb-5">
        Experience
    </h1>

    <form method="POST" action="/experience">
        @csrf

        <input type="text"
               name="job_title"
               placeholder="Job Title"
               class="w-full border p-2 rounded mb-3">

        <input type="text"
               name="company_name"
               placeholder="Company Name"
               class="w-full border p-2 rounded mb-3">

        <textarea
            name="description"
            placeholder="Description"
            class="w-full border p-2 rounded mb-3"></textarea>

        <button class="bg-orange-600 text-white px-4 py-2 rounded">
            Simpan
        </button>

    </form>

</div>

</body>
</html>