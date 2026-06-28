import "./bootstrap";

import Alpine from "alpinejs";
import { Editor, Extension } from "@tiptap/core";
import { Plugin, PluginKey } from "prosemirror-state";
import { Decoration, DecorationSet } from "prosemirror-view";
import StarterKit from "@tiptap/starter-kit";
import Underline from "@tiptap/extension-underline";

// Helper to generate consistent color based on string (e.g. user ID)
const getCursorColor = (str) => {
    let hash = 0;
    for (let i = 0; i < str.length; i++) {
        hash = str.charCodeAt(i) + ((hash << 5) - hash);
    }
    const hue = Math.abs(hash % 360);
    return `hsl(${hue}, 75%, 45%)`; // Distinct colors
};

// ProseMirror Plugin Key for our cursors
const RemoteCursorKey = new PluginKey("remoteCursor");

// Custom TipTap Extension for Live Cursors & Selection
const RemoteCursors = Extension.create({
    name: "remoteCursors",

    addOptions() {
        return {
            cursors: [],
        };
    },

    addProseMirrorPlugins() {
        return [
            new Plugin({
                key: RemoteCursorKey,
                state: {
                    init() {
                        return DecorationSet.empty;
                    },
                    apply: (tr, oldSet) => {
                        const newCursors = tr.getMeta(RemoteCursorKey);
                        if (newCursors !== undefined) {
                            this.options.cursors = newCursors;
                        }

                        const cursors = this.options.cursors;
                        let decorations = [];

                        cursors.forEach((cursor) => {
                            // Render Selection Highlight (if text is selected)
                            if (cursor.from !== cursor.to) {
                                decorations.push(
                                    Decoration.inline(cursor.from, cursor.to, {
                                        style: `background-color: ${cursor.color}26;`, // 15% opacity hex
                                    }),
                                );
                            }

                            // Render Cursor Caret
                            const cursorWidget = document.createElement("span");
                            cursorWidget.classList.add("remote-cursor");
                            cursorWidget.style.borderColor = cursor.color;

                            const label = document.createElement("span");
                            label.classList.add("remote-cursor-label");
                            label.style.backgroundColor = cursor.color;
                            label.innerText = cursor.name;

                            cursorWidget.appendChild(label);

                            decorations.push(
                                Decoration.widget(cursor.to, cursorWidget, {
                                    side: 1,
                                }),
                            );
                        });

                        return DecorationSet.create(tr.doc, decorations);
                    },
                },
                props: {
                    decorations(state) {
                        return this.getState(state);
                    },
                },
            }),
        ];
    },

    addCommands() {
        return {
            updateRemoteCursors:
                (cursors) =>
                ({ tr, dispatch }) => {
                    if (dispatch) {
                        tr.setMeta(RemoteCursorKey, cursors);
                    }
                    return true;
                },
        };
    },
});

window.Alpine = Alpine;

document.addEventListener("alpine:init", () => {
    Alpine.data(
        "documentEditor",
        ({
            documentId,
            currentUserId,
            currentUserName,
            initialContent,
            updateUrl,
            csrfToken,
            role,
        }) => {
            // Keep editor instance OUTSIDE of Alpine's reactive proxy system
            let editorInstance = null;

            return {
                content: initialContent,
                role: role || "viewer", // 'owner' | 'editor' | 'viewer'
                saveStatus: "saved", // 'saved', 'saving', 'error'
                connectionStatus: "Connecting...", // 'Connecting...', 'Connected', 'Offline'
                activeUsers: [], // List of users currently viewing
                joinLeaveMessages: [], // array of { id, text, time }
                typingUser: null,
                typingTimeout: null,
                remoteUpdate: false,

                // Cursors
                cursorThrottleTimeout: null,
                remoteCursorsList: {}, // map of userId -> cursor object

                lastSaved: new Date(),
                wordCount: 0,
                charCount: 0,
                saveTimeout: null,

                // Reactive properties for toolbar buttons
                isActive: {
                    bold: false,
                    italic: false,
                    underline: false,
                    strike: false,
                    h1: false,
                    h2: false,
                    h3: false,
                    bulletList: false,
                    orderedList: false,
                    blockquote: false,
                    codeBlock: false,
                },

                init() {
                    const isViewer = this.role === "viewer";

                    editorInstance = new Editor({
                        element: this.$refs.editorElement,
                        extensions: [StarterKit, Underline, RemoteCursors],
                        content: this.content,
                        editable: !isViewer, // ← viewers get read-only editor
                        editorProps: {
                            attributes: {
                                class: "ProseMirror focus:outline-none min-h-[1100px] outline-none",
                            },
                        },
                        onUpdate: () => {
                            this.content = editorInstance.getHTML();
                            this.updateCounts();
                            this.updateActiveStates();

                            // If the update came from another user, do NOT autosave and do NOT whisper
                            if (this.remoteUpdate) return;
                            // Viewers should never trigger autosave
                            if (isViewer) return;

                            if (window.Echo) {
                                const channel = window.Echo.join(
                                    "document." + documentId,
                                );

                                // Whisper typing indicator
                                channel.whisper("typing", {
                                    name: currentUserName,
                                });

                                // Whisper konten langsung — pengguna lain langsung lihat setiap ketukan
                                channel.whisper("content", {
                                    user_id: currentUserId,
                                    content: this.content,
                                });
                            }

                            this.triggerAutoSave();
                        },
                        onSelectionUpdate: ({ editor }) => {
                            this.updateActiveStates();

                            if (isViewer) return; // viewers don't send cursor updates

                            // Send cursor update
                            if (window.Echo) {
                                if (this.cursorThrottleTimeout) return;

                                this.cursorThrottleTimeout = setTimeout(() => {
                                    const { from, to } = editor.state.selection;
                                    window.Echo.join(
                                        "document." + documentId,
                                    ).whisper("cursor", {
                                        user_id: currentUserId,
                                        user_name: currentUserName,
                                        from: from,
                                        to: to,
                                        color: getCursorColor(
                                            String(currentUserId),
                                        ),
                                    });
                                    this.cursorThrottleTimeout = null;
                                }, 150);
                            }
                        },
                        onTransaction: () => {
                            this.updateActiveStates();
                        },
                    });

                    this.updateCounts();
                    this.updateActiveStates();
                    this.setupRealtime();

                    // Clean up when Alpine component is destroyed
                    this.$cleanup(() => {
                        if (editorInstance) {
                            editorInstance.destroy();
                        }
                        if (window.Echo) {
                            window.Echo.leave("document." + documentId);
                        }
                    });
                },

                setupRealtime() {
                    if (!window.Echo) return;

                    const addJoinMessage = (text) => {
                        const id = Date.now();
                        this.joinLeaveMessages.push({ id, text });
                        setTimeout(() => {
                            this.joinLeaveMessages =
                                this.joinLeaveMessages.filter(
                                    (m) => m.id !== id,
                                );
                        }, 2000);
                    };

                    window.Echo.join("document." + documentId)
                        .here((users) => {
                            this.connectionStatus = "Connected";
                            // Add everyone except current user
                            this.activeUsers = users.filter(
                                (u) =>
                                    u.id !== String(currentUserId) &&
                                    u.id !== Number(currentUserId),
                            );
                        })
                        .joining((user) => {
                            if (
                                !this.activeUsers.find((u) => u.id === user.id)
                            ) {
                                this.activeUsers.push(user);
                                addJoinMessage(`${user.name} joined`);
                            }
                        })
                        .leaving((user) => {
                            this.activeUsers = this.activeUsers.filter(
                                (u) => u.id !== user.id,
                            );
                            addJoinMessage(`${user.name} left`);

                            // Remove their cursor
                            delete this.remoteCursorsList[user.id];
                            this.updateEditorCursors();
                        })
                        .error((error) => {
                            this.connectionStatus = "Offline";
                            console.error(
                                "Error joining presence channel:",
                                error,
                            );
                        })
                        .listen(".MemberAccessRevoked", (e) => {
                            if (String(e.userId) === String(currentUserId)) {
                                alert("Akses Anda ke dokumen ini telah dicabut oleh pemilik dokumen.");
                                window.location.href = "/dashboard";
                            } else {
                                // Hapus user tersebut secara paksa dari daftar online dan hapus kursornya
                                this.activeUsers = this.activeUsers.filter(u => String(u.id) !== String(e.userId));
                                delete this.remoteCursorsList[e.userId];
                                this.updateEditorCursors();
                            }
                        })
                        .listen("DocumentUpdated", (e) => {
                            // Check if it's from someone else
                            if (
                                String(e.updated_by) !== String(currentUserId)
                            ) {
                                // Prevent autosave loop
                                this.remoteUpdate = true;

                                // Simpan posisi kursor lokal
                                const selection = editorInstance.state.selection;

                                // Emit false prevents trigger of onUpdate immediately
                                editorInstance.commands.setContent(
                                    e.content,
                                    false,
                                );
                                
                                // Kembalikan posisi kursor lokal
                                try {
                                    editorInstance.commands.setTextSelection({
                                        from: selection.from,
                                        to: selection.to
                                    });
                                } catch (err) {}

                                this.content = e.content;
                                this.updateCounts();

                                // Re-enable autosave
                                this.remoteUpdate = false;

                                // Status visually synced
                                this.saveStatus = "saved";
                            }
                        })
                        .listenForWhisper("typing", (e) => {
                            this.typingUser = e.name;
                            clearTimeout(this.typingTimeout);
                            this.typingTimeout = setTimeout(() => {
                                this.typingUser = null;
                            }, 1500);
                        })
                        .listenForWhisper("cursor", (e) => {
                            if (String(e.user_id) === String(currentUserId))
                                return;

                            this.remoteCursorsList[e.user_id] = {
                                name: e.user_name,
                                color: e.color,
                                from: e.from,
                                to: e.to,
                            };

                            this.updateEditorCursors();
                        })
                        .listenForWhisper("content", (e) => {
                            // Abaikan kalau whisper dari diri sendiri
                            if (String(e.user_id) === String(currentUserId))
                                return;

                            // Set flag agar onUpdate tidak trigger autosave/whisper lagi
                            this.remoteUpdate = true;
                            
                            // Simpan posisi kursor lokal
                            const selection = editorInstance.state.selection;
                            
                            editorInstance.commands.setContent(
                                e.content,
                                false,
                            );
                            
                            // Kembalikan posisi kursor lokal
                            try {
                                editorInstance.commands.setTextSelection({
                                    from: selection.from,
                                    to: selection.to
                                });
                            } catch (err) {}
                            
                            this.content = e.content;
                            this.updateCounts();
                            this.remoteUpdate = false;
                        });
                },

                updateEditorCursors() {
                    if (!editorInstance || !editorInstance.view) return;
                    const cursorsArray = Object.values(this.remoteCursorsList);
                    // Gunakan editorInstance.view.dispatch langsung agar transaksi meta terjamin terkirim (TipTap command bisa mengabaikan transaksi kosong)
                    const tr = editorInstance.state.tr.setMeta(RemoteCursorKey, cursorsArray);
                    editorInstance.view.dispatch(tr);
                },

                updateCounts() {
                    if (!editorInstance) return;
                    const text = editorInstance.getText();
                    this.charCount = text.length;
                    this.wordCount = text.trim()
                        ? text.trim().split(/\s+/).length
                        : 0;
                },

                updateActiveStates() {
                    if (!editorInstance) return;
                    this.isActive = {
                        bold: editorInstance.isActive("bold"),
                        italic: editorInstance.isActive("italic"),
                        underline: editorInstance.isActive("underline"),
                        strike: editorInstance.isActive("strike"),
                        h1: editorInstance.isActive("heading", { level: 1 }),
                        h2: editorInstance.isActive("heading", { level: 2 }),
                        h3: editorInstance.isActive("heading", { level: 3 }),
                        bulletList: editorInstance.isActive("bulletList"),
                        orderedList: editorInstance.isActive("orderedList"),
                        blockquote: editorInstance.isActive("blockquote"),
                        codeBlock: editorInstance.isActive("codeBlock"),
                    };
                },

                triggerAutoSave() {
                    this.saveStatus = "saving";
                    clearTimeout(this.saveTimeout);

                    this.saveTimeout = setTimeout(() => {
                        this.saveDocument();
                    }, 2000);
                },

                async saveDocument() {
                    this.saveStatus = "saving";
                    try {
                        const response = await fetch(updateUrl, {
                            method: "PATCH",
                            headers: {
                                "Content-Type": "application/json",
                                "X-CSRF-TOKEN": csrfToken,
                                Accept: "application/json",
                            },
                            body: JSON.stringify({
                                content: this.content,
                            }),
                        });

                        if (response.ok) {
                            this.saveStatus = "saved";
                            this.lastSaved = new Date();
                        } else if (response.status === 403) {
                            // Viewer trying to save — silently ignore, editor is already read-only
                            this.saveStatus = "readonly";
                        } else {
                            this.saveStatus = "error";
                        }
                    } catch (error) {
                        this.saveStatus = "error";
                    }
                },

                // --- Toolbar Actions ---
                // Using editorInstance to bypass Alpine Proxies completely
                undo() {
                    editorInstance.chain().focus().undo().run();
                },
                redo() {
                    editorInstance.chain().focus().redo().run();
                },
                toggleBold() {
                    editorInstance.chain().focus().toggleBold().run();
                },
                toggleItalic() {
                    editorInstance.chain().focus().toggleItalic().run();
                },
                toggleUnderline() {
                    editorInstance.chain().focus().toggleUnderline().run();
                },
                toggleStrike() {
                    editorInstance.chain().focus().toggleStrike().run();
                },
                toggleH1() {
                    editorInstance
                        .chain()
                        .focus()
                        .toggleHeading({ level: 1 })
                        .run();
                },
                toggleH2() {
                    editorInstance
                        .chain()
                        .focus()
                        .toggleHeading({ level: 2 })
                        .run();
                },
                toggleH3() {
                    editorInstance
                        .chain()
                        .focus()
                        .toggleHeading({ level: 3 })
                        .run();
                },
                toggleBulletList() {
                    editorInstance.chain().focus().toggleBulletList().run();
                },
                toggleOrderedList() {
                    editorInstance.chain().focus().toggleOrderedList().run();
                },
                toggleBlockquote() {
                    editorInstance.chain().focus().toggleBlockquote().run();
                },
                toggleCodeBlock() {
                    editorInstance.chain().focus().toggleCodeBlock().run();
                },
                setHorizontalRule() {
                    editorInstance.chain().focus().setHorizontalRule().run();
                },
                clearFormat() {
                    editorInstance
                        .chain()
                        .focus()
                        .clearNodes()
                        .unsetAllMarks()
                        .run();
                },
            };
        },
    );
    // ── sidebarPanel component (Version History + Online Users) ──────────────
    Alpine.data(
        "sidebarPanel",
        ({
            versionsUrl,
            saveVersionUrl,
            restoreBaseUrl,
            csrfToken,
            canEdit,
        }) => ({
            tab: "users", // 'users' | 'versions'
            versions: [],
            loadingVersions: false,
            showSaveForm: false,
            versionName: "",
            versionDesc: "",
            savingVersion: false,
            canEdit: canEdit,

            async loadVersions() {
                this.loadingVersions = true;
                try {
                    const res = await fetch(versionsUrl, {
                        headers: { Accept: "application/json" },
                    });
                    const data = await res.json();
                    this.versions = data.versions;
                } catch (e) {
                    console.error("Failed to load versions", e);
                } finally {
                    this.loadingVersions = false;
                }
            },

            async saveVersion() {
                if (!this.versionName.trim() || this.savingVersion) return;
                this.savingVersion = true;
                try {
                    const res = await fetch(saveVersionUrl, {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            Accept: "application/json",
                            "X-CSRF-TOKEN": csrfToken,
                        },
                        body: JSON.stringify({
                            name: this.versionName,
                            description: this.versionDesc || null,
                        }),
                    });
                    const data = await res.json();
                    if (data.success) {
                        this.versions.unshift(data.version);
                        this.versionName = "";
                        this.versionDesc = "";
                        this.showSaveForm = false;
                    }
                } catch (e) {
                    console.error("Failed to save version", e);
                } finally {
                    this.savingVersion = false;
                }
            },

            async restoreVersion(ver) {
                if (
                    !confirm(
                        `Pulihkan dokumen ke versi "${ver.name}"? Konten saat ini akan digantikan.`,
                    )
                )
                    return;
                try {
                    const res = await fetch(
                        `${restoreBaseUrl}/${ver.id}/restore`,
                        {
                            method: "POST",
                            headers: {
                                Accept: "application/json",
                                "X-CSRF-TOKEN": csrfToken,
                            },
                        },
                    );
                    const data = await res.json();
                    if (data.success) {
                        // Reload page to get new content
                        window.location.reload();
                    }
                } catch (e) {
                    console.error("Failed to restore version", e);
                }
            },
        }),
    );

    // ── shareModal component ──────────────────────────────────────────────────
    Alpine.data(
        "shareModal",
        ({
            shareIndexUrl,
            shareStoreUrl,
            shareUpdateUrl,
            csrfToken,
            documentUrl,
        }) => ({
            isOpen: false,
            loading: false,
            inviting: false,
            inviteEmail: "",
            inviteRole: "editor",
            members: [],
            feedbackMessage: "",
            feedbackType: "success", // 'success' | 'error'
            linkCopied: false,

            async open() {
                this.isOpen = true;
                this.feedbackMessage = "";
                await this.loadMembers();
            },

            close() {
                this.isOpen = false;
                this.inviteEmail = "";
                this.feedbackMessage = "";
            },

            async loadMembers() {
                this.loading = true;
                try {
                    const res = await fetch(shareIndexUrl, {
                        headers: {
                            Accept: "application/json",
                            "X-CSRF-TOKEN": csrfToken,
                        },
                    });
                    const data = await res.json();
                    this.members = data.members;
                } catch (e) {
                    console.error("Failed to load members", e);
                } finally {
                    this.loading = false;
                }
            },

            async invite() {
                if (!this.inviteEmail.trim()) return;
                this.inviting = true;
                this.feedbackMessage = "";

                try {
                    const res = await fetch(shareStoreUrl, {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            Accept: "application/json",
                            "X-CSRF-TOKEN": csrfToken,
                        },
                        body: JSON.stringify({
                            email: this.inviteEmail,
                            role: this.inviteRole,
                        }),
                    });

                    const data = await res.json();

                    if (data.success) {
                        this.members.push(data.member);
                        this.inviteEmail = "";
                        this.feedbackType = "success";
                        this.feedbackMessage = data.message;
                    } else {
                        this.feedbackType = "error";
                        this.feedbackMessage = data.message;
                    }
                } catch (e) {
                    this.feedbackType = "error";
                    this.feedbackMessage =
                        "Something went wrong. Please try again.";
                } finally {
                    this.inviting = false;
                    // Auto-clear feedback after 4s
                    setTimeout(() => {
                        this.feedbackMessage = "";
                    }, 4000);
                }
            },

            async updateRole(member, newRole) {
                const url = `${shareUpdateUrl}/${member.id}`;
                try {
                    const res = await fetch(url, {
                        method: "PATCH",
                        headers: {
                            "Content-Type": "application/json",
                            Accept: "application/json",
                            "X-CSRF-TOKEN": csrfToken,
                        },
                        body: JSON.stringify({ role: newRole }),
                    });
                    const data = await res.json();
                    if (data.success) {
                        const idx = this.members.findIndex(
                            (m) => m.id === member.id,
                        );
                        if (idx !== -1) this.members[idx].role = newRole;
                    }
                } catch (e) {
                    console.error("Failed to update role", e);
                }
            },

            async removeMember(member) {
                const url = `${shareUpdateUrl}/${member.id}`;
                try {
                    const res = await fetch(url, {
                        method: "DELETE",
                        headers: {
                            Accept: "application/json",
                            "X-CSRF-TOKEN": csrfToken,
                        },
                    });
                    const data = await res.json();
                    if (data.success) {
                        this.members = this.members.filter(
                            (m) => m.id !== member.id,
                        );
                        this.feedbackType = "success";
                        this.feedbackMessage = data.message;
                        setTimeout(() => {
                            this.feedbackMessage = "";
                        }, 3000);
                    }
                } catch (e) {
                    console.error("Failed to remove member", e);
                }
            },

            copyLink() {
                navigator.clipboard.writeText(documentUrl).then(() => {
                    this.linkCopied = true;
                    setTimeout(() => {
                        this.linkCopied = false;
                    }, 2500);
                });
            },
        }),
    );
});

Alpine.start();
