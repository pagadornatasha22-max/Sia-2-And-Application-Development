<x-app-layout>

<div class="max-w-5xl mx-auto py-6">

    <h1 class="text-2xl font-bold mb-4">🌐 External API Data</h1>

    @if(isset($error))
        <div class="bg-red-100 text-red-600 p-3 rounded mb-4">
            {{ $error }}
        </div>
    @endif

    @if(!empty($posts))

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            @foreach($posts as $post)
                <div class="bg-white p-4 shadow rounded">

                    <h2 class="font-bold">{{ $post['title'] }}</h2>

                    <p class="text-sm text-gray-600">
                        {{ $post['body'] }}
                    </p>

                </div>
            @endforeach

        </div>

    @else

        <p class="text-gray-500">No data available.</p>

    @endif

</div>

</x-app-layout>