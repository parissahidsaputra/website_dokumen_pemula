<x-app-layout>
    <x-slot name="title">{{ $document->title }}</x-slot>
    <x-slot name="hideNav">true</x-slot>

    @push('styles')
    <style>
        /* ── Toolbar Buttons (SaaS Style) ── */
        .s-tbtn {
            @apply flex items-center justify-center w-8 h-8 rounded-md text-gray-600 bg-transparent cursor-pointer transition-all duration-200 shrink-0 border-none hover:bg-gray-200 hover:text-gray-900;
        }
        .s-tbtn.active {
            @apply bg-blue-100 text-blue-700 shadow-sm;
        }
        .s-tdivider {
            @apply w-[1px] h-5 bg-gray-300 mx-1.5 shrink-0;
        }
        .s-tgroup {
            @apply flex items-center gap-1 bg-gray-50 px-1 py-1 rounded-lg border border-gray-100;
        }

        /* ── Header Buttons ── */
        .s-header-btn {
            @apply flex items-center gap-2 px-3 py-1.5 text-[13px] font-medium text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 hover:border-gray-300 transition-all shadow-sm;
        }

        /* ── Remote Cursor ── */
        .remote-cursor {
            position: relative; border-left: 2px solid;
            margin-left: -1px; margin-right: -1px;
            pointer-events: none; word-break: normal;
            transition: all 120ms ease-out;
        }
        .remote-cursor-label {
            position: absolute; top: -1.4em; left: -2px;
            font-size: 11px; font-weight: 600; color: white;
            padding: 2px 6px; border-radius: 4px 4px 4px 0;
            white-space: nowrap; line-height: normal; z-index: 20;
            pointer-events: none;
            box-shadow: 0 1px 2px rgba(0,0,0,0.1);
        }

        /* ── Scrollbar Hide ── */
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        
        /* ── Custom Paper Style ── */
        .saas-paper {
            @apply bg-white shadow-md border border-gray-200 rounded-xl min-h-[1056px] pb-[100px] transition-shadow duration-300;
        }
        .saas-paper:focus-within {
            @apply shadow-lg border-gray-300;
        }
    </style>
    @endpush

    {{-- ── Root Alpine Component ──────────────────────────────────────────── --}}
    <div x-data="documentEditor({
            documentId: '{{ $document->id }}',
            currentUserId: '{{ auth()->id() }}',
            currentUserName: '{{ auth()->user()->name }}',
            initialContent: `{{ $document->content ?? '' }}`,
            updateUrl: '{{ route('documents.update', $document) }}',
            csrfToken: '{{ csrf_token() }}',
            role: '{{ $userRole }}'
         })"
         class="h-screen flex flex-col overflow-hidden bg-gray-50 text-gray-800 font-sans">

        {{-- ════════════════════════════════════════════
             HEADER (Modern SaaS Style)
        ════════════════════════════════════════════ --}}
        <header class="bg-white border-b border-gray-200 flex items-center justify-between px-5 h-[60px] shrink-0 z-50 shadow-sm relative">
            <div class="flex items-center gap-4">
                
                <!-- Back Button -->
                <a href="{{ route('dashboard') }}" class="p-1.5 text-gray-500 hover:bg-gray-100 hover:text-gray-900 rounded-lg transition-colors" title="Back to Dashboard">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                </a>

                <!-- Logo & Title Group -->
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center shadow-sm">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/>
                            <polyline points="14 2 14 8 20 8"/>
                            <line x1="16" y1="13" x2="8" y2="13"/>
                            <line x1="16" y1="17" x2="8" y2="17"/>
                            <line x1="10" y1="9" x2="8" y2="9"/>
                        </svg>
                    </div>

                    <div class="flex flex-col justify-center"
                         x-data="{ docTitle: '{{ addslashes($document->title) }}', savingTitle: false,
                                    async saveTitle() {
                                        if(!this.docTitle.trim()) return;
                                        this.savingTitle = true;
                                        await fetch('{{ route('documents.update', $document) }}', {
                                            method:'PATCH',
                                            headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
                                            body: JSON.stringify({title: this.docTitle})
                                        });
                                        this.savingTitle = false;
                                    } }">
                        
                        <input type="text"
                               x-model="docTitle"
                               @blur="saveTitle" @keydown.enter="$event.target.blur()"
                               :readonly="{{ $userRole === 'viewer' ? 'true' : 'false' }}"
                               class="text-[15px] font-semibold text-gray-900 bg-transparent border border-transparent outline-none px-1.5 py-0.5 rounded-md max-w-[400px] truncate hover:bg-gray-100 focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition-all leading-tight placeholder-gray-400 -ml-1.5"
                               placeholder="Untitled Document">

                        <!-- Sync Status -->
                        <div class="flex items-center gap-1.5 ml-0.5 mt-0.5">
                            <span class="relative flex h-2 w-2">
                              <span x-show="saveStatus === 'saving'" class="animate-ping absolute inline-flex h-full w-full rounded-full bg-yellow-400 opacity-75"></span>
                              <span class="relative inline-flex rounded-full h-2 w-2" :class="saveStatus === 'saved' ? 'bg-green-500' : (saveStatus === 'error' ? 'bg-red-500' : 'bg-yellow-500')"></span>
                            </span>
                            <span class="text-[11px] font-medium text-gray-500 tracking-wide" x-text="saveStatus === 'saved' ? 'Saved' : (saveStatus === 'error' ? 'Save failed' : 'Saving...')"></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Header Right Actions -->
            <div class="flex items-center gap-3">
                
                <!-- Active users (Avatars) -->
                <div class="flex -space-x-2 mr-2" x-show="activeUsers.length > 0" x-cloak>
                    <template x-for="(user, i) in activeUsers.slice(0,3)" :key="user.id">
                        <div class="w-8 h-8 rounded-full bg-indigo-500 border-2 border-white flex items-center justify-center text-white text-[12px] font-semibold shadow-sm ring-2 ring-transparent hover:ring-indigo-100 transition-all z-10"
                             :title="user.name" x-text="user.name.charAt(0).toUpperCase() + user.name.charAt(1).toLowerCase()"></div>
                    </template>
                    <div x-show="activeUsers.length > 3"
                         class="w-8 h-8 rounded-full bg-gray-100 border-2 border-white flex items-center justify-center text-gray-600 text-[11px] font-semibold shadow-sm z-0"
                         x-text="'+' + (activeUsers.length - 3)"></div>
                </div>



                <a href="{{ route('documents.export.pdf', $document) }}" 
                   class="flex items-center gap-2 px-3.5 py-1.5 text-[13px] font-semibold text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 hover:border-gray-300 hover:text-gray-900 transition-all shadow-[0_1px_2px_rgba(0,0,0,0.05)] active:scale-[0.98]">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-blue-500"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    Export PDF
                </a>

                <!-- Collaborator Button (Primary) -->
                @if($userRole === 'owner')
                <button @click="$dispatch('open-share-modal')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-1.5 rounded-lg text-[13px] font-semibold flex items-center gap-2 transition-all shadow-sm shadow-blue-500/20 active:scale-95 ml-1 border border-blue-600">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6"/><path d="M22 11h-6"/></svg>
                    Invite
                </button>
                @endif

                <!-- User Avatar -->
                <div class="w-9 h-9 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 text-[13px] font-bold shrink-0 ml-2 shadow-sm border border-blue-200" title="{{ auth()->user()->name }}">
                    {{ auth()->user()->initials }}
                </div>
            </div>
        </header>

        {{-- ════════════════════════════════════════════
             MAIN SPLIT LAYOUT
        ════════════════════════════════════════════ --}}
        <div class="flex-1 flex overflow-hidden">
            
            {{-- ── LEFT PANE (Toolbar & Editor) ── --}}
            <div class="flex-1 flex flex-col min-w-0">
                
                {{-- ── Toolbar (SaaS Style) ── --}}
                <div x-show="role !== 'viewer'" class="bg-white px-6 h-[52px] border-b border-gray-200 flex items-center shrink-0 z-40 shadow-sm relative">
                    <div class="flex items-center gap-3 overflow-x-auto hide-scrollbar w-full">

                        {{-- Undo / Redo --}}
                        <div class="s-tgroup">
                            <button type="button" @click="undo()" tabindex="-1" class="s-tbtn" title="Undo (Ctrl+Z)">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg>
                            </button>
                            <button type="button" @click="redo()" tabindex="-1" class="s-tbtn" title="Redo (Ctrl+Y)">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>
                            </button>
                        </div>

                        {{-- Formatting --}}
                        <div class="s-tgroup">
                            <button type="button" @click="toggleBold()"      tabindex="-1" :class="isActive.bold      ? 's-tbtn active' : 's-tbtn'" title="Bold (Ctrl+B)">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 4h8a4 4 0 0 1 4 4 4 4 0 0 1-4 4H6z"/><path d="M6 12h9a4 4 0 0 1 4 4 4 4 0 0 1-4 4H6z"/></svg>
                            </button>
                            <button type="button" @click="toggleItalic()"    tabindex="-1" :class="isActive.italic    ? 's-tbtn active' : 's-tbtn'" title="Italic (Ctrl+I)">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="4" x2="10" y2="4"/><line x1="14" y1="20" x2="5" y2="20"/><line x1="15" y1="4" x2="9" y2="20"/></svg>
                            </button>
                            <button type="button" @click="toggleUnderline()" tabindex="-1" :class="isActive.underline ? 's-tbtn active' : 's-tbtn'" title="Underline (Ctrl+U)">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3v7a6 6 0 0 0 6 6 6 6 0 0 0 6-6V3"/><line x1="4" y1="21" x2="20" y2="21"/></svg>
                            </button>
                            <button type="button" @click="toggleStrike()"    tabindex="-1" :class="isActive.strike    ? 's-tbtn active' : 's-tbtn'" title="Strikethrough">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M16 4H9a3 3 0 0 0-2.83 4"/><path d="M14 12a4 4 0 0 1 0 8H6"/><line x1="4" y1="12" x2="20" y2="12"/></svg>
                            </button>
                        </div>

                        {{-- Alignments / Headings --}}
                        <div class="s-tgroup">
                            <button type="button" @click="toggleH1()" tabindex="-1" :class="isActive.h1 ? 's-tbtn active' : 's-tbtn'" title="Heading 1"><span class="font-bold text-[13px]">H1</span></button>
                            <button type="button" @click="toggleH2()" tabindex="-1" :class="isActive.h2 ? 's-tbtn active' : 's-tbtn'" title="Heading 2"><span class="font-bold text-[13px]">H2</span></button>
                            <button type="button" @click="toggleH3()" tabindex="-1" :class="isActive.h3 ? 's-tbtn active' : 's-tbtn'" title="Heading 3"><span class="font-bold text-[13px]">H3</span></button>
                        </div>

                        {{-- Lists --}}
                        <div class="s-tgroup">
                            <button type="button" @click="toggleBulletList()"  tabindex="-1" :class="isActive.bulletList  ? 's-tbtn active' : 's-tbtn'" title="Bulleted list">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
                            </button>
                            <button type="button" @click="toggleOrderedList()" tabindex="-1" :class="isActive.orderedList ? 's-tbtn active' : 's-tbtn'" title="Numbered list">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="10" y1="6" x2="21" y2="6"/><line x1="10" y1="12" x2="21" y2="12"/><line x1="10" y1="18" x2="21" y2="18"/><path d="M4 6h1v4"/><path d="M4 10h2"/><path d="M6 18H4c0-1 2-2 2-3s-1-1.5-2-1"/></svg>
                            </button>
                        </div>
                        
                        <div class="s-tgroup">
                            <button type="button" @click="toggleBlockquote()" tabindex="-1" :class="isActive.blockquote ? 's-tbtn active' : 's-tbtn'" title="Blockquote">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21c3 0 7-1 7-8V5c0-1.25-.756-2.017-2-2H4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .008-1 1.031V20c0 1 0 1 1 1z"/><path d="M15 21c3 0 7-1 7-8V5c0-1.25-.757-2.017-2-2h-4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2h.75c0 2.25.25 4-2.75 4v3c0 1 0 1 1 1z"/></svg>
                            </button>
                            <button type="button" @click="toggleCodeBlock()" tabindex="-1" :class="isActive.codeBlock ? 's-tbtn active' : 's-tbtn'" title="Code Block">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
                            </button>
                            <button type="button" @click="setHorizontalRule()" tabindex="-1" class="s-tbtn" title="Horizontal line">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/></svg>
                            </button>
                            <button type="button" @click="clearFormat()" tabindex="-1" class="s-tbtn hover:text-red-600 hover:bg-red-50" title="Clear formatting">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- ── Viewer Banner ── --}}
                <div x-show="role === 'viewer'" x-cloak
                     class="bg-amber-50 py-2.5 px-4 flex items-center justify-center gap-2 text-[13px] font-medium text-amber-800 z-40 border-b border-amber-200">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                    </svg>
                    View only mode — You do not have permission to edit this document.
                </div>

                {{-- ── Canvas Area ── --}}
                <main class="flex-1 overflow-y-auto flex justify-center py-8 relative">
                    
                    <div class="relative w-full max-w-[850px] mx-6">
                        {{-- Typing indicator --}}
                        <div x-show="typingUser" x-transition.opacity x-cloak
                             class="absolute -top-6 left-2 z-10 text-gray-500 text-[12px] font-medium flex items-center gap-2 bg-white/80 backdrop-blur-sm px-2 py-1 rounded-md border border-gray-100 shadow-sm">
                            <span class="flex gap-1 items-center">
                                <span class="animate-bounce w-1.5 h-1.5 bg-blue-500 rounded-full inline-block" style="animation-delay:0ms"></span>
                                <span class="animate-bounce w-1.5 h-1.5 bg-blue-500 rounded-full inline-block" style="animation-delay:150ms"></span>
                                <span class="animate-bounce w-1.5 h-1.5 bg-blue-500 rounded-full inline-block" style="animation-delay:300ms"></span>
                            </span>
                            <span x-text="typingUser + ' is typing...'"></span>
                        </div>

                        {{-- TipTap Editor Area --}}
                        <div x-ref="editorElement"
                             class="editor-paper-padding saas-paper"
                             :style="role==='viewer' ? 'cursor:default;' : 'cursor:text;'">
                        </div>
                    </div>
                </main>
            </div>

            {{-- ── RIGHT PANE (Sidebar) ── --}}
            <div x-data="sidebarPanel({
                    versionsUrl: '{{ route('documents.versions.index', $document) }}',
                    saveVersionUrl: '{{ route('documents.versions.store', $document) }}',
                    restoreBaseUrl: '{{ url('/documents/' . $document->ulid . '/versions') }}',
                    csrfToken: '{{ csrf_token() }}',
                    canEdit: {{ $userRole !== 'viewer' ? 'true' : 'false' }}
                 })" x-init="loadVersions()" 
                 class="w-[320px] border-l border-gray-200 bg-white flex flex-col shrink-0 shadow-[-4px_0_15px_-3px_rgba(0,0,0,0.02)] z-30">
                
                {{-- Modern Segmented Control Tabs --}}
                <div class="p-4 border-b border-gray-100">
                    <div class="flex p-1 bg-gray-100/80 rounded-xl">
                        <button @click="tab='users'"
                                :class="tab==='users' ? 'bg-white shadow-sm text-gray-900 font-semibold' : 'text-gray-500 hover:text-gray-700 font-medium'"
                                class="flex-1 py-1.5 text-[13px] rounded-lg transition-all outline-none">
                            Online
                        </button>

                        <button @click="tab='versions'; loadVersions()"
                                :class="tab==='versions' ? 'bg-white shadow-sm text-gray-900 font-semibold' : 'text-gray-500 hover:text-gray-700 font-medium'"
                                class="flex-1 py-1.5 text-[13px] rounded-lg transition-all outline-none">
                            Versi
                        </button>
                    </div>
                </div>

                {{-- Tab: Online --}}
                <div x-show="tab==='users'" class="flex-1 overflow-y-auto p-4 bg-gray-50/30">

                    <div class="flex items-center justify-between mb-3 px-1">
                        <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">
                            Active Collaborators
                        </p>
                        <span class="bg-green-100 text-green-700 text-[10px] font-bold px-2 py-0.5 rounded-full" x-text="(activeUsers.length + 1) + ' Online'"></span>
                    </div>

                    {{-- Current user Card --}}
                    <div class="bg-white border border-gray-200 rounded-xl p-3 mb-3 shadow-sm flex items-center gap-3">
                        <div class="relative shrink-0">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-100 to-indigo-100 flex items-center justify-center text-blue-700 text-[14px] font-bold border border-blue-200">
                                {{ auth()->user()->initials }}
                            </div>
                            <span class="absolute bottom-0 right-0 w-3 h-3 rounded-full bg-green-500 border-2 border-white"></span>
                        </div>
                        <div class="leading-tight flex-1 min-w-0">
                            <p class="text-[14px] font-semibold text-gray-900 mb-0.5 truncate">{{ auth()->user()->name }} <span class="text-gray-400 font-medium text-[12px]">(You)</span></p>
                            <p class="text-[12px] text-green-600 font-medium flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span> Editing
                            </p>
                        </div>
                    </div>

                    {{-- Other users Cards --}}
                    <template x-for="user in activeUsers" :key="user.id">
                        <div class="bg-white border border-gray-200 rounded-xl p-3 mb-3 shadow-sm flex items-center gap-3 transition-all hover:border-indigo-200">
                            <div class="relative shrink-0">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-500 flex items-center justify-center text-white text-[14px] font-bold shadow-inner"
                                     x-text="user.name.charAt(0).toUpperCase() + user.name.charAt(1).toLowerCase()"></div>
                                <span class="absolute bottom-0 right-0 w-3 h-3 rounded-full bg-green-500 border-2 border-white"></span>
                            </div>
                            <div class="leading-tight flex-1 min-w-0">
                                <p class="text-[14px] font-semibold text-gray-900 mb-0.5 truncate" x-text="user.name"></p>
                                <p class="text-[12px] text-gray-500 font-medium flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Active
                                </p>
                            </div>
                        </div>
                    </template>

                    <div class="mt-8 px-1">
                        <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-3">
                            Document Owner
                        </p>
                        <div class="flex items-center gap-3 p-3 bg-white border border-gray-100 rounded-xl shadow-sm">
                            <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 text-[14px] font-bold shrink-0 border border-gray-200">
                                {{ $document->owner->initials }}
                            </div>
                            <div class="leading-tight flex-1 min-w-0">
                                <p class="text-[14px] font-semibold text-gray-900 mb-0.5 truncate">{{ $document->owner->name }}</p>
                                <p class="text-[12px] text-gray-500">Owner</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tab: Aktivitas / Riwayat Versi --}}
                <div x-show="tab==='versions'" class="flex-1 overflow-y-auto p-4 bg-gray-50/30" x-cloak>
                    
                    <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-4 px-1">
                        Version History
                    </p>

                    <template x-if="canEdit">
                        <div class="mb-6">
                            <button @click="showSaveForm = !showSaveForm"
                                    class="w-full py-2 bg-white border border-gray-200 hover:bg-gray-50 hover:border-gray-300 text-gray-800 rounded-xl text-[13px] font-semibold flex items-center justify-center gap-2 transition-all shadow-sm">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-blue-500"><path d="M12 5v14M5 12h14"/></svg>
                                Save current version
                            </button>

                            <div x-show="showSaveForm" x-transition x-cloak class="mt-3 bg-white border border-blue-100 rounded-xl p-3 shadow-md shadow-blue-500/5 relative overflow-hidden">
                                <div class="absolute top-0 left-0 w-1 h-full bg-blue-500"></div>
                                <input type="text" x-model="versionName" placeholder="Version name"
                                       class="w-full bg-gray-50 border border-gray-200 rounded-lg py-1.5 px-3 mb-2 text-[13px] focus:outline-none focus:bg-white focus:border-blue-400 focus:ring-1 focus:ring-blue-400 transition-all">
                                <textarea x-model="versionDesc" placeholder="Description (optional)" rows="2"
                                          class="w-full bg-gray-50 border border-gray-200 rounded-lg py-1.5 px-3 mb-3 text-[13px] resize-none focus:outline-none focus:bg-white focus:border-blue-400 focus:ring-1 focus:ring-blue-400 transition-all"></textarea>
                                <div class="flex justify-end gap-2">
                                    <button @click="showSaveForm=false;versionName='';versionDesc=''"
                                            class="text-gray-500 hover:text-gray-800 text-[12px] font-semibold px-3 py-1.5 rounded-lg hover:bg-gray-100 transition-colors">
                                        Cancel
                                    </button>
                                    <button @click="saveVersion()"
                                            :disabled="!versionName.trim() || savingVersion"
                                            class="bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-[12px] font-semibold px-4 py-1.5 disabled:opacity-50 shadow-sm transition-colors">
                                        <span x-show="!savingVersion">Save</span>
                                        <span x-show="savingVersion" class="flex items-center gap-1.5">
                                            <svg class="animate-spin w-3 h-3 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg> Saving
                                        </span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </template>

                    <div x-show="loadingVersions" class="flex justify-center py-6">
                        <svg class="animate-spin text-blue-500" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg>
                    </div>

                    <div x-show="!loadingVersions" class="relative">
                        <!-- Timeline line -->
                        <div class="absolute left-4 top-2 bottom-2 w-px bg-gray-200 -z-10"></div>
                        
                        <div class="flex flex-col gap-4">
                            <template x-for="ver in versions" :key="ver.id">
                                <div class="flex items-start gap-3 group relative px-1">
                                    <div class="w-6 h-6 rounded-full bg-blue-100 border-4 border-white flex items-center justify-center text-blue-700 text-[10px] font-bold shrink-0 shadow-sm" x-text="ver.created_by.charAt(0).toUpperCase()"></div>
                                    <div class="leading-tight min-w-0 bg-white border border-gray-100 p-2.5 rounded-xl shadow-sm w-full group-hover:border-blue-200 group-hover:shadow-md transition-all">
                                        <p class="text-[13px] font-bold text-gray-900 mb-0.5 truncate" x-text="ver.name"></p>
                                        <p class="text-[11px] text-gray-500 font-medium mb-1 truncate" x-text="ver.time_ago + ' by ' + ver.created_by"></p>
                                        <template x-if="canEdit">
                                            <button @click="restoreVersion(ver)"
                                                    class="text-[11px] font-semibold text-blue-600 hover:text-blue-800 opacity-0 group-hover:opacity-100 transition-opacity mt-1">
                                                Restore this version
                                            </button>
                                        </template>
                                    </div>
                                </div>
                            </template>

                            <div x-show="versions.length === 0 && !loadingVersions" class="text-center py-8">
                                <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-gray-400"><path d="M12 5v14M5 12h14"/></svg>
                                </div>
                                <p class="text-[13px] font-medium text-gray-900">No versions saved yet</p>
                                <p class="text-[12px] text-gray-500 mt-1">Save a version to track changes.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>{{-- end root Alpine --}}

    {{-- Join/Leave Toasts --}}
    <div class="fixed bottom-6 right-6 z-50 flex flex-col gap-3 pointer-events-none">
        <template x-for="msg in joinLeaveMessages" :key="msg.id">
            <div class="bg-gray-900 text-white text-[13px] font-medium px-4 py-3 rounded-xl shadow-xl flex items-center justify-between min-w-[220px]"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-8 scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95">
                <span x-text="msg.text" class="flex items-center gap-2">
                    <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                </span>
            </div>
        </template>
    </div>

    {{-- ── Share Modal (SaaS Style) ──────────────────────────────────────────────────────── --}}
    @if($userRole === 'owner')
    <div x-data="shareModal({
            shareIndexUrl: '{{ route('documents.share.index', $document) }}',
            shareStoreUrl: '{{ route('documents.share.store', $document) }}',
            shareUpdateUrl: '{{ url('/documents/' . $document->ulid . '/share') }}',
            csrfToken: '{{ csrf_token() }}',
            documentUrl: '{{ route('documents.show', $document) }}'
         })"
         @open-share-modal.window="open()"
         x-cloak>

        <div x-show="isOpen"
             x-transition.opacity
             @click="close()"
             class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm z-[60]"></div>

        <div x-show="isOpen"
             x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100 scale-100 translate-y-0"
             x-transition:leave-end="opacity-0 scale-95 translate-y-4"
             class="fixed inset-0 z-[70] flex items-center justify-center p-4 pointer-events-none">

            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-[500px] pointer-events-auto flex flex-col overflow-hidden border border-gray-100" @click.stop>

                <!-- Header -->
                <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between bg-white">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
                        </div>
                        <div>
                            <h2 class="text-[18px] font-bold text-gray-900 leading-tight">Share Document</h2>
                            <p class="text-[13px] text-gray-500 font-medium">Invite team members to collaborate</p>
                        </div>
                    </div>
                    <button @click="close()" class="p-2 rounded-xl text-gray-400 hover:bg-gray-100 hover:text-gray-600 transition-colors focus:outline-none">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    </button>
                </div>

                <!-- Add people -->
                <div class="px-6 py-5 bg-gray-50/50">
                    <form @submit.prevent="invite()" class="flex flex-col gap-3">
                        <div class="flex gap-2 relative">
                            <div class="relative flex-1">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-gray-400"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                                </div>
                                <input type="email" x-model="inviteEmail" placeholder="Email address" :disabled="inviting"
                                       class="w-full pl-10 pr-3 py-2.5 bg-white border border-gray-200 rounded-xl text-[14px] focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition-all shadow-sm">
                            </div>
                            
                            <select x-model="inviteRole" :disabled="inviting" class="w-[110px] bg-white border border-gray-200 rounded-xl px-3 py-2.5 text-[13px] font-medium text-gray-700 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition-all shadow-sm cursor-pointer appearance-none">
                                <option value="editor">Editor</option>
                                <option value="viewer">Viewer</option>
                            </select>
                        </div>
                        <button type="submit" :disabled="inviting || !inviteEmail.trim()" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2.5 rounded-xl text-[14px] font-semibold disabled:opacity-50 transition-all shadow-sm shadow-blue-500/20 active:scale-[0.98] flex items-center justify-center gap-2">
                            <span x-show="!inviting">Send Invite</span>
                            <span x-show="inviting" class="spinner border-[#ffffff50] border-t-white w-4 h-4"></span>
                        </button>
                    </form>
                    <div x-show="feedbackMessage" x-transition.opacity
                         :class="feedbackType==='error' ? 'text-red-500 bg-red-50' : 'text-green-600 bg-green-50'"
                         class="mt-3 text-[13px] font-semibold p-2 rounded-lg text-center"
                         x-text="feedbackMessage"></div>
                </div>

                <!-- List -->
                <div class="px-6 py-4 flex-1 overflow-y-auto max-h-[300px]">
                    <p class="text-[12px] font-bold text-gray-500 uppercase tracking-wider mb-4">People with access</p>
                    <div x-show="loading" class="flex justify-center py-6">
                        <svg class="animate-spin text-blue-500" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg>
                    </div>
                    <div x-show="!loading" class="flex flex-col gap-4">
                        <template x-for="member in members" :key="member.id">
                            <div class="flex items-center gap-4 group">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-100 to-blue-100 border border-blue-200 flex items-center justify-center text-blue-700 text-[14px] font-bold shrink-0" x-text="member.initials"></div>
                                <div class="flex-1 min-w-0 leading-tight">
                                    <p class="text-[14px] font-semibold text-gray-900 mb-0.5 truncate">
                                        <span x-text="member.name"></span>
                                        <span x-show="member.is_owner" class="text-[12px] font-medium text-gray-400 ml-1">(you)</span>
                                    </p>
                                    <p class="text-[13px] text-gray-500 truncate" x-text="member.email"></p>
                                </div>
                                <div class="shrink-0 flex items-center">
                                    <template x-if="member.is_owner">
                                        <span class="text-[12px] font-semibold text-gray-500 bg-gray-100 px-2.5 py-1 rounded-lg">Owner</span>
                                    </template>
                                    <template x-if="!member.is_owner">
                                        <div class="flex items-center gap-1">
                                            <select :value="member.role" @change="updateRole(member,$event.target.value)" class="text-[13px] font-medium text-gray-600 bg-transparent border border-transparent hover:border-gray-200 hover:bg-gray-50 rounded-lg py-1 pl-2 pr-1 cursor-pointer outline-none transition-colors">
                                                <option value="editor">Editor</option>
                                                <option value="viewer">Viewer</option>
                                            </select>
                                            <button @click="removeMember(member)" title="Remove access" class="text-gray-400 hover:text-red-500 p-1.5 rounded-lg hover:bg-red-50 opacity-0 group-hover:opacity-100 transition-all focus:outline-none">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                            </button>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
                
                <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 flex items-center justify-between rounded-b-2xl">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-gray-200/50 flex items-center justify-center">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-gray-600"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
                        </div>
                        <div>
                            <p class="text-[13px] font-semibold text-gray-900 leading-tight">General access</p>
                            <p class="text-[12px] text-gray-500">Restricted (Invite only)</p>
                        </div>
                    </div>
                    <button @click="copyLink()" class="text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 hover:border-gray-300 px-4 py-2 rounded-xl text-[13px] font-semibold transition-all shadow-sm">
                        <span x-text="linkCopied ? 'Copied!' : 'Copy link'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif

</x-app-layout>
