<x-app-layout>
    <div class="p-6">
        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-bold">Categories</h1>
            <a href="{{ route('admin.categories.create') }}" 
               class="px-4 py-2 bg-blue-600 text-white rounded-lg">
               Add Category
            </a>
        </div>

        <table class="w-full mt-6 border">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-2 border">ID</th>
                    <th class="p-2 border">Name</th>
                    <th class="p-2 border">Slug</th>
                    <th class="p-2 border">Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($categories as $category)
                    <tr>
                        <td class="p-2 border">{{ $category->id }}</td>
                        <td class="p-2 border">{{ $category->name }}</td>
                        <td class="p-2 border">{{ $category->slug }}</td>
                        <td class="p-2 border">
                            <a href="{{ route('admin.categories.edit', $category->id) }}" class="text-blue-600">Edit</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>