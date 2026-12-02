<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100">{{ $project->title }}</h2>
            <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800">Impact</span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-xl mx-auto px-4">
            @if(session('message'))
                <div class="mb-6 p-4 bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300 rounded-xl text-sm">
                    {{ session('message') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-6 p-4 bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-300 rounded-xl text-sm">
                    {{ session('error') }}
                </div>
            @endif

            @php
                $balance = $project->vault->balance ?? 0;
                $progress = $project->progressPercent();
                $vaultLocked = ($project->vault->status ?? 'locked') === 'locked';
            @endphp

            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 overflow-hidden mb-6">
                @if($project->cover_image)
                    <img src="{{ asset('storage/' . $project->cover_image) }}" alt="" class="w-full h-48 object-cover">
                @endif
                <div class="p-5 space-y-3">
                    <p class="text-sm text-emerald-600 dark:text-emerald-400 font-medium">
                        {{ $project->impact_category ? str_replace('_', ' ', $project->impact_category) : 'Impact' }}
                    </p>
                    <h1 class="text-lg font-bold text-gray-900 dark:text-white">{{ $project->title }}</h1>

                    @if($project->beneficiary_name)
                        <p class="text-sm text-gray-600 dark:text-gray-300">Beneficiary: {{ $project->beneficiary_name }}</p>
                    @endif

                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Collecting via Ajo · by {{ $project->creator?->name }}
                        @if($project->deadline) · Deadline {{ $project->deadline->format('d M Y') }} @endif
                    </p>

                    @if($project->external_url)
                        <a href="{{ $project->external_url }}" target="_blank" rel="noopener"
                        class="inline-block text-sm text-emerald-600 hover:underline">
                            View full project details →
                        </a>
                    @endif

                    @if($project->description)
                        <p class="text-sm text-gray-600 dark:text-gray-300">{{ $project->description }}</p>
                    @endif

                    @if($project->why_ajo)
                        <p class="text-sm text-gray-500 dark:text-gray-400 italic">{{ $project->why_ajo }}</p>
                    @endif

                    <div class="grid grid-cols-2 gap-3 text-sm pt-2">
                        <div>
                            <p class="text-xs text-gray-500">Vault Balance</p>
                            <p class="text-xl font-bold text-emerald-600">₦{{ number_format($balance, 0) }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Goal</p>
                            <p class="text-xl font-bold text-gray-900 dark:text-white">₦{{ number_format($project->goal_amount, 0) }}</p>
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between text-xs text-gray-500 mb-1">
                            <span>{{ $progress }}% funded</span>
                            <span class="capitalize">Vault {{ $project->vault->status }}</span>
                        </div>
                        <div class="w-full bg-gray-100 dark:bg-gray-700 rounded-full h-2.5">
                            <div class="bg-emerald-500 h-2.5 rounded-full" style="width: {{ $progress }}%"></div>
                        </div>
                    </div>

                    @if($vaultLocked)
                        <p class="text-xs text-amber-600">Vault is locked. Creator can release funds. Donor votes are optional.</p>
                    @endif
                </div>
            </div>

            {{-- Contribute --}}
            @if($vaultLocked && in_array($project->status, ['active', 'goal_reached']))
                <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-5 mb-6">
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-3">Support this cause</h3>
                    <div class="mb-4 p-3 rounded-xl bg-emerald-50 dark:bg-emerald-900/20 text-sm space-y-1">
                        <p class="font-medium text-emerald-800 dark:text-emerald-300">{{ $bank['label'] }}</p>
                        <p>Bank: {{ $bank['bank_name'] }}</p>
                        <p>Account: {{ $bank['account_number'] }}</p>
                        <p>Name: {{ $bank['account_name'] }}</p>
                        <p class="text-xs text-gray-500 mt-1">Use the project title as reference.</p>
                    </div>

                    @auth
                        <form method="POST" action="{{ route('impact.contribute', $project->slug) }}" enctype="multipart/form-data" class="space-y-4">
                            @csrf
                            <div>
                                <label class="block text-sm font-medium mb-1">Amount (₦)</label>
                                <input type="number" name="amount" min="100" step="0.01" required
                                       class="w-full border rounded-xl px-4 py-2.5 dark:bg-gray-900 dark:border-gray-600">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Proof of Payment</label>
                                <input type="file" name="proof_of_payment" accept=".jpg,.jpeg,.png,.pdf" required
                                       class="w-full border rounded-xl px-4 py-2.5 dark:bg-gray-900 dark:border-gray-600">
                            </div>
                            <button class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-3 rounded-xl">
                                Submit Contribution
                            </button>
                        </form>
                    @else
                        <p class="text-sm text-gray-500">
                            <a href="{{ route('login') }}" class="text-emerald-600 font-medium">Log in</a> to contribute.
                        </p>
                    @endauth
                </div>
            @endif

            {{-- Contributions --}}
            <h3 class="font-semibold text-gray-900 dark:text-white mb-3">
                {{ $project->public_donor_feed ? 'Donor Feed' : 'Contributions' }}
            </h3>
            <div class="space-y-3 mb-6">
                @forelse($contributions as $c)
                    <div class="bg-white dark:bg-gray-800 rounded-2xl border p-4 flex justify-between">
                        <div>
                            @if($project->allow_anonymous && $c->user_id !== auth()->id() && !($isCreator))
                                <p class="font-medium">Anonymous</p>
                            @else
                                <p class="font-medium">{{ $c->user->name }}</p>
                            @endif
                            <p class="text-sm text-gray-500">{{ $c->created_at->format('d M Y') }}</p>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold">₦{{ number_format($c->amount, 2) }}</p>
                            <span class="text-xs {{ $c->status === 'confirmed' ? 'text-green-600' : 'text-yellow-600' }}">
                                {{ ucfirst($c->status) }}
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500 text-center py-6">No contributions yet.</p>
                @endforelse
            </div>

            <a href="{{ route('impact.index') }}" class="text-sm text-emerald-600 hover:underline">← Back to Impact</a>
        </div>
    </div>
</x-app-layout>