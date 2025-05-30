<form action="{{ route('login') }}" method="POST">
  @csrf
  <h1>Sign in</h1>
  <input type="text" name="username" placeholder="Username" required />
  <input type="password" name="password" placeholder="Password" required />
  <button type="submit">SIGN IN</button>
</form>