<!DOCTYPE html>
<html>
<head>
    <title>Skills</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-4xl mx-auto mt-10 bg-white p-6 rounded shadow">

    <h1 class="text-2xl font-bold mb-5">Skills</h1>

    <form method="POST" action="/skills">
        @csrf

        <input type="text"
               name="skill_name"
               placeholder="Skill Name"
               class="w-full border p-2 rounded mb-3">

        <input type="text"
               name="proficiency_level"
               placeholder="Proficiency Level"
               class="w-full border p-2 rounded mb-3">

        <button class="bg-green-600 text-white px-4 py-2 rounded">
            Simpan
        </button>

    </form>

</div>

</body>
</html>