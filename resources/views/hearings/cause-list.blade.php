<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-amber-500 leading-tight">
                {{ __('Daily Cause List') }}
            </h2>
            <div class="text-slate-400 text-sm font-mono">{{ now()->toFormattedDateString() }}</div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="premium-card overflow-hidden">
                <table class="judicial-table">
                    <thead>
                        <tr>
                            <th>Time</th>
                            <th>Case Number</th>
                            <th>Title</th>
                            <th>Type</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($hearings as $hearing)
                            <tr>
                                <td class="font-bold text-amber-500">{{ $hearing->start_time }}</td>
                                <td class="font-mono">{{ $hearing->case->case_number }}</td>
                                <td>{{ $hearing->case->title }}</td>
                                <td><span class="px-2 py-1 bg-slate-800 rounded text-[10px] uppercase">{{ $hearing->hearing_type }}</span></td>
                                <td>
                                    <span class="status-badge status-{{ $hearing->status }}">
                                        {{ ucfirst($hearing->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-12 text-slate-500">No hearings scheduled for today.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
