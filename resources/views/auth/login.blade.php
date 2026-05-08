@extends('layouts.main')

@section('content')
    <div class="container">
        <div class="row vh-100 d-flex justify-content-center align-items-center">
            <div class="col-md-5">
                <div class="card shadow border-0 p-4">
                    <div class="card-body">
                        <h3 class="text-center mb-4 fw-bold text-primary">Login to Londo Bell</h3>

                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('login') }}" method="POST">
                            @csrf

                            <!-- Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" name="email" id="email" class="form-control"
                                    placeholder="name@gmail.com" value="{{ old('email') }}" required autofocus>
                            </div>

                            <!-- Password -->
                            <div class="mb-4">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" name="password" id="password" class="form-control"
                                    placeholder="Enter your password" required>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                                    Login
                                </button>
                            </div>

                            <div class="text-center mt-3">
                                <small class="text-muted">Don't have an account?
                                    <a href="{{ route('register') }}" class="text-decoration-none">Register here</a>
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