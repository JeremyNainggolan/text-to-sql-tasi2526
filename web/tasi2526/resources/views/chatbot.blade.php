@extends('layouts/app-layout')

@section('content')
    <x-header></x-header>
    
    <style>
        .main-center-content-m-left.center-content {
            flex: 1 !important;
            max-width: 100% !important;
            width: 100% !important;
            margin-right: 0 !important;
            padding-right: 20px !important;
            display: flex !important;
            flex-direction: column !important;
            height: calc(100vh - 85px) !important;
            overflow: hidden !important;
        }

        .question_answer__wrapper__chatbot {
            max-width: 100% !important;
            width: 100% !important;
            flex: 1;
            overflow-y: auto;
            padding: 20px;
        }

        textarea.form-control, 
        input.form-control {
            font-size: 16px !important;
            color: #fff !important;
        }

        #chat-container::-webkit-scrollbar { width: 6px; }
        #chat-container::-webkit-scrollbar-track { background: transparent; }
        #chat-container::-webkit-scrollbar-thumb { background: #333; border-radius: 10px; }

        /* Streaming cursor */
        .streaming-cursor {
            display: inline-block;
            width: 2px;
            height: 14px;
            background: #a6e22e;
            border-radius: 1px;
            margin-left: 2px;
            vertical-align: middle;
            animation: blink 1s infinite;
        }
        @keyframes blink { 0%,100%{opacity:1} 50%{opacity:0} }

        /* KB badge */
        .kb-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-top: 8px;
            padding: 3px 10px;
            border-radius: 99px;
            font-size: 11px;
            font-family: monospace;
            border: 1px solid;
        }
        .kb-badge.saved  { color: #4ade80; background: rgba(74,222,128,0.1); border-color: rgba(74,222,128,0.3); }
        .kb-badge.skipped { color: #fbbf24; background: rgba(251,191,36,0.1); border-color: rgba(251,191,36,0.3); }
        .kb-badge.error  { color: #f87171; background: rgba(248,113,113,0.1); border-color: rgba(248,113,113,0.3); }

        /* Stop button */
        #stop-btn {
            display: none;
            background: rgba(239,68,68,0.8);
            color: #fff;
            border: none;
            border-radius: 8px;
            height: 50px;
            width: 100%;
            font-weight: bold;
            cursor: pointer;
        }
        #stop-btn:hover { background: rgb(239,68,68); }
    </style>

    <div class="dash-board-main-wrapper" style="display: flex; width: 100%;">
        
        <x-sidebar></x-sidebar>
        
        <div class="main-center-content-m-left center-content search-sticky">
            
            <div class="question_answer__wrapper__chatbot" id="chat-container">
                
                <div class="single__question__answer" id="welcome-message">
                    <div class="question_user">
                        <div class="left_user_info">
                            <img src="{{ asset('assets/images/avatar/03.png') }}" alt="User">
                            <div class="question__user">Halo! Apa yang bisa saya bantu hari ini?</div>
                        </div>
                    </div>
                    <div class="answer__area">
                        <div class="thumbnail"><img src="{{ asset('assets/images/avatar/04.png') }}" alt="AI"></div>
                        <div class="answer_main__wrapper">
                            <h4 class="common__title">🤖 Welcome to ChatSQL Assistant</h4>
                            <p class="disc" style="margin-bottom: 15px;">Sistem siap membantu menerjemahkan bahasa natural menjadi kueri SQL. Harap lengkapi data berikut sebelum bertanya:</p>
                            
                            <div style="background: rgba(166, 226, 46, 0.1); border-left: 4px solid #a6e22e; padding: 15px; border-radius: 4px; margin-bottom: 15px;">
                                <ul style="list-style-type: none; padding: 0; margin: 0;">
                                    <li style="margin-bottom: 12px;"><strong style="color: #a6e22e;">1. Schema</strong><br><span style="font-size: 0.9em; color: #ccc;">Contoh: Table person(id, name, age)</span></li>
                                    <li><strong style="color: #a6e22e;">2. Evidence</strong><br><span style="font-size: 0.9em; color: #ccc;">Contoh: Tampilkan yang umurnya di atas 20.</span></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div style="background: #141414; padding: 20px; border-top: 1px solid #2a2a2a; flex-shrink: 0; width: 100%;">
                <form action="#" id="chat-form">
                    
                    <div class="row mb-3">
                        <div class="col-md-6 mb-2 mb-md-0">
                            <textarea id="input-schema" class="form-control" placeholder="1. Schema Database (Wajib)..." required style="background: #1e1e1e; border: 1px solid #333; border-radius: 8px; resize: none; font-family: monospace;" rows="2"></textarea>
                        </div>
                        <div class="col-md-6">
                            <textarea id="input-evidence" class="form-control" placeholder="2. Evidence / Konteks (Wajib)..." required style="background: #1e1e1e; border: 1px solid #333; border-radius: 8px; resize: none;" rows="2"></textarea>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-9 col-md-10">
                            <input type="text" id="user-input" class="form-control" placeholder="3. Tanyakan kueri SQL di sini (Wajib)..." required autocomplete="off" style="background: #1e1e1e; border: 1px solid #a6e22e; height: 50px; border-radius: 8px;">
                        </div>
                        <div class="col-3 col-md-2" style="position: relative;">
                            <button type="submit" id="send-btn" class="btn w-100 d-flex align-items-center justify-content-center" style="background: #a6e22e; color: #141414; height: 50px; border-radius: 8px; font-weight: bold; gap: 8px; white-space: nowrap;">
                                Kirim <i class="fa-solid fa-paper-plane"></i>
                            </button>
                            <button type="button" id="stop-btn">
                                ⏹ Stop
                            </button>
                        </div>
                    </div>
                    
                </form>
            </div>

        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const chatForm        = document.getElementById("chat-form");
            const userInput       = document.getElementById("user-input");
            const schemaInput     = document.getElementById("input-schema");
            const evidenceInput   = document.getElementById("input-evidence");
            const chatContainer   = document.getElementById("chat-container");
            const historyContainer= document.getElementById("chat-history-list");
            const welcomeMessage  = document.getElementById("welcome-message");
            const sendBtn         = document.getElementById("send-btn");
            const stopBtn         = document.getElementById("stop-btn");

            const API_URL = "https://nonutilized-unceremonially-keli.ngrok-free.dev/generate-sql-stream";

            let currentChatId  = null;
            let chatHistories  = JSON.parse(localStorage.getItem('chatSQL_history')) || [];
            let abortController= null;

            // ── Sidebar history ─────────────────────────────────────────
            function renderSidebarHistory() {
                if (!historyContainer) return;
                historyContainer.innerHTML = '';
                chatHistories.forEach(chat => {
                    const item = document.createElement('div');
                    item.className = "history-item";
                    item.innerHTML = `
                        <div style="display:flex;align-items:center;overflow:hidden;width:85%;">
                            <i class="fa-regular fa-message" style="margin-right:10px;color:#a6e22e;min-width:15px;"></i>
                            <span style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;font-size:0.9em;">${chat.title}</span>
                        </div>
                        <i class="fa-solid fa-trash" style="color:#ff4d4f;cursor:pointer;" onclick="deleteChat('${chat.id}', event)"></i>
                    `;
                    item.onclick = (e) => { if (e.target.tagName !== 'I') loadChat(chat.id); };
                    historyContainer.appendChild(item);
                });
            }

            window.deleteChat = function(id, event) {
                event.stopPropagation();
                chatHistories = chatHistories.filter(c => c.id !== id);
                localStorage.setItem('chatSQL_history', JSON.stringify(chatHistories));
                if (currentChatId === id) window.location.reload();
                else renderSidebarHistory();
            };

            // ── History persistence ──────────────────────────────────────
            function saveMessageToHistory(role, content) {
                if (!currentChatId) {
                    currentChatId = Date.now().toString();
                    const title = content.substring(0, 25) + (content.length > 25 ? "..." : "");
                    chatHistories.unshift({ id: currentChatId, title, messages: [] });
                }
                const chat = chatHistories.find(c => c.id === currentChatId);
                if (chat) {
                    chat.messages.push({ role, content });
                    localStorage.setItem('chatSQL_history', JSON.stringify(chatHistories));
                    renderSidebarHistory();
                }
            }

            function loadChat(id) {
                currentChatId = id;
                const chat = chatHistories.find(c => c.id === id);
                if (!chat) return;
                chatContainer.innerHTML = '';
                chat.messages.forEach(msg => {
                    if (msg.role === 'user') {
                        chatContainer.insertAdjacentHTML('beforeend', userBubble(msg.content));
                    } else {
                        chatContainer.insertAdjacentHTML('beforeend', aiBubbleStatic(msg.content));
                    }
                });
                chatContainer.scrollTop = chatContainer.scrollHeight;
            }

            // ── HTML builders ────────────────────────────────────────────
            function userBubble(text) {
                return `
                    <div class="single__question__answer">
                        <div class="question_user">
                            <div class="left_user_info">
                                <img src="{{ asset('assets/images/avatar/03.png') }}" alt="User">
                                <div class="question__user">${escapeHtml(text)}</div>
                            </div>
                        </div>
                    </div>`;
            }

            // Bubble dengan <pre> kosong siap di-stream
            function aiBubbleStreaming(id) {
                return `
                    <div class="single__question__answer" id="${id}">
                        <div class="answer__area" style="display:flex;gap:15px;">
                            <div class="thumbnail"><img src="{{ asset('assets/images/avatar/04.png') }}" alt="AI"></div>
                            <div class="answer_main__wrapper" style="width:100%;">
                                <h4 class="common__title">ChatSQL Assistant</h4>
                                <pre id="${id}-pre" style="background:#1e1e1e;color:#a6e22e;padding:15px;border-radius:8px;width:100%;overflow-x:auto;margin-top:10px;font-family:monospace;white-space:pre-wrap;word-break:break-word;"><code id="${id}-code"></code><span class="streaming-cursor" id="${id}-cursor"></span></pre>
                                <div id="${id}-kb"></div>
                            </div>
                        </div>
                    </div>`;
            }

            function aiBubbleStatic(sql) {
                return `
                    <div class="single__question__answer">
                        <div class="answer__area" style="display:flex;gap:15px;">
                            <div class="thumbnail"><img src="{{ asset('assets/images/avatar/04.png') }}" alt="AI"></div>
                            <div class="answer_main__wrapper" style="width:100%;">
                                <h4 class="common__title">ChatSQL Assistant</h4>
                                <pre style="background:#1e1e1e;color:#a6e22e;padding:15px;border-radius:8px;width:100%;overflow-x:auto;margin-top:10px;font-family:monospace;white-space:pre-wrap;word-break:break-word;"><code>${escapeHtml(sql)}</code></pre>
                            </div>
                        </div>
                    </div>`;
            }

            function kbBadgeHtml(status) {
                const map = {
                    saved:   { icon: '✓', label: 'Saved to knowledge base',          cls: 'saved'   },
                    skipped: { icon: '⊘', label: 'Already in knowledge base',        cls: 'skipped' },
                    error:   { icon: '✕', label: 'Failed to save to knowledge base', cls: 'error'   },
                };
                const b = map[status];
                if (!b) return '';
                return `<span class="kb-badge ${b.cls}">${b.icon} ${b.label}</span>`;
            }

            function escapeHtml(text) {
                return text
                    .replace(/&/g, "&amp;")
                    .replace(/</g, "&lt;")
                    .replace(/>/g, "&gt;");
            }

            function cleanSQL(raw) {
                return raw.replace(/```sqlite\n?/gi, '').replace(/```\n?/g, '').trim();
            }

            // ── UI state helpers ─────────────────────────────────────────
            function setStreaming(active) {
                sendBtn.style.display = active ? 'none' : '';
                stopBtn.style.display = active ? 'block' : 'none';
                userInput.disabled    = active;
                schemaInput.disabled  = active;
                evidenceInput.disabled= active;
            }

            // ── Stop button ──────────────────────────────────────────────
            stopBtn.addEventListener('click', function() {
                if (abortController) abortController.abort();
                setStreaming(false);
            });

            // ── Submit ───────────────────────────────────────────────────
            chatForm.addEventListener("submit", async function(e) {
                e.preventDefault();

                const q  = userInput.value.trim();
                const s  = schemaInput.value.trim();
                const ev = evidenceInput.value.trim();

                if (!q || !s || !ev) {
                    alert("Harap lengkapi Schema, Evidence, dan Pertanyaan terlebih dahulu!");
                    return;
                }

                // Simpan pesan user
                saveMessageToHistory('user', q);
                if (welcomeMessage) welcomeMessage.style.display = 'none';
                chatContainer.insertAdjacentHTML('beforeend', userBubble(q));
                userInput.value = '';

                // Siapkan bubble AI untuk streaming
                const bubbleId = "ai-" + Date.now();
                chatContainer.insertAdjacentHTML('beforeend', aiBubbleStreaming(bubbleId));
                chatContainer.scrollTop = chatContainer.scrollHeight;

                const codeEl   = document.getElementById(`${bubbleId}-code`);
                const cursorEl = document.getElementById(`${bubbleId}-cursor`);
                const kbEl     = document.getElementById(`${bubbleId}-kb`);

                setStreaming(true);

                abortController = new AbortController();
                let collectedSQL = '';

                try {
                    const res = await fetch(API_URL, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'ngrok-skip-browser-warning': 'true',
                        },
                        body: JSON.stringify({ question: q, evidence: ev, db_schema: s }),
                        signal: abortController.signal,
                    });

                    if (!res.ok) throw new Error(`Server error: ${res.status}`);

                    const reader  = res.body.getReader();
                    const decoder = new TextDecoder();

                    while (true) {
                        const { done, value } = await reader.read();
                        if (done) break;

                        const lines = decoder.decode(value, { stream: true }).split('\n');

                        for (const line of lines) {
                            if (!line.startsWith('data: ')) continue;

                            let data;
                            try { data = JSON.parse(line.slice(6)); }
                            catch { continue; }

                            if (data.error) {
                                codeEl.textContent = `Error: ${data.error}`;
                                cursorEl.remove();
                                setStreaming(false);
                                break;
                            }

                            if (data.token) {
                                collectedSQL += data.token;
                                codeEl.textContent = cleanSQL(collectedSQL);
                                chatContainer.scrollTop = chatContainer.scrollHeight;
                            }

                            if (data.done) {
                                cursorEl.remove();
                                setStreaming(false);

                                // Tampilkan KB badge
                                if (data.kb && data.kb.status) {
                                    kbEl.innerHTML = kbBadgeHtml(data.kb.status);
                                }

                                // Simpan ke history lokal
                                saveMessageToHistory('ai', cleanSQL(collectedSQL));
                                break;
                            }
                        }
                    }
                } catch (err) {
                    if (err.name === 'AbortError') {
                        // User stop — biarkan teks yang sudah muncul tetap ada
                        cursorEl.remove();
                    } else {
                        codeEl.innerHTML = `<span style="color:#ff4d4f;">Gagal terhubung API. Pastikan server lokal menyala.</span>`;
                        cursorEl.remove();
                    }
                    setStreaming(false);
                }

                chatContainer.scrollTop = chatContainer.scrollHeight;
            });

            renderSidebarHistory();
        });
    </script>
@endsection