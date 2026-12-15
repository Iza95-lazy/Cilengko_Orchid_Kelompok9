@extends('layouts.partner')

@section('title', 'Contact - Cilengko Orchid')

@section('content')
    <header class="contact-header">
        <div class="header-content">
            <span class="badge">Get in Touch</span>
            <h1>Let's Start a Conversation</h1>
            
            <div class="social-buttons">
                <a href="https://www.instagram.com/d2ak_y.21/" class="btn-social" target="_blank" rel="noopener noreferrer"> Instagram </a>
                <a href="https://wa.me/6281225555823" class="btn-social" target="_blank" rel="noopener noreferrer"> WhatsApp </a>
                <a href="https://www.linkedin.com/in/kimhaerin/" class="btn-social" target="_blank" rel="noopener noreferrer"> LinkedIn </a>
            </div>
        </div>
    </header>

    <main class="contact-main">
        <div class="contact-split">
            <div class="owner-section">
                <img src="{{ asset('images/haerin-hijau.png') }}" alt="Kim Haerin" class="owner-img">
                <div class="owner-info">
                    <h2>Oso</h2>
                    <p>Owner, CV Cilengko Farm</p>
                </div>
            </div>

            <div class="contact-form-section">
                <h2>Send Message</h2>
                
                <form id="form-pesan">
                    <div class="form-group">
                        <label>Name <span class="required">*</span></label>
                        <input type="text" id="nama" placeholder="Type here" required>
                    </div>

                    <div class="form-group">
                        <label>E-mail <span class="required">*</span></label>
                        <input type="email" id="email" placeholder="Type here" required>
                    </div>

                    <div class="form-group">
                        <label>Message <span class="required">*</span></label>
                        <textarea id="pesan" placeholder="Type here" rows="6" required></textarea>
                    </div>

                    <button type="submit" class="btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </main>
@endsection

@push('scripts')
    <script>
        document.getElementById('form-pesan').addEventListener('submit', function (e) {
            e.preventDefault();
            const nama = document.getElementById('nama').value;
            const email = document.getElementById('email').value;
            const pesan = document.getElementById('pesan').value;
            location.href = 'mailto:CilengkoOrchid@gmail.com'
                + '?subject=' + encodeURIComponent('Pesan dari ' + nama)
                + '&body=' + encodeURIComponent(pesan + '\n\n' + nama + ' (' + email + ')');
        });
    </script>
@endpush