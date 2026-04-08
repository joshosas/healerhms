<x-layout>
  <div class="auth-container">
    <div class="auth-card">
      <h3 class="mb-4 text-center text-info">Login to HMS</h3>

      @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif
      @if($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
      @endif

      <form method="POST" action="{{ url('/login') }}">
        @csrf
        <div class="mb-3">
          <label class="form-label">Phone</label>
          <input class="form-control" name="phone" value="{{ old('phone') }}">
        </div>

        <div class="mb-3">
          <label class="form-label">Password</label>
          <input class="form-control" type="password" name="password">
        </div>

        <button class="btn btn-info w-100 mb-3">Login</button>
      </form>

      <p class="text-center">
        Not registered?
        <a href="{{ route('register') }}" class="text-primary">Create an account</a>
      </p>

      <!-- Demo Credentials Box -->
      <div class="card border-info mt-4">
        <div class="card-header bg-info text-white text-center">
          Demo Admin Login
        </div>

        <div class="card-body p-2">
          <table class="table table-bordered table-sm mb-0 text-center">
            <thead class="table-light">
              <tr>
                <th>Phone</th>
                <th>Password</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><strong>000000</strong></td>
                <td><strong>000000</strong></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </div>
</x-layout>