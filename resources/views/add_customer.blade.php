<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Customer</title>
  @vite('resources/css/app.css')
</head>
<body class="p-10">
  <h2 class="text-2xl mb-4">Add Customer</h2>
  <form action="{{ route('add.customer') }}" method="POST" class="space-y-3">
    @csrf
    <input type="text" name="name" placeholder="Name" class="border p-2 w-full">
    <input type="text" name="contact" placeholder="Contact Number" class="border p-2 w-full">
    <input type="text" name="pon" placeholder="PON" class="border p-2 w-full">
    <input type="text" name="mac" placeholder="MAC" class="border p-2 w-full">
    <input type="text" name="sn" placeholder="SN" class="border p-2 w-full">
    <button type="submit" class="bg-green-500 text-white px-4 py-2">Save</button>
  </form>
</body>
</html>
