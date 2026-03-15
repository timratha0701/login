@extends('layout.app')

@section('content')
<div class="flex justify-between items-center mb-8">
    <h1 class="text-3xl font-bold text-[#3E2723]">Dashboard Overview</h1>
    <span class="bg-amber-100 text-amber-800 px-4 py-1 rounded-full text-sm font-bold">Shop Open</span>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
    <div class="bg-white p-6 rounded-xl shadow-sm border-b-4 border-amber-800">
        <p class="text-gray-400 text-sm uppercase">Daily Sales</p>
        <p class="text-2xl font-bold">$1,450.00</p>
    </div>
    </div>

<div class="bg-white rounded-2xl shadow-sm overflow-hidden">
    <div class="p-6 border-b flex justify-between items-center">
        <h3 class="font-bold text-lg">Recent Products</h3>
        <button class="bg-[#3E2723] text-white px-4 py-2 rounded-lg text-sm">+ Add New</button>
    </div>
    <table class="w-full text-left">
        <thead class="bg-gray-50 text-gray-500 text-sm uppercase">
            <tr>
                <th class="p-4">Name</th>
                <th class="p-4">Category</th>
                <th class="p-4">Price</th>
                <th class="p-4">Stock</th>
                <th class="p-4">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            <tr>
                <td class="p-4 font-medium">Espresso Roast</td>
                <td class="p-4 text-gray-500">Whole Bean</td>
                <td class="p-4">$18.00</td>
                <td class="p-4">
                    <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">In Stock</span>
                </td>
                <td class="p-4 space-x-2">
                    <button class="text-blue-500 hover:underline">Edit</button>
                    <button class="text-red-500 hover:underline">Delete</button>
                </td>
            </tr>
        </tbody>
    </table>
</div>
@endsection
