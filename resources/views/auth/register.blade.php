@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card" style="border-radius:18px; padding:30px; margin-top:30px;">
                <h2 class="text-center mb-4" style="color:#ce8890ff;">Create Account</h2>

                <div class="tabs d-flex justify-content-center mb-4">
                    <div id="customer-tab" class="tab {{ old('register_business') ? '' : 'active' }}" style="cursor:pointer; padding:10px 30px; border-radius:20px; border:2px solid #e1939bff; margin:0 5px; font-weight:600; {{ old('register_business') ? '' : 'background:#e1939bff; color:#fff;' }}">Customer</div>
                    <div id="business-tab" class="tab {{ old('register_business') ? 'active' : '' }}" style="cursor:pointer; padding:10px 30px; border-radius:20px; border:2px solid #e1939bff; margin:0 5px; font-weight:600; {{ old('register_business') ? 'background:#e1939bff; color:#fff;' : '' }}">Business</div>
                </div>

                <!-- Customer Form -->
                <form id="customer-form" method="POST" action="{{ route('register') }}" style="display:{{ old('register_business') ? 'none' : 'block' }};">
                    @csrf
                    <input type="hidden" name="register_user" value="1">
                    
                    <div class="mb-3">
                        <input type="text" name="full_name" placeholder="Full Name" 
                               class="form-control @error('full_name') is-invalid @enderror" 
                               value="{{ old('full_name') }}" required>
                        @error('full_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <input type="text" name="username" placeholder="Username or Email" 
                               class="form-control @error('username') is-invalid @enderror" 
                               value="{{ old('username') }}" required>
                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <input type="password" name="password" placeholder="Password (min 8 chars, mixed case, numbers, symbols)" 
                               class="form-control @error('password') is-invalid @enderror" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <input type="password" name="password_confirmation" placeholder="Confirm Password" 
                               class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <input type="text" name="phone" placeholder="Phone Number" 
                               class="form-control @error('phone') is-invalid @enderror" 
                               value="{{ old('phone') }}" required>
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <textarea name="address" placeholder="Address" 
                                  class="form-control @error('address') is-invalid @enderror" 
                                  required>{{ old('address') }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <button type="submit" class="btn btn-pink w-100">Register as Customer</button>
                </form>

                <!-- Business Form -->
                <form id="business-form" method="POST" action="{{ route('register') }}" style="display:{{ old('register_business') ? 'block' : 'none' }};">
                    @csrf
                    <input type="hidden" name="register_business" value="1">
                    
                    <div class="mb-3">
                        <input type="text" name="business_name" placeholder="Business Name" 
                               class="form-control @error('business_name') is-invalid @enderror" 
                               value="{{ old('business_name') }}" required>
                        @error('business_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <input type="text" name="owner_name" placeholder="Owner Name" 
                               class="form-control @error('owner_name') is-invalid @enderror" 
                               value="{{ old('owner_name') }}" required>
                        @error('owner_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <input type="email" name="email" placeholder="Email Address" 
                               class="form-control @error('email') is-invalid @enderror" 
                               value="{{ old('email') }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <input type="password" name="password" placeholder="Password (min 8 chars, mixed case, numbers, symbols)" 
                               class="form-control @error('password') is-invalid @enderror" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <input type="password" name="password_confirmation" placeholder="Confirm Password" 
                               class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <input type="text" name="phone" placeholder="Phone Number" 
                               class="form-control @error('phone') is-invalid @enderror" 
                               value="{{ old('phone') }}" required>
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <textarea name="address" placeholder="Address" 
                                  class="form-control @error('address') is-invalid @enderror" 
                                  required>{{ old('address') }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <button type="submit" class="btn btn-pink w-100">Register as Business</button>
                </form>

                <div class="text-center mt-3">
                    <p>Already have an account? <a href="{{ route('login') }}">Login here</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('customer-tab').addEventListener('click', function() {
    document.getElementById('customer-form').style.display = 'block';
    document.getElementById('business-form').style.display = 'none';
    this.classList.add('active');
    this.style.background = '#e1939bff';
    this.style.color = '#fff';
    document.getElementById('business-tab').classList.remove('active');
    document.getElementById('business-tab').style.background = '';
    document.getElementById('business-tab').style.color = '';
});

document.getElementById('business-tab').addEventListener('click', function() {
    document.getElementById('business-form').style.display = 'block';
    document.getElementById('customer-form').style.display = 'none';
    this.classList.add('active');
    this.style.background = '#e1939bff';
    this.style.color = '#fff';
    document.getElementById('customer-tab').classList.remove('active');
    document.getElementById('customer-tab').style.background = '';
    document.getElementById('customer-tab').style.color = '';
});
</script>
@endsection


