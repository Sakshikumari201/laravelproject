<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/premium.css') }}">
    
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight gold-gradient-text">
            Case Details: {{ $case->case_number }}
        </h2>
    </x-slot>

    <div class="py-12 bg-slate-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <!-- Case Overview -->
            <div class="premium-card">
                <div class="grid md:grid-cols-2 gap-8">
                    <div>
                        <h3 class="text-amber-500 uppercase tracking-widest text-xs font-bold mb-2">Subject Matter</h3>
                        <h1 class="text-3xl font-black text-white mb-4">{{ $case->title }}</h1>
                        <p class="text-slate-400 leading-relaxed">{{ $case->description ?? 'No description provided.' }}</p>
                    </div>
                    <div class="space-y-4">
                        <div class="flex justify-between border-b border-slate-700 pb-2">
                            <span class="text-slate-500">Jurisdiction</span>
                            <span class="text-white font-bold">{{ $case->type }}</span>
                        </div>
                        <div class="flex justify-between border-b border-slate-700 pb-2">
                            <span class="text-slate-500">Status</span>
                            <span class="status-badge status-{{ $case->status }}">{{ ucfirst($case->status) }}</span>
                        </div>
                        <div class="flex justify-between border-b border-slate-700 pb-2">
                            <span class="text-slate-500">Presiding Judge</span>
                            <span class="text-amber-500">{{ $case->judge->name ?? 'Awaiting Assignment' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-8">
                <!-- Tasks Section -->
                <div class="premium-card">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-bold">Judicial Tasks</h3>
                        <span class="text-xs bg-amber-500/10 text-amber-500 px-2 py-1 rounded">{{ $case->tasks->where('status', 'pending')->count() }} Pending</span>
                    </div>
                    <div class="space-y-4 mb-6">
                        @forelse($case->tasks as $task)
                            <div class="flex items-center justify-between p-3 bg-slate-800/50 rounded-lg border border-slate-700">
                                <div>
                                    <div class="text-sm font-bold text-white">{{ $task->title }}</div>
                                    <div class="text-[10px] text-slate-500 uppercase">Assigned to: {{ $task->assignee->name }} • Due: {{ $task->due_date ?? 'N/A' }}</div>
                                </div>
                                <form action="{{ route('tasks.update', $task) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <select name="status" onchange="this.form.submit()" class="text-[10px] bg-slate-700 border-none text-amber-500 rounded p-1">
                                        <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="completed" {{ $task->status == 'completed' ? 'selected' : '' }}>Done</option>
                                    </select>
                                </form>
                            </div>
                        @empty
                            <p class="text-slate-500 text-sm">No tasks assigned.</p>
                        @endforelse
                    </div>

                    @role('judge|staff')
                    <form action="{{ route('tasks.store', $case) }}" method="POST" class="pt-4 border-t border-slate-700 space-y-3">
                        @csrf
                        <input type="text" name="title" placeholder="Task Title" class="w-full bg-slate-800 border-slate-700 text-white rounded-lg text-sm">
                        <select name="assigned_to" class="w-full bg-slate-800 border-slate-700 text-white rounded-lg text-sm">
                            @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->roles->first()->name ?? 'No Role' }})</option>
                            @endforeach
                        </select>
                        <button type="submit" class="w-full py-2 bg-slate-700 text-white text-xs font-bold rounded hover:bg-slate-600 transition">Assign Task</button>
                    </form>
                    @endrole
                </div>

                <!-- Notices Section -->
                <div class="premium-card">
                    <h3 class="text-xl font-bold mb-6">Legal Notices & Orders</h3>
                    <div class="space-y-4 mb-6">
                        @forelse($case->notices as $notice)
                            <div class="p-3 bg-slate-800/50 rounded-lg border border-slate-700">
                                <div class="flex justify-between items-start mb-2">
                                    <span class="text-xs font-bold text-amber-500 uppercase">{{ $notice->type }}</span>
                                    <span class="text-[10px] text-slate-500">{{ $notice->issued_at }}</span>
                                </div>
                                <div class="text-sm text-slate-300">{{ $notice->content }}</div>
                            </div>
                        @empty
                            <p class="text-slate-500 text-sm">No notices issued.</p>
                        @endforelse
                    </div>

                    @role('judge|staff')
                    <form action="{{ route('cases.notices.store', $case) }}" method="POST" class="pt-4 border-t border-slate-700 space-y-3">
                        @csrf
                        <select name="type" class="w-full bg-slate-800 border-slate-700 text-white rounded-lg text-sm">
                            <option>Notice to Appear</option>
                            <option>Interim Order</option>
                            <option>Final Judgment</option>
                            <option>Warrant</option>
                        </select>
                        <textarea name="content" placeholder="Notice Content..." class="w-full bg-slate-800 border-slate-700 text-white rounded-lg text-sm" rows="3"></textarea>
                        <button type="submit" class="w-full py-2 bg-amber-500 text-[#0F172A] text-xs font-bold rounded hover:bg-amber-400 transition">Issue Notice</button>
                    </form>
                    @endrole
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-8">
                <!-- Documents Section (Keep existing but polish) -->
                <div class="premium-card">
                    <h3 class="text-xl font-bold mb-6">Document Vault</h3>
                    <div class="space-y-4 mb-6">
                        @forelse($case->documents as $doc)
                            <div class="flex items-center justify-between p-3 bg-slate-800/50 rounded-lg border border-slate-700">
                                <div class="flex items-center gap-3">
                                    <svg class="w-6 h-6 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                    <div>
                                        <div class="text-sm font-bold text-white">{{ $doc->name }}</div>
                                        <div class="text-xs text-slate-500">{{ $doc->category }} • {{ $doc->created_at->format('M d, Y') }}</div>
                                    </div>
                                </div>
                                <a href="#" class="text-amber-500 hover:text-amber-400 text-xs font-bold uppercase">Download</a>
                            </div>
                        @empty
                            <p class="text-slate-500 text-sm">No documents filed yet.</p>
                        @endforelse
                    </div>

                    <form action="{{ route('cases.documents.upload', $case) }}" method="POST" enctype="multipart/form-data" class="pt-4 border-t border-slate-700">
                        @csrf
                        <div class="space-y-4">
                            <input type="file" name="document" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-amber-500 file:text-[#0F172A] hover:file:bg-amber-400">
                            <select name="category" class="bg-slate-800 border-slate-700 text-white rounded-lg w-full text-sm">
                                <option>Evidence</option>
                                <option>Motion</option>
                                <option>Order</option>
                                <option>Pleading</option>
                            </select>
                            <button type="submit" class="w-full py-2 bg-amber-500 text-[#0F172A] font-bold rounded-lg hover:bg-amber-400 transition">Upload to Vault</button>
                        </div>
                    </form>
                </div>

                <!-- Hearings Section -->
                <div class="premium-card">
                    <h3 class="text-xl font-bold mb-6">Hearing Schedule</h3>
                    <div class="space-y-4 mb-6">
                        @forelse($case->hearings as $hearing)
                            <div class="p-4 bg-slate-800/50 rounded-lg border-l-4 border-amber-500">
                                <div class="flex justify-between items-start mb-2">
                                    <div class="text-lg font-bold text-white">{{ $hearing->hearing_date }}</div>
                                    <span class="status-badge status-{{ $hearing->status }} text-[10px]">{{ strtoupper($hearing->status) }}</span>
                                </div>
                                <div class="text-sm text-slate-400 mb-2">{{ $hearing->start_time }} - {{ $hearing->end_time }}</div>
                                <div class="text-xs font-bold text-amber-500">{{ $hearing->hearing_type }}</div>
                                @if($hearing->meeting_link)
                                    <a href="{{ $hearing->meeting_link }}" class="inline-block mt-3 px-3 py-1 bg-amber-500 text-[#0F172A] text-xs font-bold rounded">Join Session</a>
                                @endif
                            </div>
                        @empty
                            <p class="text-slate-500 text-sm">No hearings scheduled.</p>
                        @endforelse
                    </div>

                    @role('judge|staff')
                    <form action="{{ route('cases.hearings.schedule', $case) }}" method="POST" class="pt-4 border-t border-slate-700 space-y-3">
                        @csrf
                        <div class="grid grid-cols-2 gap-3">
                            <input type="date" name="hearing_date" class="bg-slate-800 border-slate-700 text-white rounded-lg text-sm">
                            <input type="text" name="hearing_type" placeholder="e.g. Mention, PTC" class="bg-slate-800 border-slate-700 text-white rounded-lg text-sm">
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <input type="time" name="start_time" class="bg-slate-800 border-slate-700 text-white rounded-lg text-sm">
                            <input type="time" name="end_time" class="bg-slate-800 border-slate-700 text-white rounded-lg text-sm">
                        </div>
                        <input type="url" name="meeting_link" placeholder="Video Meeting Link (Zoom/Jitsi)" class="w-full bg-slate-800 border-slate-700 text-white rounded-lg text-sm">
                        <textarea name="notes" placeholder="Session Notes..." class="w-full bg-slate-800 border-slate-700 text-white rounded-lg text-sm" rows="2"></textarea>
                        <button type="submit" class="w-full py-2 bg-slate-700 text-white text-xs font-bold rounded hover:bg-slate-600 transition">Schedule Session</button>
                    </form>
                    @endrole
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
