<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Update User | System Console</title>

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

  <style>
    :root {
      --bg-color: #f5f0fa;
      --card-bg: #ffffff;
      --accent: #b497e8;
      --accent-dark: #9b7edc;
      --text-color: #4a3f60;
      --border-color: #e2d9f3;
    }

    * {
      box-sizing: border-box;
      font-family: "Poppins", sans-serif;
    }

    body {
      background: linear-gradient(135deg, #f6f1ff 0%, #f3e9ff 100%);
      color: var(--text-color);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .form-container {
      background-color: var(--card-bg);
      padding: 2.5rem 3rem;
      width: 400px;
      border-radius: 16px;
      box-shadow: 0 8px 24px rgba(150, 120, 200, 0.15);
      border: 1px solid var(--border-color);
      text-align: center;
      transition: 0.3s ease;
    }

    .form-container:hover {
      box-shadow: 0 12px 30px rgba(150, 120, 200, 0.2);
    }

    h1 {
      font-size: 1.6rem;
      color: var(--accent-dark);
      font-weight: 600;
      margin-bottom: 1.8rem;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 1rem;
    }

    .form-group {
      text-align: left;
    }

    label {
      font-weight: 500;
      font-size: 0.95rem;
      color: var(--text-color);
      margin-bottom: 0.4rem;
      display: block;
    }

    input[type="text"],
    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 0.8rem 1rem;
      border: 1px solid var(--border-color);
      border-radius: 10px;
      background: #faf8ff;
      font-size: 0.95rem;
      color: var(--text-color);
      transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    input:focus {
      outline: none;
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(180, 151, 232, 0.2);
    }

    button[type="submit"] {
      width: 100%;
      padding: 0.9rem;
      background-color: var(--accent);
      color: white;
      border: none;
      border-radius: 10px;
      font-weight: 600;
      font-size: 1rem;
      cursor: pointer;
      transition: background-color 0.3s ease, transform 0.2s ease;
    }

    button[type="submit"]:hover {
      background-color: var(--accent-dark);
      transform: translateY(-2px);
    }

    .back-link {
      display: inline-block;
      margin-top: 1.5rem;
      text-decoration: none;
      color: var(--accent-dark);
      font-weight: 500;
      transition: color 0.2s ease;
    }

    .back-link:hover {
      color: var(--accent);
    }

    @media (max-width: 420px) {
      .form-container {
        width: 90%;
        padding: 2rem;
      }
    }
  </style>
</head>

<body>
  <div class="form-container">
    <h1>Update User</h1>

    <form action="<?= site_url('user/update/'.$user['id']); ?>" method="post">
      <div class="form-group">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" value="<?= html_escape($user['username']); ?>" required>
      </div>

      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= html_escape($user['email']); ?>" required>
      </div>

      <div class="form-group">
        <label for="password">Password (leave blank to keep current)</label>
        <input type="password" id="password" name="password" placeholder="Enter new password (optional)">
      </div>

      <div class="form-group">
        <label for="role">Role</label>
        <input type="text" id="role" name="role" value="<?= html_escape($user['role']); ?>" required>
      </div>

      <button type="submit">Update Record</button>
    </form>

    <a href="<?= site_url('user/show'); ?>" class="back-link">← Back to Dashboard</a>
  </div>
</body>
</html>
