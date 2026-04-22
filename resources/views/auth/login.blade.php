<form action="{{ route('login') }}" method="POST" id="loginForm">
  @csrf
  <h1>Sign in</h1>
  <div id="loginError" class="error-message"></div>
  <input type="text" name="username" placeholder="Username" value="{{ old('username') }}" required />
  <input type="password" name="password" placeholder="Password" required />
  <button type="submit">SIGN IN</button>
</form>