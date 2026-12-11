@extends('layouts.app')

@section('title', 'Become a Partner - Cilengko Orchid')

@section('content')
    <div class="register-page-wrapper">
        
        <!-- Header / Introduction -->
        <div class="register-header">
            <span class="hero__badge">Become a partner</span>
            <h1>Let's grow together</h1>
            <p>Create your business account to apply for wholesale access.</p>
        </div>

        <!-- Split Layout -->
        <div class="register-split">
            
            <!-- Kiri: Partner Story & Steps -->
            <div class="partner-story">
                <img src="{{ asset('images/orchid.png') }}" alt="Our grower caring for orchids" class="story-img">
                
                <h2 class="story-title">Rooted in care.<br>Growing with you.</h2>
                
                <p class="story-desc">
                    Join a community of businesses bringing beautiful orchids to more people.
                </p>

                <div class="steps-box">
                    <h3>What happens next?</h3>
                    
                    <ul class="steps-list">
                        <li><strong>01</strong> Submit your business details</li>
                        <li><strong>02</strong> Our team reviews your application</li>
                        <li><strong>03</strong> Get access to wholesale ordering</li>
                    </ul>
                    
                    <p class="steps-note">We will send an update to your business e-mail.</p>
                </div>
            </div>

            <!-- Kanan: Form -->
            <div class="register-form-container">
                <h2>Business details</h2>

                <form action="{{ url('/partner-register') }}" method="POST">
                    @csrf
                    
                    <!-- Business Name -->
                    <div class="form-group">
                        <label for="business_name">Business name <span style="color: red;">*</span></label>
                        <input type="text" id="business_name" name="business_name" placeholder="Enter your business name" required>
                    </div>

                    <!-- Full Name -->
                    <div class="form-group">
                        <label for="full_name">Full name <span style="color: red;">*</span></label>
                        <input type="text" id="full_name" name="full_name" placeholder="Enter the name of your contact person" required>
                    </div>

                    <!-- Business Email -->
                    <div class="form-group">
                        <label for="email">Business e-mail <span style="color: red;">*</span></label>
                        <input type="email" id="email" name="email" placeholder="name@yourbusiness.com" required>
                    </div>

                    <!-- Phone & Business Type Row -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="whatsapp">WhatsApp number <span style="color: red;">*</span></label>
                            <input type="text" id="whatsapp" name="whatsapp" placeholder="+62" required>
                        </div>
                        <div class="form-group">
                            <label for="business_type">Business type <span style="color: red;">*</span></label>
                            <select id="business_type" name="business_type" required>
                                <option value="" disabled selected hidden>Select type</option>
                                <option value="reseller">Reseller</option>
                                <option value="nursery">Nursery</option>
                                <option value="shop">Plant Shop</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <label for="password">Password <span style="color: red;">*</span></label>
                        <input type="password" id="password" name="password" placeholder="Create a password" required>
                        <small class="input-note">Use at least 8 characters, including letters and numbers.</small>
                    </div>

                    <!-- Confirm Password -->
                    <div class="form-group">
                        <label for="password_confirmation">Confirm password <span style="color: red;">*</span></label>
                        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Re-enter your password" required>
                    </div>

                    <!-- Checkbox Terms -->
                    <div class="form-checkbox">
                        <input type="checkbox" id="terms" name="terms" required>
                        <label for="terms">I agree to the Partner Terms and Privacy Policy.</label>
                    </div>

                    <!-- Submit Button -->
                    <!-- Pastikan class .btn-primary di CSS global Anda memiliki style tombol hijau -->
                    <button type="submit" class="btn-primary btn--green" style="background-color: var(--primary-green); color: var(--white); padding: 20px 49px; border-radius: 100px; font-size: 26px; font-weight: 700; border: none; cursor: pointer; margin-top: 10px;">
                        Submit application
                    </button>

                    <!-- Note & Login Link -->
                    <p class="submit-note">Your account will be reviewed before wholesale purchasing is activated.</p>
                    
                    <div class="login-link">
                        <span>Already have an account?</span>
                        <a href="{{ url('/partner-login') }}">Login here</a>
                    </div>
                </form>
            </div>

        </div>
    </div>
@endsection