<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/premium.css') }}">
    
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight gold-gradient-text">
            Register New Case Filing
        </h2>
    </x-slot>

    <div class="py-12 bg-slate-900 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="premium-card">
                <form action="{{ route('cases.store') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <div>
                        <label class="block text-slate-400 text-xs font-bold uppercase mb-2">Internal Case Number</label>
                        <input type="text" name="case_number" placeholder="e.g. CV-2026-XXXX" class="w-full bg-slate-800 border-slate-700 text-white rounded-lg px-4 py-3 focus:border-amber-500 focus:ring-amber-500 transition" required>
                    </div>

                    <div>
                        <label class="block text-slate-400 text-xs font-bold uppercase mb-2">Litigation Title</label>
                        <input type="text" name="title" placeholder="e.g. Plaintiff vs Defendant" class="w-full bg-slate-800 border-slate-700 text-white rounded-lg px-4 py-3 focus:border-amber-500 focus:ring-amber-500 transition" required>
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-slate-400 text-xs font-bold uppercase mb-2">Legal Jurisdiction</label>
                            <select name="type" class="w-full bg-slate-800 border-slate-700 text-white rounded-lg px-4 py-3 focus:border-amber-500 focus:ring-amber-500 transition">
                                <option>Civil</option>
                                <option>Criminal</option>
                                <option>Family</option>
                                <option>Commercial</option>
                                <option>Administrative</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-slate-400 text-xs font-bold uppercase mb-2">Priority Level</label>
                            <select name="priority" class="w-full bg-slate-800 border-slate-700 text-white rounded-lg px-4 py-3 focus:border-amber-500 focus:ring-amber-500 transition">
                                <option value="normal">Normal</option>
                                <option value="urgent">Urgent</option>
                                <option value="priority">High Priority</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-slate-400 text-xs font-bold uppercase mb-2">Specific Category</label>
                        <input type="text" name="category" placeholder="e.g. Contract Breach, Felony, Probate" class="w-full bg-slate-800 border-slate-700 text-white rounded-lg px-4 py-3 focus:border-amber-500 focus:ring-amber-500 transition">
                    </div>

                    <div>
                        <label class="block text-slate-400 text-xs font-bold uppercase mb-2">Initial Case Summary</label>
                        <textarea name="description" rows="4" class="w-full bg-slate-800 border-slate-700 text-white rounded-lg px-4 py-3 focus:border-amber-500 focus:ring-amber-500 transition" placeholder="Briefly describe the nature of the dispute..."></textarea>
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="w-full py-4 bg-amber-500 text-[#0F172A] font-black rounded-xl hover:bg-amber-400 transition-all shadow-xl shadow-amber-500/20 uppercase tracking-widest">
                            Submit Case Filing
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
