@extends('layouts.main')

@section('content')
    <div class="container">
        <div class="row vh-100 d-flex justify-content-center align-items-center">
            <div class="col-md-5">
                <div class="card shadow border-0 p-4">
                    <div class="card-body">
                        <h3 class="text-center mb-4 fw-bold text-primary">Register to Londo Bell</h3>

                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('register') }}" method="POST">
                            @csrf

                            <!-- Full Name -->
                            <div class="mb-3">
                                <label for="name" class="form-label">Full Name</label>
                                <input type="text" name="name" id="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    placeholder="Min 3, Max 40 characters" minlength="3" maxlength="40"
                                    value="{{ old('name') }}" required autofocus>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <!-- Email Address -->
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" name="email" id="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="must be @gmail.com" value="{{ old('email') }}" required>
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <!-- Password -->
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" name="password" id="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    placeholder="6 - 12 characters" minlength="6" maxlength="12" required>
                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <!--Phone Number -->
                            <div class="mb-4">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="text" name="phone" id="phone"
                                    class="form-control @error('phone') is-invalid @enderror"
                                    placeholder="Must start with 08" pattern="08.*" title="Phone number must start with 08"
                                    value="{{ old('phone') }}" required>
                                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                                    Register
                                </button>
                            </div>

                            <div class="text-center mt-3">
                                <small class="text-muted">Already have an account?
                                    <a href="{{ route('login') }}" class="text-decoration-none">Login here</a>
                                </small>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="text-center mt-4 text-muted">
                    <small>&copy; 2026 PT Londo Bell - Item Management System</small>
                </div>
            </div>
        </div>
    </div>
@endsection