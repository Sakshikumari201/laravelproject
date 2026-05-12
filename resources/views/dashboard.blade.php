<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/premium.css') }}">
    
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight gold-gradient-text">
            {{ __('Judicial Command Center') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-slate-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Statistics Row -->
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-8">
                <div class="premium-card !p-4">
                    <div class="stat-label">Total Cases</div>
                    <div class="stat-value !text-3xl">{{ $stats['total_cases'] }}</div>
                </div>
                <div class="premium-card !p-4">
                    <div class="stat-label">Active</div>
                    <div class="stat-value !text-3xl text-green-500">{{ $stats['active_cases'] }}</div>
                </div>
                <div class="premium-card !p-4">
                    <div class="stat-label">Upcoming</div>
                    <div class="stat-value !text-3xl text-blue-500">{{ $stats['upcoming_hearings'] }}</div>
                </div>
                <div class="premium-card !p-4 border-red-500/30">
                    <div class="stat-label">Urgent</div>
                    <div class="stat-value !text-3xl text-red-500">{{ $stats['urgent_cases'] }}</div>
                </div>
                <div class="premium-card !p-4">
                    <div class="stat-label">Tasks</div>
                    <div class="stat-value !text-3xl text-amber-500">{{ $stats['pending_tasks'] }}</div>
                </div>
            </div>

            <div class="grid lg:grid-cols-3 gap-8">
                <!-- Recent Cases Table -->
                <div class="lg:col-span-2 premium-card overflow-hidden">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold text-white">Recent Case Filings</h3>
                        <a href="{{ route('cases.index') }}" class="text-sm text-amber-500 hover:text-amber-400 transition">View All &rarr;</a>
                    </div>
                    
                    <table class="judicial-table">
                        <thead>
                            <tr>
                                <th>Case #</th>
                                <th>Title</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentCases as $case)
                                <tr>
                                    <td class="font-mono text-amber-500">{{ $case->case_number }}</td>
                                    <td class="font-semibold">{{ $case->title }}</td>
                                    <td>
                                        <span class="status-badge status-{{ $case->status }}">
                                            {{ ucfirst($case->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-8 text-slate-500">No filings found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Audit Log Section -->
                <div class="premium-card">
                    <h3 class="text-lg font-bold text-white mb-6">Live Activity Audit</h3>
                    <div class="space-y-4">
                        @foreach($audits as $audit)
                            <div class="flex gap-3 text-xs border-b border-slate-700 pb-3">
                                <div class="w-8 h-8 rounded-full bg-slate-800 flex items-center justify-center font-bold text-amber-500">
                                    {{ substr($audit->user->name ?? 'S', 0, 1) }}
                                </div>
                                <div class="flex-1">
                                    <div class="text-white font-bold">{{ $audit->user->name ?? 'System' }}</div>
                                    <div class="text-slate-400">
                                        <span class="text-amber-500 uppercase">{{ $audit->action }}</span> 
                                        {{ class_basename($audit->auditable_type) }}
                                    </div>
                                    <div class="text-[10px] text-slate-600 mt-1">{{ $audit->created_at->diffForHumans() }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
