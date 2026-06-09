<!DOCTYPE html>
<html>
<head>
    <title>Projects</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-4xl mx-auto mt-10 bg-white p-6 rounded shadow">

    <h1 class="text-2xl font-bold mb-5">
        Projects
    </h1>

    <form method="POST" action="/projects">
        @csrf

        <input type="text"
               name="project_name"
               placeholder="Project Name"
               class="w-full border p-2 rounded mb-3">

        <textarea
            name="description"
            placeholder="Description"
            class="w-full border p-2 rounded mb-3"></textarea>

        <input type="text"
               name="project_link"
               placeholder="Project Link"
               class="w-full border p-2 rounded mb-3">

        <button class="bg-purple-600 text-white px-4 py-2 rounded">
            Simpan
        </button>

    </form>

</div>

</body>
</html>