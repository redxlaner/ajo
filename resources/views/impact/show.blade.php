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
            {{-- Public Support Form (no login required) --}}
            @if($vaultLocked && in_array($project->status, ['active', 'goal_reached']))
                <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-5 mb-6">
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-3">Support this cause</h3>

                    <div class="mb-4 p-3 rounded-xl bg-emerald-50 dark:bg-emerald-900/20 text-sm space-y-1">
                        <p class="font-medium text-emerald-800 dark:text-emerald-300">{{ $bank['label'] }}</p>
                        <p>Bank: {{ $bank['bank_name'] }}</p>
                        <p>Account: {{ $bank['account_number'] }}</p>
                        <p>Name: {{ $bank['account_name'] }}</p>
                        <p class="text-xs text-gray-500 mt-1">Use the project title as payment reference.</p>
                    </div>

                    @if ($errors->any())
                        <div class="bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 px-4 py-3 rounded-xl mb-4 text-sm">
                            <p class="font-medium mb-1">Please fix the following:</p>
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 px-4 py-3 rounded-xl mb-4 text-sm">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if (session('message'))
                        <div class="bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-300 px-4 py-3 rounded-xl mb-4 text-sm">
                            {{ session('message') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('impact.donate', $project->slug) }}" enctype="multipart/form-data" class="space-y-4">
                        @csrf

                        <div class="flex items-center gap-2">
                            <input type="checkbox" name="anonymous" id="anonymous" value="1" class="rounded">
                            <label for="anonymous" class="text-sm text-gray-700 dark:text-gray-300">Donate anonymously</label>
                        </div>

                        <div id="donor-fields" class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium mb-1">Your Name</label>
                                <input type="text" name="donor_name" required
                                    class="w-full border rounded-xl px-4 py-2.5 dark:bg-gray-900 dark:border-gray-600">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Email</label>
                                <input type="email" name="donor_email" required
                                    class="w-full border rounded-xl px-4 py-2.5 dark:bg-gray-900 dark:border-gray-600">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Phone</label>
                                <input type="text" name="donor_phone"
                                    class="w-full border rounded-xl px-4 py-2.5 dark:bg-gray-900 dark:border-gray-600">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">Amount (₦)</label>
                            <input type="number" name="amount" min="100" step="0.01" required
                                class="w-full border rounded-xl px-4 py-2.5 dark:bg-gray-900 dark:border-gray-600">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">Proof of Payment <span class="text-red-500">*</span></label>
                            <input type="file" name="proof_of_payment" accept=".jpg,.jpeg,.png,.pdf" required
                                class="w-full border rounded-xl px-4 py-2.5 dark:bg-gray-900 dark:border-gray-600">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">Message (optional)</label>
                            <textarea name="message" rows="2"
                                    class="w-full border rounded-xl px-4 py-2.5 dark:bg-gray-900 dark:border-gray-600"></textarea>
                        </div>

                        <button class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-3 rounded-xl">
                            Submit Donation
                        </button>
                    </form>
                </div>
            @endif

            {{-- Contributions --}}
            @php
                $confirmed = $contributions->where('status', 'confirmed');
            @endphp

            <h3 class="font-semibold text-gray-900 dark:text-white mb-3">
                {{ $project->public_donor_feed ? 'Donor Feed' : 'Contributions' }}
            </h3>

            <div class="space-y-3 mb-6">
                @forelse($confirmed as $c)
                    <div class="bg-white dark:bg-gray-800 rounded-2xl border p-4 flex justify-between">
                        <div>
                            <p class="font-medium">
                                @if($c->is_anonymous)
                                    Anonymous
                                @else
                                    {{ $c->donor_name ?? $c->user?->name ?? 'Donor' }}
                                @endif
                            </p>
                            <p class="text-sm text-gray-500">{{ $c->created_at->format('d M Y') }}</p>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold">₦{{ number_format($c->amount, 2) }}</p>
                            <span class="text-xs text-green-600">Confirmed</span>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500 text-center py-6">No contributions yet.</p>
                @endforelse
            </div>

            @if($isCreator || auth()->user()?->hasRole('admin'))
                <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-5 mb-6">
                    <h3 class="font-semibold text-lg mb-4">Pending Donations</h3>

                    @php
                        $pending = $project->contributions()->where('status', 'pending')->latest()->get();
                    @endphp

                    @forelse($pending as $c)
                        <div class="border-b border-gray-200 dark:border-gray-700 py-3 last:border-0">
                            <div class="flex justify-between items-start gap-4">
                                <div>
                                    <p class="font-medium">
                                        {{ $c->is_anonymous ? 'Anonymous' : ($c->donor_name ?: 'Donor') }}
                                    </p>
                                    <p class="text-sm text-gray-500">₦{{ number_format($c->amount, 2) }} · {{ $c->created_at->format('d M Y') }}</p>
                                    @if($c->message)
                                        <p class="text-sm mt-1 text-gray-600 dark:text-gray-400">{{ $c->message }}</p>
                                    @endif
                                    @if($c->proof_of_payment)
                                        <a href="{{ Storage::url($c->proof_of_payment) }}" target="_blank"
                                        class="text-sm text-indigo-600 hover:underline mt-1 inline-block">
                                            View proof
                                        </a>
                                    @endif
                                </div>

                                <div class="flex gap-2">
                                    <form method="POST" action="{{ route('impact.contributions.confirm', [$project->slug, $c->id]) }}">
                                        @csrf
                                        <button class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm px-3 py-1.5 rounded-lg">
                                            Confirm
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('impact.contributions.reject', [$project->slug, $c->id]) }}">
                                        @csrf
                                        <button class="bg-red-600 hover:bg-red-700 text-white text-sm px-3 py-1.5 rounded-lg">
                                            Reject
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">No pending donations.</p>
                    @endforelse
                </div>
            @endif

            <a href="{{ route('impact.index') }}" class="text-sm text-emerald-600 hover:underline">← Back to Impact</a>
        </div>
    </div>

    <script>
    document.getElementById('anonymous')?.addEventListener('change', function () {
        document.getElementById('donor-fields').style.display = this.checked ? 'none' : 'block';
        document.querySelectorAll('#donor-fields input').forEach(el => el.required = !this.checked);
    });
    </script>
</x-app-layout>