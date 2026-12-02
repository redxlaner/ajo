<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100">Impact Projects</h2>
            @auth
                <a href="{{ route('impact.create') }}"
                   class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2 rounded-xl">
                    + Create Impact
                </a>
            @endauth
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4">
            @if(session('message'))
                <div class="mb-6 p-4 bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300 rounded-xl text-sm">
                    {{ session('message') }}
                </div>
            @endif

            @if($projects->isEmpty())
                <div class="text-center py-16">
                    <p class="text-gray-500 dark:text-gray-400">No Impact projects yet.</p>
                    @auth
                        <a href="{{ route('impact.create') }}" class="mt-4 inline-block text-emerald-600 font-medium">Create the first one</a>
                    @endauth
                </div>
            @else
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach($projects as $project)
                        <a href="{{ route('impact.show', $project->slug ?? $project->id) }}"
                           class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 overflow-hidden hover:shadow-md transition">
                            @if($project->cover_image)
                                <img src="{{ asset('storage/' . $project->cover_image) }}" alt="" class="w-full h-40 object-cover">
                            @else
                                <div class="w-full h-40 bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center">
                                    <span class="text-emerald-700 dark:text-emerald-300 text-sm font-medium">Impact</span>
                                </div>
                            @endif
                            <div class="p-4">
                                <p class="text-xs text-emerald-600 dark:text-emerald-400 font-medium mb-1">
                                    {{ $project->impact_category ? str_replace('_', ' ', $project->impact_category) : 'Impact' }}
                                </p>
                                <h3 class="font-semibold text-gray-900 dark:text-white line-clamp-2">{{ $project->title }}</h3>
                                @if($project->beneficiary_name)
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ $project->beneficiary_name }}</p>
                                @endif
                                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">by {{ $project->creator?->name }}</p>
                                <div class="mt-3">
                                    <div class="flex justify-between text-xs text-gray-500 dark:text-gray-400 mb-1">
                                        <span>₦{{ number_format($project->vault->balance ?? 0, 0) }}</span>
                                        <span>{{ $project->progressPercent() }}%</span>
                                    </div>
                                    <div class="w-full bg-gray-100 dark:bg-gray-700 rounded-full h-1.5">
                                        <div class="bg-emerald-500 h-1.5 rounded-full" style="width: {{ $project->progressPercent() }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
                <div class="mt-8">
                    {{ $projects->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>