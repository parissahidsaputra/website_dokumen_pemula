<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>

    @php
        // Extract collections from paginators and combine them
        $recentCol = $recentDocuments instanceof \Illuminate\Pagination\AbstractPaginator ? $recentDocuments->getCollection() : collect($recentDocuments);
        $sharedCol = $sharedDocuments instanceof \Illuminate\Pagination\AbstractPaginator ? $sharedDocuments->getCollection() : collect($sharedDocuments);
        $allDocs = $recentCol->concat($sharedCol)->sortByDesc('last_activity_at');
    @endphp

    <div x-data="{
        activeTab: 'semua',
        viewMode: 'grid',
        deleteModalOpen: false,
        docToDelete: null,
        
        openDeleteModal(id, title) {
            this.docToDelete = { id, title };
            this.deleteModalOpen = true;
        },
        closeDeleteModal() {
            this.deleteModalOpen = false;
            this.docToDelete = null;
        }
    }" class="min-h-screen bg-gray-50/50 pb-20">

        {{-- ════════════════════════════════════════════
             WELCOME BANNER & CREATE NEW
        ════════════════════════════════════════════ --}}
        <div class="bg-white border-b border-gray-200/80 pt-8 pb-10">
            <div class="max-w-[1200px] mx-auto px-6">
                
                <h1 class="text-[26px] font-bold text-gray-900 tracking-tight mb-2">Welcome back, {{ auth()->user()->name }} 👋</h1>
                <p class="text-[15px] text-gray-500 mb-8">What are we collaborating on today?</p>
                
                <!-- Start a new document -->
                <div class="flex gap-5">
                    <form action="{{ route('documents.store') }}" method="POST" class="group">
                        @csrf
                        <button type="submit" class="w-[180px] h-[220px] bg-white border border-gray-200/80 rounded-2xl hover:border-blue-500 hover:shadow-[0_8px_30px_rgb(59,130,246,0.12)] transition-all duration-300 flex flex-col items-center justify-center cursor-pointer relative overflow-hidden group-active:scale-95">
                            <div class="w-14 h-14 bg-blue-50 rounded-full flex items-center justify-center mb-4 group-hover:bg-blue-500 transition-colors duration-300">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-blue-600 group-hover:text-white transition-colors duration-300"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                            </div>
                            <span class="text-[15px] font-bold text-gray-900">Blank Document</span>
                            <span class="text-[13px] text-gray-500 mt-1">Start from scratch</span>
                        </button>
                    </form>
                </div>

            </div>
        </div>

        {{-- ════════════════════════════════════════════
             DOCUMENTS SECTION (FILTERS + GRID)
        ════════════════════════════════════════════ --}}
        <div class="max-w-[1200px] mx-auto px-6 pt-10">
            
            <h2 class="text-[16px] font-bold text-gray-900 mb-4">Semua dokumen</h2>

            <!-- Toolbar (Filters & View Toggles) -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                
                <!-- Filter Tabs -->
                <div class="flex items-center gap-2 overflow-x-auto hide-scrollbar">
                    <button @click="activeTab = 'semua'" :class="activeTab === 'semua' ? 'bg-blue-500 text-white shadow-md shadow-blue-500/20 border-blue-500' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50'" class="px-4 py-2 rounded-lg text-[13px] font-semibold border transition-all whitespace-nowrap">Semua</button>
                    <button @click="activeTab = 'terakhir'" :class="activeTab === 'terakhir' ? 'bg-blue-500 text-white shadow-md shadow-blue-500/20 border-blue-500' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50'" class="px-4 py-2 rounded-lg text-[13px] font-semibold border transition-all whitespace-nowrap">Terakhir dibuka</button>
                    <button @click="activeTab = 'dimiliki'" :class="activeTab === 'dimiliki' ? 'bg-blue-500 text-white shadow-md shadow-blue-500/20 border-blue-500' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50'" class="px-4 py-2 rounded-lg text-[13px] font-semibold border transition-all whitespace-nowrap">Dimiliki saya</button>
                    <button @click="activeTab = 'dibagikan'" :class="activeTab === 'dibagikan' ? 'bg-blue-500 text-white shadow-md shadow-blue-500/20 border-blue-500' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50'" class="px-4 py-2 rounded-lg text-[13px] font-semibold border transition-all whitespace-nowrap">Dibagikan ke saya</button>
                </div>

                <!-- Right Actions -->
                <div class="flex items-center gap-3">
                    <div class="flex items-center bg-white border border-gray-200 rounded-lg p-0.5 shadow-sm">
                        <button @click="viewMode = 'grid'" :class="viewMode === 'grid' ? 'bg-blue-50 text-blue-600' : 'text-gray-400 hover:text-gray-600'" class="p-1.5 rounded-md transition-colors">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                        </button>
                        <button @click="viewMode = 'list'" :class="viewMode === 'list' ? 'bg-blue-50 text-blue-600' : 'text-gray-400 hover:text-gray-600'" class="p-1.5 rounded-md transition-colors">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
                        </button>
                    </div>

                    <select class="bg-white border border-gray-200 text-gray-700 text-[13px] font-medium rounded-lg px-3 py-2 outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 shadow-sm cursor-pointer appearance-none min-w-[140px]">
                        <option>Terakhir dibuka</option>
                        <option>Terakhir diubah</option>
                        <option>Judul (A-Z)</option>
                    </select>

                    <button class="bg-white border border-gray-200 text-gray-500 hover:text-gray-800 rounded-lg p-2 shadow-sm hover:bg-gray-50 transition-colors">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/><line x1="1" y1="14" x2="7" y2="14"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="17" y1="16" x2="23" y2="16"/></svg>
                    </button>
                </div>
            </div>

            <!-- Empty State -->
            @if($allDocs->isEmpty())
                <div class="flex flex-col items-center justify-center py-20 bg-white border border-dashed border-gray-300 rounded-2xl">
                    <div class="w-16 h-16 bg-blue-50 rounded-full flex items-center justify-center mb-4">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="text-blue-500"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                    </div>
                    <p class="text-[16px] text-gray-900 font-bold mb-1">Belum ada dokumen</p>
                    <p class="text-[14px] text-gray-500">Klik "Blank Document" di atas untuk mulai membuat sesuatu yang hebat.</p>
                </div>
            @else
                
                <!-- Documents Grid -->
                <div :class="viewMode === 'grid' ? 'grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6' : 'flex flex-col gap-3'">
                    
                    @foreach($allDocs as $doc)
                        @php
                            $isOwner = $doc->owner_id === auth()->id();
                            $filterType = $isOwner ? 'dimiliki' : 'dibagikan';
                            $membersCount = $doc->members->count();
                            $hasCollab = $membersCount > 0;
                            
                            // Collect avatars
                            $avatars = collect([$doc->owner]);
                            foreach($doc->members as $member) {
                                $avatars->push($member->user);
                            }
                            $avatars = $avatars->unique('id');
                        @endphp

                        <div x-show="activeTab === 'semua' || activeTab === 'terakhir' || activeTab === '{{ $filterType }}'"
                             class="group bg-white rounded-2xl border border-gray-100 hover:border-gray-200 hover:shadow-[0_8px_30px_rgb(0,0,0,0.04)] transition-all duration-300 flex flex-col relative"
                             :class="viewMode === 'grid' ? 'min-h-[180px] p-5' : 'flex-row items-center p-4'">
                            
                            <!-- Header (Icon & 3-dot) -->
                            <div class="flex items-start justify-between mb-4" :class="viewMode === 'list' ? 'mb-0 w-[60%] flex-row items-center gap-4' : ''">
                                
                                <div class="flex items-center gap-3" :class="viewMode === 'grid' ? 'flex-col items-start gap-4' : ''">
                                    <div class="w-10 h-10 bg-blue-50/50 rounded-xl flex items-center justify-center shrink-0">
                                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-blue-500"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><line x1="10" y1="9" x2="8" y2="9"/></svg>
                                    </div>
                                    <div>
                                        <a href="{{ route('documents.show', $doc) }}" class="text-[15px] font-bold text-gray-900 hover:text-blue-600 transition-colors leading-tight line-clamp-2 mb-1.5 before:absolute before:inset-0">
                                            {{ $doc->title }}
                                        </a>
                                        @if($hasCollab)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-600">Kolaborasi</span>
                                        @endif
                                    </div>
                                </div>

                                <button class="p-1.5 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition-colors relative z-10 shrink-0">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/><circle cx="5" cy="12" r="1"/></svg>
                                </button>
                            </div>

                            <!-- Footer (Time, Avatars, Trash) -->
                            <div class="mt-auto flex items-end justify-between relative z-10" :class="viewMode === 'list' ? 'mt-0 w-[40%] items-center' : ''">
                                
                                <div class="flex flex-col gap-3">
                                    <span class="text-[12px] text-gray-500 font-medium">Diedit {{ $doc->updated_at->diffForHumans() }}</span>
                                    
                                    <!-- Avatars -->
                                    <div class="flex -space-x-1.5">
                                        @foreach($avatars->take(3) as $user)
                                            <div class="w-6 h-6 rounded-full bg-gradient-to-br from-indigo-500 to-purple-500 border-2 border-white flex items-center justify-center text-white text-[9px] font-bold shadow-sm" title="{{ $user->name }}">
                                                {{ $user->initials }}
                                            </div>
                                        @endforeach
                                        @if($avatars->count() > 3)
                                            <div class="w-6 h-6 rounded-full bg-gray-100 border-2 border-white flex items-center justify-center text-gray-600 text-[9px] font-bold shadow-sm">
                                                +{{ $avatars->count() - 3 }}
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                @if($isOwner)
                                    <button @click="openDeleteModal('{{ $doc->ulid }}', '{{ addslashes($doc->title) }}')" class="w-8 h-8 flex items-center justify-center rounded-lg text-red-400 hover:text-red-600 hover:bg-red-50 transition-colors opacity-0 group-hover:opacity-100 focus:opacity-100">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endforeach

                </div>
            @endif
        </div>

        {{-- ════════════════════════════════════════════
             DELETE CONFIRMATION MODAL
        ════════════════════════════════════════════ --}}
        <div x-show="deleteModalOpen" x-cloak class="relative z-[100]">
            <!-- Backdrop -->
            <div x-show="deleteModalOpen" x-transition.opacity class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm"></div>

            <!-- Modal Panel -->
            <div class="fixed inset-0 z-10 overflow-y-auto">
                <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                    <div x-show="deleteModalOpen"
                         @click.away="closeDeleteModal()"
                         x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                         x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                         class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-md border border-gray-100">
                        
                        <div class="bg-white px-6 pb-6 pt-6">
                            <div class="sm:flex sm:items-start">
                                <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-50 sm:mx-0 sm:h-10 sm:w-10">
                                    <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                </div>
                                <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                    <h3 class="text-[16px] font-bold leading-6 text-gray-900">Hapus Dokumen</h3>
                                    <div class="mt-2">
                                        <p class="text-[14px] text-gray-500">
                                            Apakah kamu yakin ingin menghapus <span class="font-semibold text-gray-800" x-text="docToDelete?.title"></span>? Dokumen yang dihapus tidak dapat dikembalikan.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 px-6 py-4 flex flex-row-reverse gap-3 border-t border-gray-100">
                            <!-- Dynamic form action based on docToDelete -->
                            <form :action="`/documents/${docToDelete?.id}`" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex w-full justify-center rounded-xl bg-red-600 px-4 py-2 text-[14px] font-semibold text-white shadow-sm hover:bg-red-700 sm:w-auto transition-colors focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                                    Ya, hapus
                                </button>
                            </form>
                            <button @click="closeDeleteModal()" type="button" class="mt-3 inline-flex w-full justify-center rounded-xl bg-white px-4 py-2 text-[14px] font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-colors">
                                Batal
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
