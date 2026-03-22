<div class="left-side-bar">
    <div class="overlay-mobile-area"></div>
    <div class="inner" style="display: flex; flex-direction: column; height: 100vh;">
        
        <div class="single-menu-wrapper">
            <a href="{{ url('/') }}" class="single-menu {{ Request::is('/') || Request::is('dashboard') ? 'active' : '' }}" openuptip flow="right" tooltip="Home">
                <div class="icon"><img src="{{ asset('assets/images/icons/01.png') }}" alt="icons"></div>
                <p style="white-space: nowrap;">Home</p>
            </a>
            <a href="{{ url('chatbot') }}" class="single-menu {{ Request::is('chatbot') ? 'active' : '' }}" openuptip flow="right" tooltip="AI Chat Bot">
                <div class="icon"><img src="{{ asset('assets/images/icons/04.png') }}" alt="icons"></div>
                <p style="white-space: nowrap;">AI Chat Bot</p>
            </a>
        </div>

        <div class="custom-sidebar-history" style="padding: 20px; border-top: 1px solid #2a2a2a; margin-top: auto; overflow: hidden; white-space: nowrap; transition: opacity 0.2s ease;">
            <a href="{{ url('chatbot') }}" style="display: flex; align-items: center; justify-content: center; gap: 10px; width: 100%; padding: 12px; background: #fff; color: #141414; border-radius: 8px; text-decoration: none; font-weight: bold; margin-bottom: 20px;">
                <i class="fa-solid fa-plus" style="color: #a6e22e; min-width: 20px;"></i> 
                <span>New Chat</span>
            </a>
            <h6 style="color: #888; font-size: 0.8em; margin-bottom: 10px; text-transform: uppercase;">Riwayat</h6>
            <div id="chat-history-list" style="max-height: 250px; overflow-y: auto; overflow-x: hidden; padding-right: 5px;"></div>
        </div>
        
    </div>
</div>

<style>
    .history-item {
        display: flex; justify-content: space-between; align-items: center; 
        margin-bottom: 8px; cursor: pointer; color: #ccc; padding: 10px; 
        border-radius: 6px; background: rgba(255,255,255,0.05);
    }
    .history-item:hover { background: #2a2a2a; }
</style>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const sidebar = document.querySelector('.left-side-bar');
        const customArea = document.querySelector('.custom-sidebar-history');
        if(sidebar && customArea) {
            new ResizeObserver(entries => {
                if(entries[0].contentRect.width < 120) {
                    customArea.style.opacity = '0';
                    customArea.style.pointerEvents = 'none';
                } else {
                    customArea.style.opacity = '1';
                    customArea.style.pointerEvents = 'auto';
                }
            }).observe(sidebar);
        }
    });
</script>