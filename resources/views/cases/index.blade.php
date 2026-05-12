<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/premium.css') }}">
    
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-white leading-tight gold-gradient-text">
                {{ __('Case Repository') }}
            </h2>
            <a href="{{ route('cases.create') }}" class="px-4 py-2 bg-amber-500 text-[#0F172A] font-bold rounded-lg hover:bg-amber-400 transition">
                Register New Case
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="premium-card">
                <table class="judicial-table">
                    <thead>
                        <tr>
                            <th>Case Number</th>
                            <th>Title</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cases as $case)
                            <tr>
                                <td class="font-mono text-amber-500">{{ $case->case_number }}</td>
                                <td class="font-semibold">{{ $case->title }}</td>
                                <td>
                                    @if($case->priority === 'urgent' || $case->priority === 'priority')
                                        <span class="text-red-500 animate-pulse font-bold">●</span>
                                    @endif
                                    {{ ucfirst($case->priority) }}
                                </td>
                                <td>
                                    <a href="{{ route('cases.show', $case) }}" class="text-amber-500 hover:underline">View Details</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-6">
                    {{ $cases->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
