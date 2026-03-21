@extends('layouts/app-layout')

@section('content')
    <x-header></x-header>
    
    <div class="dash-board-main-wrapper">
        <x-sidebar></x-sidebar>
        
        <div class="main-center-content-m-left center-content search-sticky">
            <div class="question_answer__wrapper__chatbot" id="chat-container">
                
                <div class="single__question__answer">
                    <div class="question_user">
                        <div class="left_user_info">
                            <img src="{{ asset('assets/images/avatar/03.png') }}" alt="User Avatar" onerror="this.src='{{ asset('assets/images/avatar/03.png') }}'">
                            <div class="question__user">Halo! Apa yang bisa saya bantu hari ini?</div>
                        </div>
                    </div>
                    <div class="answer__area">
                        <div class="thumbnail">
                            <img src="{{ asset('assets/images/avatar/04.png') }}" alt="AI Avatar" onerror="this.src='{{ asset('assets/images/avatar/04.png') }}'">
                        </div>
                        <div class="answer_main__wrapper">
                            <h4 class="common__title">ChatSQL Assistant</h4>
                            <p class="disc">
                                Saya adalah asisten AI yang dapat membantu Anda mengubah bahasa natural menjadi kueri SQL secara otomatis. 
                                Silakan masukkan pertanyaan Anda di kolom bawah.
                            </p>
                        </div>
                    </div>
                </div>

            </div>
            
            <form action="#" class="search-form" id="chat-form">
                <input type="text" id="user-input" placeholder="Tanyakan kueri SQL di sini..." required autocomplete="off">
                <button type="submit">
                    <i class="fa-regular fa-arrow-up"></i>
                </button>
            </form>
        </div>

        <x-rightbar></x-rightbar>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const chatForm = document.getElementById("chat-form");
            const userInput = document.getElementById("user-input");
            const chatContainer = document.getElementById("chat-container");

            /**
             * KONFIGURASI API
             * Pastikan URL Ngrok ini diperbarui jika temanmu mendapatkan link baru.
             */
            const API_URL = "https://nonutilized-unceremonially-keli.ngrok-free.dev/generate-sql";

            chatForm.addEventListener("submit", async function(e) {
                e.preventDefault(); 

                const questionText = userInput.value.trim();
                if (!questionText) return;

                // 1. Render Pertanyaan User
                const userHTML = `
                    <div class="single__question__answer">
                        <div class="question_user">
                            <div class="left_user_info">
                                <img src="{{ asset('assets/images/avatar/03.png') }}" alt="User">
                                <div class="question__user">${questionText}</div>
                            </div>
                        </div>
                    </div>`;
                chatContainer.insertAdjacentHTML('beforeend', userHTML);
                userInput.value = ""; 

                // 2. Render Loading State
                const loadingId = "load-" + Date.now();
                const loadingHTML = `
                    <div class="single__question__answer" id="${loadingId}">
                        <div class="answer__area" style="display: flex; gap: 15px;">
                            <div class="thumbnail">
                                <img src="{{ asset('assets/images/avatar/04.png') }}" alt="AI">
                            </div>
                            <div class="answer_main__wrapper">
                                <h4 class="common__title">ChatSQL Assistant</h4>
                                <p class="disc">Sedang memproses kueri SQL...</p>
                            </div>
                        </div>
                    </div>`;
                chatContainer.insertAdjacentHTML('beforeend', loadingHTML);
                
                // Scroll otomatis ke bawah
                window.scrollTo(0, document.body.scrollHeight);

                // 3. Panggil API menggunakan Fetch
                try {
                    const response = await fetch(API_URL, {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "Accept": "application/json",
                            "ngrok-skip-browser-warning": "69420" // Bypass Ngrok Landing Page
                        },
                        body: JSON.stringify({
                            "question": questionText,
                            "evidence": "" 
                        })
                    });

                    if (!response.ok) {
                        throw new Error(`HTTP Error! Status: ${response.status}`);
                    }

                    const data = await response.json();
                    
                    // Ambil hasil SQL dari response API
                    const sqlResult = data.sql || data.response || data.result || "Tidak ada kueri yang dihasilkan.";

                    // 4. Update Tampilan dengan Hasil SQL
                    const loadingElement = document.querySelector(`#${loadingId} .disc`);
                    if (loadingElement) {
                        loadingElement.innerHTML = `
                            <pre style="background: #1e1e1e; color: #a6e22e; padding: 15px; border-radius: 8px; width: 100%; overflow-x: auto; margin-top: 10px; font-family: 'Consolas', 'Monaco', monospace; line-height: 1.5;"><code>${sqlResult}</code></pre>
                        `;
                    }

                } catch (error) {
                    console.error("API Error:", error);
                    const loadingElement = document.querySelector(`#${loadingId} .disc`);
                    if (loadingElement) {
                        loadingElement.innerHTML = `
                            <span style="color: #ff4d4f; font-weight: bold;">
                                Gagal terhubung ke API. Pastikan server Ngrok aktif dan CORS sudah dikonfigurasi di sisi Backend.
                            </span>
                        `;
                    }
                }
                
                window.scrollTo(0, document.body.scrollHeight);
            });
        });
    </script>
@endsection