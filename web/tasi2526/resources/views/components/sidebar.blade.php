<div class="left-side-bar">
    <div class="overlay-mobile-area"></div>
    <div class="inner">
        <div class="single-menu-wrapper">
            <a href="{{ url('dashboard') }}" class="single-menu {{ Request::is('dashboard') ? 'active' : '' }}" openuptip" flow="right" tooltip="Search">
                <div class="icon">
                    <img src="assets/images/icons/01.png" alt="icons">
                </div>
                <p>Home</p>
            </a>
            <a href="{{ url('chatbot') }}" class="single-menu {{ Request::is('chatbot') ? 'active' : '' }}" openuptip" flow="right" tooltip="Search">
                <div class="icon">
                    <img src="assets/images/icons/04.png" alt="icons">
                </div>
                <p>AI Chat Bot</p>
            </a>
        </div>
    </div>
</div>