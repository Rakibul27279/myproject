<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Search Customer</title>
  @vite('resources/css/app.css')
</head>
<body class="p-10">
  <h2 class="text-2xl mb-4">Search</h2>
  <form action="{{ route('search') }}" method="POST" class="space-y-3">
    @csrf
    <input type="text" name="name" placeholder="Customer Name" class="border p-2 w-full">
    <input type="text" name="contact" placeholder="Contact Number" class="border p-2 w-full">
    <input type="text" name="pon" placeholder="PON" class="border p-2 w-full">
    <input type="text" name="mac" placeholder="MAC" class="border p-2 w-full">
    <input type="text" name="sn" placeholder="SN" class="border p-2 w-full">
    <button type="submit" class="bg-blue-500 text-white px-4 py-2">Search</button>
  </form>
</body>
</html>
