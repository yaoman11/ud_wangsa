<form action="{{ route('register') }}" method="POST" id="registerForm">
  @csrf
  <h1>Create Account</h1>
  <div id="registerError" class="error-message"></div>
  <div id="registerSuccess" class="success-message"></div>
  <input type="text" name="name" placeholder="Name" value="{{ old('name') }}" required />
  <input type="text" name="username" placeholder="Username" value="{{ old('username') }}" required />
  <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required />
  <input type="text" name="phone_number" placeholder="Phone Number" value="{{ old('phone_number') }}" required />
  <input type="password" name="password" placeholder="Password" required />
  <input type="password" name="password_confirmation" placeholder="Confirm Password" required />
  <button type="submit">SIGN UP</button>
</form>