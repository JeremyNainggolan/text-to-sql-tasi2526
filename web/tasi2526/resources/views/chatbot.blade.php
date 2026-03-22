@extends('layouts/app-layout')

@section('content')
    <x-header></x-header>
    
    <style>
        /* MENGHANCURKAN RUANG KOSONG DI KANAN (OVERRIDE TEMPLATE) */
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

        /* MEMASTIKAN CHAT CONTAINER MEMBENTANG PENUH */
        .question_answer__wrapper__chatbot {
            max-width: 100% !important;
            width: 100% !important;
            flex: 1;
            overflow-y: auto;
            padding: 20px;
        }

        /* PERBESAR TEKS INPUT */
        textarea.form-control, 
        input.form-control {
            font-size: 16px !important;
            color: #fff !important;
        }

        /* Custom Scrollbar */
        #chat-container::-webkit-scrollbar { width: 6px; }
        #chat-container::-webkit-scrollbar-track { background: transparent; }
        #chat-container::-webkit-scrollbar-thumb { background: #333; border-radius: 10px; }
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
                                    <li><strong style="color: #a6e22e;">2. Evidence </strong><br><span style="font-size: 0.9em; color: #ccc;">Contoh: Tampilkan yang umurnya di atas 20.</span></li>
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
                        <div class="col-3 col-md-2">
                            <button type="submit" class="btn w-100 d-flex align-items-center justify-content-center" style="background: #a6e22e; color: #141414; height: 50px; border-radius: 8px; font-weight: bold; gap: 8px; white-space: nowrap;">
                                Kirim <i class="fa-solid fa-paper-plane"></i>
                            </button>
                        </div>
                    </div>
                    
                </form>
            </div>

        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const chatForm = document.getElementById("chat-form");
            const userInput = document.getElementById("user-input");
            const schemaInput = document.getElementById("input-schema");
            const evidenceInput = document.getElementById("input-evidence");
            const chatContainer = document.getElementById("chat-container");
            const historyContainer = document.getElementById("chat-history-list");
            const welcomeMessage = document.getElementById("welcome-message");

            const API_URL = "https://nonutilized-unceremonially-keli.ngrok-free.dev/generate-sql";

            let currentChatId = null;
            let chatHistories = JSON.parse(localStorage.getItem('chatSQL_history')) || [];

            function renderSidebarHistory() {
                if (!historyContainer) return;
                historyContainer.innerHTML = '';
                chatHistories.forEach(chat => {
                    const item = document.createElement('div');
                    item.className = "history-item";
                    item.innerHTML = `
                        <div style="display: flex; align-items: center; overflow: hidden; width: 85%;">
                            <i class="fa-regular fa-message" style="margin-right: 10px; color: #a6e22e; min-width: 15px;"></i> 
                            <span style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; font-size: 0.9em;">${chat.title}</span>
                        </div>
                        <i class="fa-solid fa-trash" style="color: #ff4d4f; cursor: pointer;" onclick="deleteChat('${chat.id}', event)"></i>
                    `;
                    item.onclick = (e) => { if(e.target.tagName !== 'I') loadChat(chat.id); };
                    historyContainer.appendChild(item);
                });
            }

            window.deleteChat = function(id, event) {
                event.stopPropagation();
                chatHistories = chatHistories.filter(c => c.id !== id);
                localStorage.setItem('chatSQL_history', JSON.stringify(chatHistories));
                if(currentChatId === id) window.location.reload();
                else renderSidebarHistory();
            };

            function saveMessageToHistory(role, content) {
                if (!currentChatId) {
                    currentChatId = Date.now().toString();
                    let title = content.substring(0, 25) + (content.length > 25 ? "..." : "");
                    chatHistories.unshift({ id: currentChatId, title: title, messages: [] });
                }
                let chat = chatHistories.find(c => c.id === currentChatId);
                if (chat) {
                    chat.messages.push({ role: role, content: content });
                    localStorage.setItem('chatSQL_history', JSON.stringify(chatHistories));
                    renderSidebarHistory();
                }
            }

            function loadChat(id) {
                currentChatId = id;
                let chat = chatHistories.find(c => c.id === id);
                if (!chat) return;
                chatContainer.innerHTML = '';
                chat.messages.forEach(msg => {
                    if (msg.role === 'user') {
                        chatContainer.insertAdjacentHTML('beforeend', `<div class="single__question__answer"><div class="question_user"><div class="left_user_info"><img src="{{ asset('assets/images/avatar/03.png') }}" alt="User"><div class="question__user">${msg.content}</div></div></div></div>`);
                    } else {
                        chatContainer.insertAdjacentHTML('beforeend', `<div class="single__question__answer"><div class="answer__area" style="display: flex; gap: 15px;"><div class="thumbnail"><img src="{{ asset('assets/images/avatar/04.png') }}" alt="AI"></div><div class="answer_main__wrapper" style="width: 100%;"><h4 class="common__title">ChatSQL Assistant</h4><pre style="background: #1e1e1e; color: #a6e22e; padding: 15px; border-radius: 8px; width: 100%; overflow-x: auto; margin-top: 10px; font-family: monospace;"><code>${msg.content}</code></pre></div></div></div>`);
                    }
                });
                chatContainer.scrollTop = chatContainer.scrollHeight;
            }

            renderSidebarHistory();

            chatForm.addEventListener("submit", async function(e) {
                e.preventDefault(); 
                const q = userInput.value.trim(); 
                const s = schemaInput.value.trim(); 
                const ev = evidenceInput.value.trim();
                
                // VALIDASI EKSTRA: Pastikan ketiga kolom terisi
                if (!q || !s || !ev) {
                    alert("Harap lengkapi Schema, Evidence, dan Pertanyaan terlebih dahulu!");
                    return;
                }

                saveMessageToHistory('user', q);
                if (welcomeMessage) welcomeMessage.style.display = 'none';
                chatContainer.insertAdjacentHTML('beforeend', `<div class="single__question__answer"><div class="question_user"><div class="left_user_info"><img src="{{ asset('assets/images/avatar/03.png') }}" alt="User"><div class="question__user">${q}</div></div></div></div>`);
                
                // Hanya kosongkan pertanyaan, schema & evidence biarkan agar user tidak perlu ngetik ulang terus
                userInput.value = ""; 
                
                const loadId = "load-" + Date.now();
                chatContainer.insertAdjacentHTML('beforeend', `<div class="single__question__answer" id="${loadId}"><div class="answer__area" style="display: flex; gap: 15px;"><div class="thumbnail"><img src="{{ asset('assets/images/avatar/04.png') }}" alt="AI"></div><div class="answer_main__wrapper"><p class="disc">Memproses SQL...</p></div></div></div>`);
                chatContainer.scrollTop = chatContainer.scrollHeight;

                try {
                    const res = await fetch(API_URL, { 
                        method: "POST", 
                        headers: { 
                            "Content-Type": "application/json", 
                            "ngrok-skip-browser-warning": "69420" 
                        }, 
                        body: JSON.stringify({ question: q, evidence: ev, schema: s }) 
                    });
                    
                    if (!res.ok) throw new Error("Network response was not ok");
                    
                    const data = await res.json();
                    let sql = data.final_sql || data.sql || data.response || "No result";
                    if(typeof sql === 'string') sql = sql.replace(/```sqlite|```sql|```/gi, "").trim();
                    
                    saveMessageToHistory('ai', sql);
                    document.querySelector(`#${loadId} .disc`).innerHTML = `<pre style="background: #1e1e1e; color: #a6e22e; padding: 15px; border-radius: 8px; width: 100%; overflow-x: auto; font-family: monospace;"><code>${sql}</code></pre>`;
                } catch (e) {
                    document.querySelector(`#${loadId} .disc`).innerHTML = `<span style="color: #ff4d4f;">Gagal terhubung API. Pastikan server lokal menyala.</span>`;
                }
                chatContainer.scrollTop = chatContainer.scrollHeight;
            });
        });
    </script>
@endsection