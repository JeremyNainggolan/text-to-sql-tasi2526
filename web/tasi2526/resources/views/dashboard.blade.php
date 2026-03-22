@extends('layouts/app-layout')

@section('content')
    <x-header></x-header>
    <div class="dash-board-main-wrapper">
        <x-sidebar></x-sidebar>
        
        <div class="main-center-content-m-left center-content">
            <div class="banner-badge" style="background: rgba(255, 255, 255, 0.03); border: 1px solid #2a2a2a; padding: 40px; border-radius: 20px;">
                <div class="inner">
                    <h3 class="title">Smart Text-to-SQL Assistant</h3>
                    <p class="dsic">
                        Platform analisis database berbasis AI yang dirancang untuk menghasilkan 
                        kueri SQL akurat dengan mempertimbangkan skema dan bukti konteks (evidence).
                    </p>
                    <a href="{{ url('chatbot') }}" class="rts-btn btn-blur">Mulai Sekarang</a>
                    
                    </div>
            </div>

            <div class="search__generator mt--50">
                <h4 class="title color-white-title-home">Panduan Input Data</h4>
                <p style="color: #888; margin-bottom: 30px;">Pastikan Anda mengisi tiga komponen utama untuk hasil SQL yang maksimal:</p>

                <div class="row g-5">
                    <div class="col-xl-4 col-lg-4 col-md-12">
                        <div style="background: rgba(255, 255, 255, 0.03); border: 1px solid #2a2a2a; padding: 25px; border-radius: 15px; height: 100%; transition: 0.3s;" onmouseover="this.style.borderColor='#a6e22e'" onmouseout="this.style.borderColor='#2a2a2a'">
                            <div style="background: #a6e22e; width: 45px; height: 45px; border-radius: 8px; display: flex; align-items: center; justify-content: center; margin-bottom: 20px;">
                                <i class="fa-solid fa-database" style="color: #141414;"></i>
                            </div>
                            <h6 style="color: #fff; margin-bottom: 10px;">1. Database Schema</h6>
                            <p style="color: #ccc; font-size: 0.9em; line-height: 1.5;">
                                Definisi tabel dan kolom yang digunakan.
                                <br><br>
                                <code style="color: #a6e22e; font-size: 0.8em;">table Siswa(id, nama, kelas_id)</code>
                            </p>
                        </div>
                    </div>

                    <div class="col-xl-4 col-lg-4 col-md-12">
                        <div style="background: rgba(255, 255, 255, 0.03); border: 1px solid #2a2a2a; padding: 25px; border-radius: 15px; height: 100%; transition: 0.3s;" onmouseover="this.style.borderColor='#a6e22e'" onmouseout="this.style.borderColor='#2a2a2a'">
                            <div style="background: #a6e22e; width: 45px; height: 45px; border-radius: 8px; display: flex; align-items: center; justify-content: center; margin-bottom: 20px;">
                                <i class="fa-solid fa-file-contract" style="color: #141414;"></i>
                            </div>
                            <h6 style="color: #fff; margin-bottom: 10px;">2. Knowledge Evidence</h6>
                            <p style="color: #ccc; font-size: 0.9em; line-height: 1.5;">
                                Berikan konteks atau aturan bisnis tambahan (external knowledge).
                                <br><br>
                                <code style="color: #a6e22e; font-size: 0.8em;">"Lulus" berarti nilai > 75</code>
                            </p>
                        </div>
                    </div>

                    <div class="col-xl-4 col-lg-4 col-md-12">
                        <div style="background: rgba(255, 255, 255, 0.03); border: 1px solid #2a2a2a; padding: 25px; border-radius: 15px; height: 100%; transition: 0.3s;" onmouseover="this.style.borderColor='#a6e22e'" onmouseout="this.style.borderColor='#2a2a2a'">
                            <div style="background: #a6e22e; width: 45px; height: 45px; border-radius: 8px; display: flex; align-items: center; justify-content: center; margin-bottom: 20px;">
                                <i class="fa-solid fa-circle-question" style="color: #141414;"></i>
                            </div>
                            <h6 style="color: #fff; margin-bottom: 10px;">3. Natural Question</h6>
                            <p style="color: #ccc; font-size: 0.9em; line-height: 1.5;">
                                Pertanyaan utama yang ingin diubah menjadi kueri SQL.
                                <br><br>
                                <code style="color: #a6e22e; font-size: 0.8em;">Siapa saja siswa yang lulus?</code>
                            </p>
                        </div>
                    </div>
                </div>

                <div style="text-align: center; margin-top: 50px;">
                    <a href="{{ url('chatbot') }}" class="rts-btn btn-primary" style="padding: 15px 40px; border-radius: 10px;">
                        Buka ChatSQL <i style="margin-left: 10px;"></i>
                    </a>
                </div>
            </div>
            
            <x-footer></x-footer>
        </div>
    </div>
@endsection