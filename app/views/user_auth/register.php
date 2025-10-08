<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Register</title>

<!-- Fonts + Icons -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
  :root {
    --bg-gradient: linear-gradient(135deg, #f9e0f7, #e8d9ff);
    --panel-bg: #ffffff;
    --accent: #d4a5f9;
    --accent-hover: #f2b3e1;
    --text-color: #4a4a4a;
    --input-bg: #f7f5fc;
    --font-main: 'Poppins', sans-serif;
  }

  body {
    background: var(--bg-gradient);
    font-family: var(--font-main);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
  }

  .form-container {
    background-color: var(--panel-bg);
    border-radius: 16px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
    padding: 2.5rem 2rem;
    width: 380px;
    text-align: center;
  }

  h1 {
    font-size: 1.8rem;
    color: var(--accent);
    margin-bottom: 2rem;
    letter-spacing: 0.5px;
  }

  form {
    display: flex;
    flex-direction: column;
    align-items: center;
    width: 100%;
  }

  .form-group {
    width: 100%;
    margin-bottom: 1.2rem;
    text-align: left;
  }

  label {
    display: block;
    font-size: 0.9rem;
    color: var(--text-color);
    font-weight: 500;
    margin-bottom: 0.4rem;
  }

  .input-wrapper {
    position: relative;
    width: 100%;
  }

  input[type="text"],
  input[type="email"],
  input[type="password"],
  select {
    width: 100%;
    padding: 0.8rem 2.5rem 0.8rem 0.9rem;
    background-color: var(--input-bg);
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 0.95rem;
    color: var(--text-color);
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
    box-sizing: border-box;
  }

  input:focus,
  select:focus {
    border-color: var(--accent);
    box-shadow: 0 0 6px rgba(212, 165, 249, 0.4);
    outline: none;
  }

  .toggle-password {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    color: var(--accent);
    background: transparent;
    border: none;
    font-size: 1rem;
  }

  button[type="submit"] {
    width: 100%;
    padding: 0.9rem;
    font-size: 1rem;
    color: #fff;
    background: var(--accent);
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s ease;
    margin-top: 0.8rem;
  }

  button[type="submit"]:hover {
    background: var(--accent-hover);
  }

  .back-link {
    display: inline-block;
    margin-top: 1.5rem;
    color: var(--accent);
    text-decoration: none;
    font-size: 0.9rem;
  }

  .back-link:hover {
    text-decoration: underline;
  }

  .error {
    color: #e57373;
    font-size: 0.9rem;
    margin-bottom: 1rem;
  }

  @media (max-width: 420px) {
    .form-container {
      width: 90%;
      padding: 2rem 1.5rem;
    }
  }
</style>
</head>

<body>
  <div class="form-container">
    <h1>Register</h1>

    <?php if(isset($error)): ?>
      <div class="error"><?=$error;?></div>
    <?php endif; ?>

    <form action="<?=site_url('register');?>" method="post" autocomplete="on">
      <div class="form-group">
        <label for="username">Username</label>
        <div class="input-wrapper">
          <input type="text" id="username" name="username" required autocomplete="username">
        </div>
      </div>

      <div class="form-group">
        <label for="email">Email</label>
        <div class="input-wrapper">
          <input type="email" id="email" name="email" required autocomplete="email">
        </div>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <div class="input-wrapper">
          <input type="password" id="password" name="password" required autocomplete="new-password">
          <button type="button" id="togglePassword" class="toggle-password" aria-label="Show password">
            <i class="fa-solid fa-eye-slash"></i>
          </button>
        </div>
      </div>

      <div class="form-group">
        <label for="role">Role</label>
        <select id="role" name="role" required>
          <option value="user">User</option>
          <option value="admin">Admin</option>
        </select>
      </div>

      <button type="submit">Register</button>
    </form>

    <a href="<?=site_url('login');?>" class="back-link">Already have an account? Login</a>
  </div>

<script>
  const toggleBtn = document.getElementById('togglePassword');
  const pwd = document.getElementById('password');
  const icon = toggleBtn.querySelector('i');

  toggleBtn.addEventListener('click', () => {
    const isHidden = pwd.type === 'password';
    pwd.type = isHidden ? 'text' : 'password';
    icon.classList.toggle('fa-eye');
    icon.classList.toggle('fa-eye-slash');
  });
</script>
</body>
</html>
