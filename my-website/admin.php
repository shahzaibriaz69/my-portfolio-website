<?php
require_once 'config.php';

// ── Login / Logout ────────────────────────────────────────────
if (isset($_POST['login'])) {
    if ($_POST['username'] === ADMIN_USER && $_POST['password'] === ADMIN_PASS) {
        $_SESSION['admin_logged_in'] = true;
        header('Location: admin.php');
        exit;
    } else {
        $loginError = 'Invalid credentials. Please try again.';
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}

// ── Show Login if not logged in ───────────────────────────────
if (!isLoggedIn()) {
    $error = isset($loginError) ? $loginError : '';
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Admin Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'DM Sans', sans-serif; background: #0a0a0a; color: #f0ece4; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
    .box { background: #141414; border: 1px solid rgba(255,255,255,0.08); border-radius: 6px; padding: 3rem; width: 100%; max-width: 420px; position: relative; overflow: hidden; }
    .box::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 2px; background: linear-gradient(90deg, #c9a96e, transparent); }
    h1 { font-family: 'Playfair Display', serif; font-size: 1.8rem; margin-bottom: 0.4rem; }
    .sub { color: #888; font-size: 0.85rem; margin-bottom: 2rem; font-weight: 300; }
    label { display: block; font-size: 0.78rem; letter-spacing: 0.1em; text-transform: uppercase; color: #888; margin-bottom: 0.4rem; font-weight: 500; }
    input { width: 100%; background: #0a0a0a; border: 1px solid rgba(255,255,255,0.1); border-radius: 3px; padding: 0.8rem 1rem; color: #f0ece4; font-size: 0.95rem; margin-bottom: 1.2rem; font-family: 'DM Sans', sans-serif; }
    input:focus { outline: none; border-color: #c9a96e; }
    .btn { width: 100%; background: #c9a96e; color: #0a0a0a; border: none; padding: 0.9rem; border-radius: 3px; font-size: 0.9rem; font-weight: 600; cursor: pointer; font-family: 'DM Sans', sans-serif; }
    .btn:hover { opacity: 0.85; }
    .err { background: rgba(220,50,50,0.1); border: 1px solid rgba(220,50,50,0.3); color: #ff8080; padding: 0.8rem 1rem; border-radius: 3px; font-size: 0.85rem; margin-bottom: 1.2rem; }
    .back { display: block; text-align: center; margin-top: 1.2rem; color: #888; text-decoration: none; font-size: 0.82rem; }
    .back:hover { color: #c9a96e; }
    </style>
    </head>
    <body>
    <div class="box">
        <h1>Admin Panel</h1>
        <p class="sub">Sign in to manage your portfolio</p>
        <?php if ($error): ?>
        <div class="err"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <form method="POST">
            <label>Username</label>
            <input type="text" name="username" required autofocus>
            <label>Password</label>
            <input type="password" name="password" required>
            <button type="submit" name="login" class="btn">Sign In</button>
        </form>
        <a href="index.php" class="back">Back to website</a>
    </div>
    </body>
    </html>
    <?php
    exit;
}

// ── Database ──────────────────────────────────────────────────
$db  = getDB();
$msg = '';
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'dashboard';

// ── Handle POST Actions ───────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ADD SERVICE
    if (isset($_POST['add_service'])) {
        $icon = trim($_POST['s_icon']);
        if ($icon === '') {
            $icon = 'star';
        }
        $stmt = $db->prepare("INSERT INTO services (title, description, icon, price, sort_order) VALUES (?,?,?,?,?)");
        $stmt->execute([
            trim($_POST['s_title']),
            trim($_POST['s_desc']),
            $icon,
            trim($_POST['s_price']),
            (int) $_POST['s_sort']
        ]);
        $msg = 'Service added successfully!';
        $tab = 'services';
    }

    // EDIT SERVICE
    if (isset($_POST['edit_service'])) {
        $icon = trim($_POST['s_icon']);
        if ($icon === '') {
            $icon = 'star';
        }
        $stmt = $db->prepare("UPDATE services SET title=?, description=?, icon=?, price=?, sort_order=? WHERE id=?");
        $stmt->execute([
            trim($_POST['s_title']),
            trim($_POST['s_desc']),
            $icon,
            trim($_POST['s_price']),
            (int) $_POST['s_sort'],
            (int) $_POST['s_id']
        ]);
        $msg = 'Service updated!';
        $tab = 'services';
    }

    // DELETE SERVICE
    if (isset($_POST['del_service'])) {
        $stmt = $db->prepare("DELETE FROM services WHERE id=?");
        $stmt->execute([(int) $_POST['s_id']]);
        $msg = 'Service deleted.';
        $tab = 'services';
    }

    // ADD PROJECT
    if (isset($_POST['add_project'])) {
        $imgName = '';
        if (!empty($_FILES['p_image']['name'])) {
            $ext     = strtolower(pathinfo($_FILES['p_image']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (in_array($ext, $allowed)) {
                $imgName = uniqid() . '.' . $ext;
                move_uploaded_file($_FILES['p_image']['tmp_name'], UPLOAD_DIR . $imgName);
            }
        }
        $stmt = $db->prepare("INSERT INTO projects (title, description, category, image, link, tags, sort_order) VALUES (?,?,?,?,?,?,?)");
        $stmt->execute([
            trim($_POST['p_title']),
            trim($_POST['p_desc']),
            trim($_POST['p_cat']),
            $imgName,
            trim($_POST['p_link']),
            trim($_POST['p_tags']),
            (int) $_POST['p_sort']
        ]);
        $msg = 'Project added successfully!';
        $tab = 'projects';
    }

    // EDIT PROJECT
    if (isset($_POST['edit_project'])) {
        $imgName = isset($_POST['p_old_image']) ? $_POST['p_old_image'] : '';
        if (!empty($_FILES['p_image']['name'])) {
            $ext     = strtolower(pathinfo($_FILES['p_image']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (in_array($ext, $allowed)) {
                if ($imgName !== '' && file_exists(UPLOAD_DIR . $imgName)) {
                    unlink(UPLOAD_DIR . $imgName);
                }
                $imgName = uniqid() . '.' . $ext;
                move_uploaded_file($_FILES['p_image']['tmp_name'], UPLOAD_DIR . $imgName);
            }
        }
        $stmt = $db->prepare("UPDATE projects SET title=?, description=?, category=?, image=?, link=?, tags=?, sort_order=? WHERE id=?");
        $stmt->execute([
            trim($_POST['p_title']),
            trim($_POST['p_desc']),
            trim($_POST['p_cat']),
            $imgName,
            trim($_POST['p_link']),
            trim($_POST['p_tags']),
            (int) $_POST['p_sort'],
            (int) $_POST['p_id']
        ]);
        $msg = 'Project updated!';
        $tab = 'projects';
    }

    // DELETE PROJECT
    if (isset($_POST['del_project'])) {
        $pid  = (int) $_POST['p_id'];
        $stmt = $db->prepare("SELECT image FROM projects WHERE id=?");
        $stmt->execute([$pid]);
        $row = $stmt->fetch();
        if ($row && $row['image'] !== '' && file_exists(UPLOAD_DIR . $row['image'])) {
            unlink(UPLOAD_DIR . $row['image']);
        }
        $del = $db->prepare("DELETE FROM projects WHERE id=?");
        $del->execute([$pid]);
        $msg = 'Project deleted.';
        $tab = 'projects';
    }

    // SAVE SETTINGS
    if (isset($_POST['save_settings'])) {
        $fields = ['hero_name', 'hero_title', 'hero_bio', 'about_text', 'email', 'phone', 'location', 'twitter', 'linkedin', 'github', 'instagram', 'primary_color'];
        foreach ($fields as $f) {
            if (isset($_POST[$f])) {
                setSetting($f, trim($_POST[$f]));
            }
        }
        $msg = 'Settings saved!';
        $tab = 'settings';
    }
}

// ── Fetch Data ────────────────────────────────────────────────
$services    = $db->query("SELECT * FROM services ORDER BY sort_order, id")->fetchAll();
$projects    = $db->query("SELECT * FROM projects ORDER BY sort_order, id")->fetchAll();
$editService = null;
$editProject = null;

if (isset($_GET['edit_s'])) {
    $stmt = $db->prepare("SELECT * FROM services WHERE id=?");
    $stmt->execute([(int) $_GET['edit_s']]);
    $editService = $stmt->fetch();
    $tab = 'services';
}

if (isset($_GET['edit_p'])) {
    $stmt = $db->prepare("SELECT * FROM projects WHERE id=?");
    $stmt->execute([(int) $_GET['edit_p']]);
    $editProject = $stmt->fetch();
    $tab = 'projects';
}

$siteName = getSetting('hero_name');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Panel</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<style>
:root {
    --accent: #c9a96e;
    --bg:     #0a0a0a;
    --bg2:    #111111;
    --bg3:    #1a1a1a;
    --card:   #141414;
    --border: rgba(255,255,255,0.08);
    --text:   #f0ece4;
    --muted:  #888888;
}
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: 'DM Sans', sans-serif; background: var(--bg2); color: var(--text); display: flex; min-height: 100vh; }

.sidebar { width: 240px; background: var(--bg); border-right: 1px solid var(--border); display: flex; flex-direction: column; position: fixed; top: 0; left: 0; height: 100vh; z-index: 10; }
.sb-logo { padding: 1.8rem 1.5rem; border-bottom: 1px solid var(--border); }
.sb-logo span { font-family: 'Playfair Display', serif; font-size: 1.2rem; color: var(--accent); display: block; }
.sb-logo small { font-size: 0.72rem; color: var(--muted); letter-spacing: 0.05em; margin-top: 0.2rem; display: block; }
.sb-nav { padding: 1.5rem 0; flex: 1; }
.sb-link { display: flex; align-items: center; gap: 0.7rem; padding: 0.75rem 1.5rem; color: var(--muted); text-decoration: none; font-size: 0.88rem; border-left: 2px solid transparent; transition: all 0.2s; }
.sb-link:hover, .sb-link.active { color: var(--text); background: rgba(201,169,110,0.06); border-left-color: var(--accent); }
.sb-link.active { color: var(--accent); }
.sb-footer { padding: 1.5rem; border-top: 1px solid var(--border); }
.sb-footer a { color: var(--muted); text-decoration: none; font-size: 0.8rem; }
.sb-footer a:hover { color: var(--accent); }

.main { margin-left: 240px; flex: 1; padding: 2.5rem; }
.page-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; padding-bottom: 1.5rem; border-bottom: 1px solid var(--border); }
.page-title { font-family: 'Playfair Display', serif; font-size: 1.6rem; font-weight: 700; }
.page-sub { color: var(--muted); font-size: 0.82rem; margin-top: 0.3rem; }

.alert { background: rgba(201,169,110,0.1); border: 1px solid rgba(201,169,110,0.3); color: var(--accent); padding: 0.9rem 1.2rem; border-radius: 4px; margin-bottom: 1.5rem; font-size: 0.88rem; }

.card { background: var(--card); border: 1px solid var(--border); border-radius: 4px; overflow: hidden; margin-bottom: 1.5rem; }
.card-head { padding: 1.2rem 1.5rem; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; }
.card-head h3 { font-size: 0.95rem; font-weight: 600; }
.card-body { padding: 1.5rem; }

.grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; }

.stats-bar { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; margin-bottom: 1.5rem; }
.stat-card { background: var(--card); border: 1px solid var(--border); border-radius: 4px; padding: 1.5rem; border-top: 2px solid var(--accent); }
.stat-num { font-family: 'Playfair Display', serif; font-size: 2.5rem; font-weight: 700; color: var(--accent); line-height: 1; }
.stat-lbl { font-size: 0.78rem; color: var(--muted); text-transform: uppercase; letter-spacing: 0.1em; margin-top: 0.4rem; }

.form-group { margin-bottom: 1.2rem; }
label { display: block; font-size: 0.75rem; letter-spacing: 0.1em; text-transform: uppercase; color: var(--muted); margin-bottom: 0.4rem; font-weight: 500; }
input[type="text"],
input[type="email"],
input[type="url"],
input[type="number"],
input[type="color"],
textarea {
    width: 100%;
    background: var(--bg3);
    border: 1px solid var(--border);
    border-radius: 3px;
    padding: 0.7rem 0.9rem;
    color: var(--text);
    font-size: 0.9rem;
    font-family: 'DM Sans', sans-serif;
    transition: border-color 0.2s;
}
input:focus, textarea:focus { outline: none; border-color: var(--accent); }
textarea { resize: vertical; min-height: 100px; }
input[type="color"] { padding: 0.4rem; height: 40px; cursor: pointer; }
input[type="file"] { width: 100%; background: var(--bg3); border: 1px solid var(--border); border-radius: 3px; padding: 0.5rem; color: var(--muted); font-size: 0.85rem; }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }

.btn { padding: 0.65rem 1.4rem; border-radius: 3px; font-size: 0.85rem; font-weight: 600; cursor: pointer; border: none; font-family: 'DM Sans', sans-serif; letter-spacing: 0.04em; transition: all 0.2s; text-decoration: none; display: inline-flex; align-items: center; gap: 0.4rem; }
.btn-accent { background: var(--accent); color: var(--bg); }
.btn-accent:hover { opacity: 0.85; }
.btn-ghost { background: transparent; color: var(--muted); border: 1px solid var(--border); }
.btn-ghost:hover { border-color: var(--accent); color: var(--accent); }
.btn-danger { background: rgba(220,50,50,0.1); color: #ff8080; border: 1px solid rgba(220,50,50,0.2); }
.btn-danger:hover { background: rgba(220,50,50,0.2); }
.btn-sm { padding: 0.4rem 0.9rem; font-size: 0.78rem; }
.btn-group { display: flex; gap: 0.5rem; flex-wrap: wrap; }

.tbl { width: 100%; border-collapse: collapse; font-size: 0.88rem; }
.tbl th { padding: 0.7rem 1rem; text-align: left; font-size: 0.7rem; letter-spacing: 0.1em; text-transform: uppercase; color: var(--muted); border-bottom: 1px solid var(--border); font-weight: 600; }
.tbl td { padding: 0.9rem 1rem; border-bottom: 1px solid rgba(255,255,255,0.04); vertical-align: middle; }
.tbl tr:last-child td { border-bottom: none; }
.tbl tr:hover td { background: rgba(255,255,255,0.02); }
.badge { background: rgba(201,169,110,0.1); color: var(--accent); padding: 0.2rem 0.6rem; border-radius: 2px; font-size: 0.72rem; letter-spacing: 0.05em; font-weight: 600; }
.empty-td { text-align: center; color: var(--muted); padding: 2.5rem !important; font-size: 0.9rem; }

.settings-section { margin-bottom: 2rem; }
.settings-section h4 { font-size: 0.78rem; letter-spacing: 0.15em; text-transform: uppercase; color: var(--accent); margin-bottom: 1rem; font-weight: 600; padding-bottom: 0.5rem; border-bottom: 1px solid var(--border); }
</style>
</head>
<body>

<aside class="sidebar">
    <div class="sb-logo">
        <span><?php echo htmlspecialchars($siteName); ?></span>
        <small>Portfolio Admin</small>
    </div>
    <nav class="sb-nav">
        <a href="?tab=dashboard" class="sb-link <?php echo ($tab === 'dashboard') ? 'active' : ''; ?>">Dashboard</a>
        <a href="?tab=services"  class="sb-link <?php echo ($tab === 'services')  ? 'active' : ''; ?>">Services</a>
        <a href="?tab=projects"  class="sb-link <?php echo ($tab === 'projects')  ? 'active' : ''; ?>">Work / Projects</a>
        <a href="?tab=settings"  class="sb-link <?php echo ($tab === 'settings')  ? 'active' : ''; ?>">Site Settings</a>
        <a href="index.php" target="_blank" class="sb-link">View Website</a>
    </nav>
    <div class="sb-footer">
        <a href="?logout=1">Sign Out</a>
    </div>
</aside>

<main class="main">

<?php if ($msg !== ''): ?>
<div class="alert"><?php echo htmlspecialchars($msg); ?></div>
<?php endif; ?>

<?php if ($tab === 'dashboard'): ?>

<div class="page-head">
    <div>
        <div class="page-title">Dashboard</div>
        <div class="page-sub">Welcome back! Overview of your portfolio.</div>
    </div>
</div>
<div class="stats-bar">
    <div class="stat-card">
        <div class="stat-num"><?php echo count($services); ?></div>
        <div class="stat-lbl">Services</div>
    </div>
    <div class="stat-card">
        <div class="stat-num"><?php echo count($projects); ?></div>
        <div class="stat-lbl">Projects</div>
    </div>
    <div class="stat-card">
        <div class="stat-num">ON</div>
        <div class="stat-lbl">Site Status</div>
    </div>
</div>
<div class="grid-2">
    <div class="card">
        <div class="card-head"><h3>Quick Actions</h3></div>
        <div class="card-body">
            <div class="btn-group" style="flex-direction:column">
                <a href="?tab=services" class="btn btn-ghost">Add New Service</a>
                <a href="?tab=projects" class="btn btn-ghost">Add New Project</a>
                <a href="?tab=settings" class="btn btn-ghost">Edit Site Info</a>
                <a href="index.php" target="_blank" class="btn btn-accent">View Live Website</a>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-head"><h3>Recent Projects</h3></div>
        <div class="card-body">
            <?php if (empty($projects)): ?>
                <p style="color:var(--muted);font-size:0.85rem">No projects yet. <a href="?tab=projects" style="color:var(--accent)">Add one</a></p>
            <?php else: ?>
                <?php foreach (array_slice($projects, 0, 5) as $p): ?>
                <div style="padding:0.5rem 0;border-bottom:1px solid var(--border);font-size:0.85rem;display:flex;justify-content:space-between;align-items:center">
                    <span><?php echo htmlspecialchars($p['title']); ?></span>
                    <?php if ($p['category'] !== ''): ?>
                    <span class="badge"><?php echo htmlspecialchars($p['category']); ?></span>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php elseif ($tab === 'services'): ?>

<div class="page-head">
    <div>
        <div class="page-title">Services</div>
        <div class="page-sub">Manage the services you offer</div>
    </div>
</div>
<div class="grid-2">

    <div class="card">
        <div class="card-head">
            <h3><?php echo $editService ? 'Edit Service' : 'Add New Service'; ?></h3>
        </div>
        <div class="card-body">
            <form method="POST">
                <?php if ($editService): ?>
                <input type="hidden" name="s_id" value="<?php echo (int) $editService['id']; ?>">
                <?php endif; ?>
                <div class="form-group">
                    <label>Service Title</label>
                    <input type="text" name="s_title" required placeholder="e.g. Web Development"
                        value="<?php echo htmlspecialchars($editService ? $editService['title'] : ''); ?>">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Icon (Emoji)</label>
                        <input type="text" name="s_icon" placeholder="e.g. laptop"
                            value="<?php echo htmlspecialchars($editService ? $editService['icon'] : ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>Starting Price</label>
                        <input type="text" name="s_price" placeholder="e.g. $500"
                            value="<?php echo htmlspecialchars($editService ? $editService['price'] : ''); ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="s_desc" placeholder="Describe this service..."><?php echo htmlspecialchars($editService ? $editService['description'] : ''); ?></textarea>
                </div>
                <div class="form-group">
                    <label>Sort Order</label>
                    <input type="number" name="s_sort" value="<?php echo $editService ? (int) $editService['sort_order'] : 0; ?>">
                </div>
                <div class="btn-group">
                    <?php if ($editService): ?>
                        <button type="submit" name="edit_service" class="btn btn-accent">Save Changes</button>
                        <a href="?tab=services" class="btn btn-ghost">Cancel</a>
                    <?php else: ?>
                        <button type="submit" name="add_service" class="btn btn-accent">Add Service</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <h3>All Services</h3>
            <span class="badge"><?php echo count($services); ?></span>
        </div>
        <table class="tbl">
            <thead>
                <tr>
                    <th>Icon</th>
                    <th>Title</th>
                    <th>Price</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($services)): ?>
                <tr><td colspan="4" class="empty-td">No services yet. Add your first one!</td></tr>
                <?php else: ?>
                <?php foreach ($services as $s): ?>
                <tr>
                    <td><?php echo htmlspecialchars($s['icon']); ?></td>
                    <td><?php echo htmlspecialchars($s['title']); ?></td>
                    <td>
                        <?php if ($s['price'] !== ''): ?>
                        <span class="badge"><?php echo htmlspecialchars($s['price']); ?></span>
                        <?php else: ?>
                        <span style="color:var(--muted)">-</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="btn-group">
                            <a href="?tab=services&edit_s=<?php echo (int) $s['id']; ?>" class="btn btn-ghost btn-sm">Edit</a>
                            <form method="POST" onsubmit="return confirm('Delete this service?')">
                                <input type="hidden" name="s_id" value="<?php echo (int) $s['id']; ?>">
                                <button type="submit" name="del_service" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<?php elseif ($tab === 'projects'): ?>

<div class="page-head">
    <div>
        <div class="page-title">Work / Projects</div>
        <div class="page-sub">Showcase your best work</div>
    </div>
</div>

<div class="card">
    <div class="card-head">
        <h3><?php echo $editProject ? 'Edit Project' : 'Add New Project'; ?></h3>
    </div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <?php if ($editProject): ?>
            <input type="hidden" name="p_id" value="<?php echo (int) $editProject['id']; ?>">
            <input type="hidden" name="p_old_image" value="<?php echo htmlspecialchars($editProject['image']); ?>">
            <?php endif; ?>
            <div class="form-row">
                <div class="form-group">
                    <label>Project Title</label>
                    <input type="text" name="p_title" required placeholder="My Awesome Project"
                        value="<?php echo htmlspecialchars($editProject ? $editProject['title'] : ''); ?>">
                </div>
                <div class="form-group">
                    <label>Category</label>
                    <input type="text" name="p_cat" placeholder="Web Design, Branding..."
                        value="<?php echo htmlspecialchars($editProject ? $editProject['category'] : ''); ?>">
                </div>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="p_desc" placeholder="Describe the project..."><?php echo htmlspecialchars($editProject ? $editProject['description'] : ''); ?></textarea>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Project Link (URL)</label>
                    <input type="url" name="p_link" placeholder="https://..."
                        value="<?php echo htmlspecialchars($editProject ? $editProject['link'] : ''); ?>">
                </div>
                <div class="form-group">
                    <label>Tags (comma separated)</label>
                    <input type="text" name="p_tags" placeholder="PHP, Laravel, MySQL"
                        value="<?php echo htmlspecialchars($editProject ? $editProject['tags'] : ''); ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Thumbnail Image</label>
                    <input type="file" name="p_image" accept="image/*">
                    <?php if ($editProject && $editProject['image'] !== ''): ?>
                    <small style="color:var(--muted);font-size:0.75rem;margin-top:0.3rem;display:block">
                        Current: <?php echo htmlspecialchars($editProject['image']); ?>
                    </small>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label>Sort Order</label>
                    <input type="number" name="p_sort" value="<?php echo $editProject ? (int) $editProject['sort_order'] : 0; ?>">
                </div>
            </div>
            <div class="btn-group">
                <?php if ($editProject): ?>
                    <button type="submit" name="edit_project" class="btn btn-accent">Save Changes</button>
                    <a href="?tab=projects" class="btn btn-ghost">Cancel</a>
                <?php else: ?>
                    <button type="submit" name="add_project" class="btn btn-accent">Add Project</button>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-head">
        <h3>All Projects</h3>
        <span class="badge"><?php echo count($projects); ?></span>
    </div>
    <table class="tbl">
        <thead>
            <tr>
                <th>Title</th>
                <th>Category</th>
                <th>Tags</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($projects)): ?>
            <tr><td colspan="5" class="empty-td">No projects yet. Add your first one!</td></tr>
            <?php else: ?>
            <?php foreach ($projects as $p): ?>
            <tr>
                <td><strong><?php echo htmlspecialchars($p['title']); ?></strong></td>
                <td>
                    <?php if ($p['category'] !== ''): ?>
                    <span class="badge"><?php echo htmlspecialchars($p['category']); ?></span>
                    <?php else: ?>
                    <span style="color:var(--muted)">-</span>
                    <?php endif; ?>
                </td>
                <td style="color:var(--muted);font-size:0.8rem">
                    <?php echo htmlspecialchars(substr($p['tags'], 0, 40)); ?>
                </td>
                <td><?php echo ($p['image'] !== '') ? 'Yes' : '-'; ?></td>
                <td>
                    <div class="btn-group">
                        <a href="?tab=projects&edit_p=<?php echo (int) $p['id']; ?>" class="btn btn-ghost btn-sm">Edit</a>
                        <form method="POST" onsubmit="return confirm('Delete this project?')">
                            <input type="hidden" name="p_id" value="<?php echo (int) $p['id']; ?>">
                            <button type="submit" name="del_project" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php elseif ($tab === 'settings'): ?>

<div class="page-head">
    <div>
        <div class="page-title">Site Settings</div>
        <div class="page-sub">Customize your portfolio information</div>
    </div>
</div>
<div class="card">
    <div class="card-body">
        <form method="POST">
            <div class="settings-section">
                <h4>Personal Information</h4>
                <div class="form-row">
                    <div class="form-group">
                        <label>Your Name</label>
                        <input type="text" name="hero_name" value="<?php echo htmlspecialchars(getSetting('hero_name')); ?>">
                    </div>
                    <div class="form-group">
                        <label>Professional Title</label>
                        <input type="text" name="hero_title" value="<?php echo htmlspecialchars(getSetting('hero_title')); ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label>Hero Tagline / Bio</label>
                    <textarea name="hero_bio"><?php echo htmlspecialchars(getSetting('hero_bio')); ?></textarea>
                </div>
                <div class="form-group">
                    <label>About Me (Longer Text)</label>
                    <textarea name="about_text"><?php echo htmlspecialchars(getSetting('about_text')); ?></textarea>
                </div>
            </div>
            <div class="settings-section">
                <h4>Contact Details</h4>
                <div class="form-row">
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars(getSetting('email')); ?>">
                    </div>
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="text" name="phone" value="<?php echo htmlspecialchars(getSetting('phone')); ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label>Location</label>
                    <input type="text" name="location" value="<?php echo htmlspecialchars(getSetting('location')); ?>">
                </div>
            </div>
            <div class="settings-section">
                <h4>Social Media Links</h4>
                <div class="form-row">
                    <div class="form-group">
                        <label>Twitter / X URL</label>
                        <input type="url" name="twitter" value="<?php echo htmlspecialchars(getSetting('twitter')); ?>">
                    </div>
                    <div class="form-group">
                        <label>LinkedIn URL</label>
                        <input type="url" name="linkedin" value="<?php echo htmlspecialchars(getSetting('linkedin')); ?>">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>GitHub URL</label>
                        <input type="url" name="github" value="<?php echo htmlspecialchars(getSetting('github')); ?>">
                    </div>
                    <div class="form-group">
                        <label>Instagram URL</label>
                        <input type="url" name="instagram" value="<?php echo htmlspecialchars(getSetting('instagram')); ?>">
                    </div>
                </div>
            </div>
            <div class="settings-section">
                <h4>Design</h4>
                <div class="form-group" style="max-width:200px">
                    <label>Accent Color</label>
                    <?php
                    $accentColor = getSetting('primary_color');
                    if ($accentColor === '') {
                        $accentColor = '#c9a96e';
                    }
                    ?>
                    <input type="color" name="primary_color" value="<?php echo htmlspecialchars($accentColor); ?>">
                </div>
            </div>
            <button type="submit" name="save_settings" class="btn btn-accent">Save All Settings</button>
        </form>
    </div>
</div>

<?php endif; ?>

</main>
</body>
</html>