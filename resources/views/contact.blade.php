@extends('layouts.user')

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

                @if (session('success'))
                    <div class="alert alert-success" style="padding: 12px 16px; margin-bottom: 16px; border-radius: 8px; background: #e8f5e9; color: #1b5e20;">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger" style="padding: 12px 16px; margin-bottom: 16px; border-radius: 8px; background: #ffebee; color: #b71c1c;">
                        <ul style="margin: 0; padding-left: 18px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <form id="form-pesan" action="{{ route('contact.send') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="nama">Name <span class="required">*</span></label>
                        <input type="text" id="nama" name="sender_name" value="{{ old('sender_name') }}" placeholder="Type here" required>
                    </div>

                    <div class="form-group">
                        <label for="email">E-mail <span class="required">*</span></label>
                        <input type="email" id="email" name="sender_contact" value="{{ old('sender_contact') }}" placeholder="Type here" required>
                    </div>

                    <div class="form-group">
                        <label for="pesan">Message <span class="required">*</span></label>
                        <textarea id="pesan" name="body" placeholder="Type here" rows="6" required>{{ old('body') }}</textarea>
                    </div>

                    <button type="submit" class="btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </main>
@endsection