@if ($errors->any())
  <div class="alert alert-danger" style="color: red;">
    <ul>
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<form action="{{ route('register') }}" method="POST">
  @csrf
  <h1>Create Account</h1>
  <input type="text" name="name" placeholder="Name" required />
  <input type="text" name="username" placeholder="Username" required />
  <input type="email" name="email" placeholder="Email" required />
  <input type="password" name="password" placeholder="Password" required />
  <input type="password" name="password_confirmation" placeholder="Confirm Password" required />
  <button type="submit">SIGN UP</button>
</form>