<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>User Data Grid | System Console</title>

  <!-- Fonts + Icons -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    :root {
      --bg-gradient: linear-gradient(135deg, #f9e0f7, #e8d9ff);
      --panel-bg: #ffffff;
      --accent: #d4a5f9;
      --accent-hover: #f2b3e1;
      --logout-color: #f7a8c6;
      --logout-hover: #fbc1d9;
      --text-color: #4a4a4a;
      --input-bg: #f7f5fc;
      --font-main: 'Poppins', sans-serif;
    }

    body {
      background: var(--bg-gradient);
      font-family: var(--font-main);
      display: flex;
      justify-content: center;
      align-items: flex-start;
      min-height: 100vh;
      margin: 0;
      padding: 3rem 1rem;
    }

    .container {
      background-color: var(--panel-bg);
      border-radius: 16px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
      width: 100%;
      max-width: 1000px;
      padding: 2.5rem 3rem;
      position: relative;
    }

    h1 {
      color: var(--accent);
      font-size: 1.8rem;
      text-align: center;
      font-weight: 600;
      margin-bottom: 2rem;
    }

    .header-controls-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1.5rem;
      gap: 1rem;
    }

    /* Search Bar */
    .search-form {
      display: flex;
      align-items: center;
      gap: 0.6rem;
      flex-grow: 1;
      max-width: 400px;
    }

    #searchBox {
      flex: 1;
      padding: 0.8rem 1rem;
      border-radius: 8px;
      background-color: var(--input-bg);
      border: 1px solid #ddd;
      color: var(--text-color);
      font-size: 0.95rem;
      transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    #searchBox:focus {
      border-color: var(--accent);
      box-shadow: 0 0 6px rgba(212, 165, 249, 0.4);
      outline: none;
    }

    .search-btn,
    .create-record-btn {
      padding: 0.8rem 1.2rem;
      border-radius: 8px;
      font-weight: 500;
      border: none;
      background-color: var(--accent);
      color: #fff;
      cursor: pointer;
      transition: background 0.3s ease, transform 0.2s ease;
    }

    .search-btn:hover,
    .create-record-btn:hover {
      background-color: var(--accent-hover);
      transform: translateY(-1px);
    }

    .create-record-btn {
      text-decoration: none;
      display: inline-block;
      text-align: center;
    }

    /* Table Styling */
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 1rem;
      font-size: 0.95rem;
      color: var(--text-color);
    }

    th, td {
      padding: 1rem;
      border-bottom: 1px solid #eee;
      text-align: center;
    }

    th {
      background-color: #f7f5fc;
      color: var(--accent);
      font-weight: 600;
      font-size: 0.9rem;
      text-transform: uppercase;
    }

    tr:hover {
      background-color: #faf7ff;
    }

    /* Action Buttons */
    .action-links a {
      text-decoration: none;
      font-weight: 500;
      margin: 0 0.3rem;
      transition: color 0.3s ease;
    }

    .action-links .edit-link {
      color: var(--accent);
    }

    .action-links .delete-link {
      color: #e57373;
    }

    .action-links a:hover {
      text-decoration: underline;
    }

    /* Logout Button */
    .logout-container {
      position: absolute;
      top: 1.8rem;
      right: 2.5rem;
    }

    .logout-btn {
      background-color: var(--logout-color);
      border: none;
      color: #fff;
      font-weight: 600;
      border-radius: 8px;
      padding: 0.6rem 1.3rem;
      cursor: pointer;
      transition: 0.3s ease;
    }

    .logout-btn:hover {
      background-color: var(--logout-hover);
    }

    /* ✅ Pagination Section - Clean horizontal alignment, no bullets */
    .pagination-container {
      margin-top: 2rem;
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 0.6rem;
    }

    .pagination-container ul {
      list-style: none;
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 0.6rem;
      margin: 0;
      padding: 0;
    }

    .pagination-container li {
      list-style: none;
    }

    .pagination-container a,
    .pagination-container strong {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-width: 60px;
      height: 40px;
      padding: 0 10px;
      color: var(--accent);
      border: 1px solid var(--accent);
      border-radius: 8px;
      text-decoration: none;
      font-weight: 500;
      font-size: 0.9rem;
      transition: all 0.3s ease;
      box-sizing: border-box;
    }

    .pagination-container a:hover {
      background-color: var(--accent);
      color: #fff;
      box-shadow: 0 0 6px rgba(212, 165, 249, 0.3);
    }

    .pagination-container strong {
      background-color: var(--accent);
      color: #fff;
      border-color: var(--accent);
    }

    @media (max-width: 600px) {
      .header-controls-container {
        flex-direction: column;
        align-items: stretch;
      }
      .logout-container {
        position: static;
        text-align: right;
        margin-top: 1rem;
      }
      .pagination-container {
        overflow-x: auto;
        justify-content: flex-start;
      }
    }
  </style>
</head>

<body>
  <div class="container">
    <h1>User Data Grid</h1>

    <?php $current_role = $_SESSION['role'] ?? ''; ?>

    <div class="header-controls-container">
      <form action="<?= site_url('user/show'); ?>" method="get" class="search-form">
        <?php $q = $_GET['q'] ?? ''; ?>
        <input type="text" name="q" placeholder="Search records..." value="<?= html_escape($q); ?>" id="searchBox">
        <button type="submit" class="search-btn"><i class="fa fa-search"></i> Search</button>
      </form>

      <?php if ($current_role === 'admin'): ?>
        <a href="<?= site_url('user/create'); ?>" class="create-record-btn"><i class="fa fa-user-plus"></i> Add User</a>
      <?php endif; ?>
    </div>

    <div class="table-responsive">
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Role</th>
            <?php if ($current_role === 'admin'): ?>
              <th>Action</th>
            <?php endif; ?>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($user) && is_array($user)): ?>
            <?php foreach ($user as $u): ?>
              <tr>
                <td><?= html_escape($u['id']); ?></td>
                <td><?= html_escape($u['username']); ?></td>
                <td><?= html_escape($u['email']); ?></td>
                <td><?= html_escape($u['role']); ?></td>
                <?php if ($current_role === 'admin'): ?>
                  <td class="action-links">
                    <a href="<?= site_url('user/update/' . $u['id']); ?>" class="edit-link"><i class="fa fa-pen"></i> Edit</a>
                    <a href="<?= site_url('user/delete/' . $u['id']); ?>" class="delete-link"
                      onclick="return confirm('Are you sure you want to delete this record?');">
                      <i class="fa fa-trash"></i> Delete
                    </a>
                  </td>
                <?php endif; ?>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="<?= $current_role === 'admin' ? 5 : 4; ?>">No user records found.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div class="pagination-container">
      <?php if (isset($page)) echo $page; ?>
    </div>

    <!-- Logout -->
    <div class="logout-container">
      <?php if (isset($_SESSION['user_id'])): ?>
      <form action="<?= site_url('logout'); ?>" method="post">
        <button type="submit" class="logout-btn"><i class="fa fa-right-from-bracket"></i> Logout</button>
      </form>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>
