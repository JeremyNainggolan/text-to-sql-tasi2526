<div class="right-side-bar-new-chat-option">
    
    <div class="new-chat-option" style="padding: 20px;">
        <a href="{{ url('chatbot') }}" style="display: flex; align-items: center; justify-content: center; gap: 10px; width: 100%; padding: 12px; background: #fff; color: #141414; border-radius: 8px; text-decoration: none; font-weight: bold; transition: 0.3s;">
            <i class="fa-solid fa-plus" style="color: #a6e22e;"></i> New Chat
        </a>
    </div>

    <div class="chat-history-wrapper" style="overflow-y: auto; height: calc(100vh - 120px); padding: 0 20px;">
        <div class="chat-history-area-start">
            <h6 class="title" style="color: #888; font-size: 0.8em; margin-bottom: 15px; text-transform: uppercase;">Riwayat Terakhir</h6>
            
            <div id="chat-history-list"></div>
            
        </div>
    </div>

    <div class="right-side-open-clouse" id="collups-right">
        <img src="{{ asset('assets/images/icons/01.svg') }}" alt="icons">
    </div>
</div>

<style>
    /* CSS untuk merapikan teks riwayat di Rightbar */
    #chat-history-list .history-item {
        display: flex; justify-content: space-between; align-items: center; 
        margin-bottom: 12px; cursor: pointer; color: #ccc; padding: 10px; 
        border-radius: 6px; background: rgba(255,255,255,0.05); transition: 0.3s;
    }
    #chat-history-list .history-item:hover { background: #2a2a2a; }
    #chat-history-list .history-text {
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 80%; font-size: 0.9em;
    }
</style>