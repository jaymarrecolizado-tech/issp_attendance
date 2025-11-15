<?php
declare(strict_types=1);
require __DIR__ . '/../src/bootstrap.php';
$route = $_GET['route'] ?? 'home';
if ($route === 'login') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        if (csrf_check($_POST['csrf'] ?? '') && throttle('login', 5, 60) && captcha_check($_POST['captcha'] ?? '')) {
            if (Auth::login($email, $password)) {
                redirect_home();
            }
        }
    }
    render('login', ['title' => 'Sign In']);
    exit;
}
if ($route === 'logout') {
    Auth::logout();
    redirect_home();
}
if ($route === 'admin') {
    Auth::requireRole('admin');
    $countUsers = Database::query('SELECT COUNT(*) c FROM users')->fetch(PDO::FETCH_ASSOC)['c'];
    $countEvents = Database::query('SELECT COUNT(*) c FROM events')->fetch(PDO::FETCH_ASSOC)['c'];
    $countAttendance = Database::query('SELECT COUNT(*) c FROM attendance')->fetch(PDO::FETCH_ASSOC)['c'];
    render('admin_dashboard', ['title' => 'Admin Dashboard', 'countUsers' => (int)$countUsers, 'countEvents' => (int)$countEvents, 'countAttendance' => (int)$countAttendance]);
    exit;
}
if ($route === 'audit') {
    Auth::requireRole('admin');
    $logs = Database::query('SELECT a.*, u.name FROM audit_logs a LEFT JOIN users u ON a.actor_id=u.id ORDER BY a.created_at DESC LIMIT 200')->fetchAll(PDO::FETCH_ASSOC);
    render('admin_audit', ['title' => 'Audit Logs', 'logs' => $logs]);
    exit;
}
if ($route === 'admin_create_organizer') {
    Auth::requireRole('admin');
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check($_POST['csrf'] ?? '')) {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        if ($name !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($password) >= 8) {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            Database::exec('INSERT INTO users(name,email,password_hash,role) VALUES(?,?,?,?)', [$name, $email, $hash, 'organizer']);
            Database::exec('INSERT INTO audit_logs(actor_id,actor_role,action,details,created_at) VALUES(?,?,?,?,NOW())', [Auth::user()['id'], 'admin', 'organizer_create', json_encode(['email' => $email])]);
        }
    }
    redirect_route('admin');
}
if ($route === 'setup_admin') {
    $exists = Database::query("SELECT COUNT(*) c FROM users WHERE role='admin'")->fetch(PDO::FETCH_ASSOC);
    if ((int)$exists['c'] > 0) { redirect_route('login'); }
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check($_POST['csrf'] ?? '')) {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        if ($name !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($password) >= 8) {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            Database::exec('INSERT INTO users(name,email,password_hash,role) VALUES(?,?,?,?)', [$name, $email, $hash, 'admin']);
            redirect_route('login');
        }
    }
    render('setup_admin', ['title' => 'Setup Admin']);
    exit;
}
if ($route === 'admin_events') {
    Auth::requireRole('admin');
    $events = Database::query('SELECT * FROM events ORDER BY start_date DESC')->fetchAll(PDO::FETCH_ASSOC);
    $types = Database::query('SELECT * FROM attendance_types ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);
    $fields = Database::query('SELECT * FROM event_fields ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);
    render('admin_events', ['title' => 'Events', 'events' => $events, 'types' => $types, 'fields' => $fields]);
    exit;
}
if ($route === 'admin_event_save') {
    Auth::requireRole('admin');
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check($_POST['csrf'] ?? '')) {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $start = trim($_POST['start_date'] ?? '');
        $end = trim($_POST['end_date'] ?? '');
        if ($id > 0) {
            Database::exec('UPDATE events SET name=?, category=?, start_date=?, end_date=? WHERE id=?', [$name, $category, $start, $end, $id]);
            Database::exec('INSERT INTO audit_logs(actor_id,actor_role,action,details,created_at) VALUES(?,?,?,?,NOW())', [Auth::user()['id'], 'admin', 'event_update', json_encode(['id' => $id])]);
        } else {
            Database::exec('INSERT INTO events(name, category, start_date, end_date) VALUES(?,?,?,?)', [$name, $category, $start, $end]);
            Database::exec('INSERT INTO audit_logs(actor_id,actor_role,action,details,created_at) VALUES(?,?,?,?,NOW())', [Auth::user()['id'], 'admin', 'event_create', json_encode(['name' => $name])]);
        }
    }
    redirect_route('admin_events');
}
if ($route === 'admin_event_delete') {
    Auth::requireRole('admin');
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check($_POST['csrf'] ?? '')) {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            Database::exec('DELETE FROM events WHERE id=?', [$id]);
            Database::exec('INSERT INTO audit_logs(actor_id,actor_role,action,details,created_at) VALUES(?,?,?,?,NOW())', [Auth::user()['id'], 'admin', 'event_delete', json_encode(['id' => $id])]);
        }
    }
    redirect_route('admin_events');
}
if ($route === 'admin_type_save') {
    Auth::requireRole('admin');
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check($_POST['csrf'] ?? '')) {
        $name = trim($_POST['name'] ?? '');
        if ($name !== '') { Database::exec('INSERT IGNORE INTO attendance_types(name) VALUES(?)', [$name]); }
        if ($name !== '') { Database::exec('INSERT INTO audit_logs(actor_id,actor_role,action,details,created_at) VALUES(?,?,?,?,NOW())', [Auth::user()['id'], 'admin', 'type_create', json_encode(['name' => $name])]); }
    }
    redirect_route('admin_events');
}
if ($route === 'admin_field_save') {
    Auth::requireRole('admin');
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check($_POST['csrf'] ?? '')) {
        $name = trim($_POST['name'] ?? '');
        $type = trim($_POST['type'] ?? 'text');
        $options = trim($_POST['options'] ?? '');
        $eventId = (int)($_POST['event_id'] ?? 0);
        if ($name !== '' && in_array($type, ['text','number','date','select'], true)) {
            Database::exec('INSERT INTO event_fields(name,type,options,event_id) VALUES(?,?,?,?)', [$name, $type, $options !== '' ? $options : null, $eventId > 0 ? $eventId : null]);
            Database::exec('INSERT INTO audit_logs(actor_id,actor_role,action,details,created_at) VALUES(?,?,?,?,NOW())', [Auth::user()['id'], 'admin', 'field_create', json_encode(['name' => $name, 'type' => $type])]);
        }
    }
    redirect_route('admin_events');
}
if ($route === 'register') {
    $events = Database::query('SELECT * FROM events WHERE start_date >= CURDATE() ORDER BY start_date')->fetchAll(PDO::FETCH_ASSOC);
    $globalFields = Database::query('SELECT * FROM event_fields WHERE event_id IS NULL ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);
    render('register_event', ['title' => 'Pre-Register', 'events' => $events, 'globalFields' => $globalFields]);
    exit;
}
if ($route === 'register_submit') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check($_POST['csrf'] ?? '') && throttle('register', 5, 60) && captcha_check($_POST['captcha'] ?? '')) {
        $eventId = (int)($_POST['event_id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $department = trim($_POST['department'] ?? '');
        $position = trim($_POST['position'] ?? '');
        $ev = Database::query('SELECT id FROM events WHERE id=?', [$eventId])->fetch(PDO::FETCH_ASSOC);
        if (!$ev || $name === '' || $email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) { header('Location: /index.php?route=register'); exit; }
        $user = Database::query('SELECT id FROM users WHERE email=?', [$email])->fetch(PDO::FETCH_ASSOC);
        if (!$user) {
            $hash = password_hash(bin2hex(random_bytes(8)), PASSWORD_BCRYPT);
            Database::exec('INSERT INTO users(name,email,password_hash,role,department,position) VALUES(?,?,?,?,?,?)', [$name, $email, $hash, 'user', $department, $position]);
            $userId = (int)Database::lastInsertId();
        } else {
            $userId = (int)$user['id'];
        }
        $token = bin2hex(random_bytes(16));
        Database::exec('INSERT INTO registrations(user_id,event_id,qr_token) VALUES(?,?,?)', [$userId, $eventId, $token]);
        $regId = (int)Database::lastInsertId();
        $fields = $_POST['fields'] ?? [];
        if (is_array($fields)) {
            foreach ($fields as $fid => $val) {
                $fidInt = (int)$fid; $valStr = is_array($val) ? implode(',', $val) : trim((string)$val);
                if ($fidInt > 0) {
                    Database::exec('INSERT INTO registration_field_values(registration_id,field_id,value) VALUES(?,?,?)', [$regId, $fidInt, $valStr !== '' ? $valStr : null]);
                }
            }
        }
        $url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . '/index.php?route=register_token&token=' . urlencode($token);
        send_mail($email, 'Registration Confirmation', '<p>Your registration is confirmed.</p><p>QR Token: ' . e($token) . '</p><p><a href="' . e($url) . '">View QR</a></p>');
        render('registration_success', ['title' => 'Registration Success', 'token' => $token, 'reg_id' => $regId]);
        exit;
    }
    redirect_route('register');
}
if ($route === 'event_fields_json') {
    $eventId = (int)($_GET['event_id'] ?? 0);
    $fields = Database::query('SELECT * FROM event_fields WHERE event_id IS NULL OR event_id=? ORDER BY name', [$eventId])->fetchAll(PDO::FETCH_ASSOC);
    header('Content-Type: application/json');
    echo json_encode($fields);
    exit;
}
if ($route === 'register_token') {
    $token = trim($_GET['token'] ?? '');
    if ($token === '') { redirect_home(); }
    render('registration_success', ['title' => 'QR Code', 'token' => $token]);
    exit;
}
if ($route === 'organizer') {
    Auth::requireRole('organizer');
    $types = Database::query('SELECT * FROM attendance_types ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);
    render('organizer_scan', ['title' => 'Scan', 'types' => $types]);
    exit;
}
if ($route === 'attendance_save') {
    Auth::requireRole('organizer');
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check($_POST['csrf'] ?? '')) {
        $token = trim($_POST['token'] ?? '');
        $typeId = (int)($_POST['type_id'] ?? 0);
        $signature = $_POST['signature'] ?? '';
        $reg = Database::query('SELECT id FROM registrations WHERE qr_token=?', [$token])->fetch(PDO::FETCH_ASSOC);
        if ($reg) {
            $organizerId = Auth::user()['id'];
            $exists = Database::query('SELECT id FROM attendance WHERE registration_id=? AND attendance_type_id=? AND DATE(attended_at)=CURDATE()', [(int)$reg['id'], $typeId])->fetch(PDO::FETCH_ASSOC);
            if (!$exists) {
                Database::exec('INSERT INTO attendance(registration_id,attendance_type_id,signature_data,organizer_id,attended_at) VALUES(?,?,?,?,NOW())', [(int)$reg['id'], $typeId, $signature, $organizerId]);
                Database::exec('INSERT INTO audit_logs(actor_id,actor_role,action,details,created_at) VALUES(?,?,?,?,NOW())', [$organizerId, 'organizer', 'attendance_record', json_encode(['registration_id' => (int)$reg['id'], 'attendance_type_id' => $typeId])]);
            }
        }
    }
    redirect_route('organizer');
}
if ($route === 'reports') {
    Auth::requireRole('admin');
    $fields = ['users.name','users.email','users.department','users.position','events.name','events.category','attendance_types.name','attendance.attended_at'];
    $types = Database::query('SELECT * FROM attendance_types ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);
    $events = Database::query('SELECT * FROM events ORDER BY start_date DESC')->fetchAll(PDO::FETCH_ASSOC);
    $templates = Database::query('SELECT * FROM report_templates ORDER BY created_at DESC')->fetchAll(PDO::FETCH_ASSOC);
    $tplId = (int)($_GET['tpl'] ?? 0);
    $selectedFields = null;
    if ($tplId > 0) {
        $tpl = Database::query('SELECT fields FROM report_templates WHERE id=?', [$tplId])->fetch(PDO::FETCH_ASSOC);
        if ($tpl) { $selectedFields = json_decode($tpl['fields'], true) ?: null; }
    }
    $customFields = Database::query('SELECT id,name FROM event_fields ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);
    render('report_builder', ['title' => 'Reports', 'fields' => $fields, 'types' => $types, 'events' => $events, 'templates' => $templates, 'selectedFields' => $selectedFields, 'tplId' => $tplId, 'customFields' => $customFields]);
    exit;
}
if ($route === 'report_export_csv') {
    Auth::requireRole('admin');
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check($_POST['csrf'] ?? '')) {
        $selected = array_values(array_unique((array)($_POST['fields'] ?? [])));
        $eventId = (int)($_POST['event_id'] ?? 0);
        $typeId = (int)($_POST['type_id'] ?? 0);
        $start = trim($_POST['start'] ?? '');
        $end = trim($_POST['end'] ?? '');
        if (!$selected) { $selected = ['users.name','users.email','events.name','attendance_types.name','attendance.attended_at']; }
        $selectParts = [];
        $headers = [];
        $params = [];
        foreach ($selected as $f) {
            if (strpos($f, 'field:') === 0) {
                $parts = explode(':', $f, 3);
                $fid = (int)($parts[1] ?? 0); $alias = $parts[2] ?? ('field_' . $fid);
                $selectParts[] = '(SELECT value FROM registration_field_values WHERE registration_id=registrations.id AND field_id=?) AS `' . $alias . '`';
                $params[] = $fid; $headers[] = $alias;
            } else {
                $selectParts[] = $f . ' AS `' . $f . '`';
                $headers[] = $f;
            }
        }
        $sql = 'SELECT ' . implode(',', $selectParts) . ' FROM attendance INNER JOIN registrations ON attendance.registration_id=registrations.id INNER JOIN users ON registrations.user_id=users.id INNER JOIN events ON registrations.event_id=events.id INNER JOIN attendance_types ON attendance.attendance_type_id=attendance_types.id WHERE 1=1';
        if ($eventId > 0) { $sql .= ' AND events.id=?'; $params[] = $eventId; }
        if ($typeId > 0) { $sql .= ' AND attendance_types.id=?'; $params[] = $typeId; }
        if ($start !== '') { $sql .= ' AND attendance.attended_at>=?'; $params[] = $start . ' 00:00:00'; }
        if ($end !== '') { $sql .= ' AND attendance.attended_at<=?'; $params[] = $end . ' 23:59:59'; }
        $rows = Database::query($sql, $params)->fetchAll(PDO::FETCH_ASSOC);
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="report.csv"');
        $out = fopen('php://output', 'w');
        fputcsv($out, $headers);
        foreach ($rows as $r) { $line = []; foreach ($headers as $h) { $line[] = (string)($r[$h] ?? ''); } fputcsv($out, $line); }
        fclose($out);
        exit;
    }
}
if ($route === 'report_export_excel') {
    Auth::requireRole('admin');
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check($_POST['csrf'] ?? '')) {
        $selected = array_values(array_unique((array)($_POST['fields'] ?? [])));
        $eventId = (int)($_POST['event_id'] ?? 0);
        $typeId = (int)($_POST['type_id'] ?? 0);
        $start = trim($_POST['start'] ?? '');
        $end = trim($_POST['end'] ?? '');
        if (!$selected) { $selected = ['users.name','users.email','events.name','attendance_types.name','attendance.attended_at']; }
        $selectParts = [];
        $headers = [];
        $params = [];
        foreach ($selected as $f) {
            if (strpos($f, 'field:') === 0) {
                $parts = explode(':', $f, 3);
                $fid = (int)($parts[1] ?? 0); $alias = $parts[2] ?? ('field_' . $fid);
                $selectParts[] = '(SELECT value FROM registration_field_values WHERE registration_id=registrations.id AND field_id=?) AS `' . $alias . '`';
                $params[] = $fid; $headers[] = $alias;
            } else {
                $selectParts[] = $f . ' AS `' . $f . '`';
                $headers[] = $f;
            }
        }
        $sql = 'SELECT ' . implode(',', $selectParts) . ' FROM attendance INNER JOIN registrations ON attendance.registration_id=registrations.id INNER JOIN users ON registrations.user_id=users.id INNER JOIN events ON registrations.event_id=events.id INNER JOIN attendance_types ON attendance.attendance_type_id=attendance_types.id WHERE 1=1';
        if ($eventId > 0) { $sql .= ' AND events.id=?'; $params[] = $eventId; }
        if ($typeId > 0) { $sql .= ' AND attendance_types.id=?'; $params[] = $typeId; }
        if ($start !== '') { $sql .= ' AND attendance.attended_at>=?'; $params[] = $start . ' 00:00:00'; }
        if ($end !== '') { $sql .= ' AND attendance.attended_at<=?'; $params[] = $end . ' 23:59:59'; }
        $rows = Database::query($sql, $params)->fetchAll(PDO::FETCH_ASSOC);
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="report.xls"');
        echo '<table border="1"><thead><tr>';
        foreach ($headers as $h) { echo '<th>' . e($h) . '</th>'; }
        echo '</tr></thead><tbody>';
        foreach ($rows as $r) { echo '<tr>'; foreach ($headers as $h) { echo '<td>' . e((string)($r[$h] ?? '')) . '</td>'; } echo '</tr>'; }
        echo '</tbody></table>';
        exit;
    }
}
if ($route === 'report_export_xlsx') {
    Auth::requireRole('admin');
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check($_POST['csrf'] ?? '')) {
        $selected = array_values(array_unique((array)($_POST['fields'] ?? [])));
        $eventId = (int)($_POST['event_id'] ?? 0);
        $typeId = (int)($_POST['type_id'] ?? 0);
        $start = trim($_POST['start'] ?? '');
        $end = trim($_POST['end'] ?? '');
        if (!$selected) { $selected = ['users.name','users.email','events.name','attendance_types.name','attendance.attended_at']; }
        $selectParts = [];
        $headers = [];
        $params = [];
        foreach ($selected as $f) {
            if (strpos($f, 'field:') === 0) {
                $parts = explode(':', $f, 3);
                $fid = (int)($parts[1] ?? 0); $alias = $parts[2] ?? ('field_' . $fid);
                $selectParts[] = '(SELECT value FROM registration_field_values WHERE registration_id=registrations.id AND field_id=?) AS `' . $alias . '`';
                $params[] = $fid; $headers[] = $alias;
            } else {
                $selectParts[] = $f . ' AS `' . $f . '`';
                $headers[] = $f;
            }
        }
        $sql = 'SELECT ' . implode(',', $selectParts) . ' FROM attendance INNER JOIN registrations ON attendance.registration_id=registrations.id INNER JOIN users ON registrations.user_id=users.id INNER JOIN events ON registrations.event_id=events.id INNER JOIN attendance_types ON attendance.attendance_type_id=attendance_types.id WHERE 1=1';
        if ($eventId > 0) { $sql .= ' AND events.id=?'; $params[] = $eventId; }
        if ($typeId > 0) { $sql .= ' AND attendance_types.id=?'; $params[] = $typeId; }
        if ($start !== '') { $sql .= ' AND attendance.attended_at>=?'; $params[] = $start . ' 00:00:00'; }
        if ($end !== '') { $sql .= ' AND attendance.attended_at<=?'; $params[] = $end . ' 23:59:59'; }
        $rows = Database::query($sql, $params)->fetchAll(PDO::FETCH_ASSOC);
        if (class_exists('PhpOffice\\PhpSpreadsheet\\Spreadsheet')) {
            $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $col = 1; foreach ($headers as $h) { $sheet->setCellValueByColumnAndRow($col, 1, $h); $col++; }
            $r = 2; foreach ($rows as $row) { $c = 1; foreach ($headers as $h) { $sheet->setCellValueByColumnAndRow($c, $r, (string)($row[$h] ?? '')); $c++; } $r++; }
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment; filename="report.xlsx"');
            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $writer->save('php://output');
            exit;
        } else {
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="report.csv"');
            $out = fopen('php://output', 'w');
            fputcsv($out, $headers);
            foreach ($rows as $r) { $line = []; foreach ($headers as $h) { $line[] = (string)($r[$h] ?? ''); } fputcsv($out, $line); }
            fclose($out);
            exit;
        }
    }
}
if ($route === 'report_export_pdf') {
    Auth::requireRole('admin');
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check($_POST['csrf'] ?? '')) {
        $selected = array_values(array_unique((array)($_POST['fields'] ?? [])));
        $eventId = (int)($_POST['event_id'] ?? 0);
        $typeId = (int)($_POST['type_id'] ?? 0);
        $start = trim($_POST['start'] ?? '');
        $end = trim($_POST['end'] ?? '');
        if (!$selected) { $selected = ['users.name','users.email','events.name','attendance_types.name','attendance.attended_at']; }
        $selectParts = [];
        $headers = [];
        $params = [];
        foreach ($selected as $f) {
            if (strpos($f, 'field:') === 0) {
                $parts = explode(':', $f, 3);
                $fid = (int)($parts[1] ?? 0); $alias = $parts[2] ?? ('field_' . $fid);
                $selectParts[] = '(SELECT value FROM registration_field_values WHERE registration_id=registrations.id AND field_id=?) AS `' . $alias . '`';
                $params[] = $fid; $headers[] = $alias;
            } else {
                $selectParts[] = $f . ' AS `' . $f . '`';
                $headers[] = $f;
            }
        }
        $sql = 'SELECT ' . implode(',', $selectParts) . ' FROM attendance INNER JOIN registrations ON attendance.registration_id=registrations.id INNER JOIN users ON registrations.user_id=users.id INNER JOIN events ON registrations.event_id=events.id INNER JOIN attendance_types ON attendance.attendance_type_id=attendance_types.id WHERE 1=1';
        if ($eventId > 0) { $sql .= ' AND events.id=?'; $params[] = $eventId; }
        if ($typeId > 0) { $sql .= ' AND attendance_types.id=?'; $params[] = $typeId; }
        if ($start !== '') { $sql .= ' AND attendance.attended_at>=?'; $params[] = $start . ' 00:00:00'; }
        if ($end !== '') { $sql .= ' AND attendance.attended_at<=?'; $params[] = $end . ' 23:59:59'; }
        $rows = Database::query($sql, $params)->fetchAll(PDO::FETCH_ASSOC);
        $html = '<html><head><meta charset="utf-8" /><style>table{width:100%;border-collapse:collapse}th,td{border:1px solid #333;padding:6px;font-size:12px}</style></head><body><h3>Report</h3><table><thead><tr>';
        foreach ($headers as $h) { $html .= '<th>' . e($h) . '</th>'; }
        $html .= '</tr></thead><tbody>';
        foreach ($rows as $r) { $html .= '<tr>'; foreach ($headers as $h) { $html .= '<td>' . e((string)($r[$h] ?? '')) . '</td>'; } $html .= '</tr>'; }
        $html .= '</tbody></table></body></html>';
        if (class_exists('Dompdf\\Dompdf')) {
            $dompdf = new \Dompdf\Dompdf();
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();
            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="report.pdf"');
            echo $dompdf->output();
            exit;
        } else {
            header('Content-Type: text/html; charset=UTF-8');
            echo $html;
            exit;
        }
    }
}
if ($route === 'report_view_html') {
    Auth::requireRole('admin');
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check($_POST['csrf'] ?? '')) {
        $selected = array_values(array_unique((array)($_POST['fields'] ?? [])));
        $eventId = (int)($_POST['event_id'] ?? 0);
        $typeId = (int)($_POST['type_id'] ?? 0);
        $start = trim($_POST['start'] ?? '');
        $end = trim($_POST['end'] ?? '');
        if (!$selected) { $selected = ['users.name','users.email','events.name','attendance_types.name','attendance.attended_at']; }
        $selectParts = [];
        $headers = [];
        $params = [];
        foreach ($selected as $f) {
            if (strpos($f, 'field:') === 0) {
                $parts = explode(':', $f, 3);
                $fid = (int)($parts[1] ?? 0); $alias = $parts[2] ?? ('field_' . $fid);
                $selectParts[] = '(SELECT value FROM registration_field_values WHERE registration_id=registrations.id AND field_id=?) AS `' . $alias . '`';
                $params[] = $fid; $headers[] = $alias;
            } else {
                $selectParts[] = $f . ' AS `' . $f . '`';
                $headers[] = $f;
            }
        }
        $sql = 'SELECT ' . implode(',', $selectParts) . ' FROM attendance INNER JOIN registrations ON attendance.registration_id=registrations.id INNER JOIN users ON registrations.user_id=users.id INNER JOIN events ON registrations.event_id=events.id INNER JOIN attendance_types ON attendance.attendance_type_id=attendance_types.id WHERE 1=1';
        if ($eventId > 0) { $sql .= ' AND events.id=?'; $params[] = $eventId; }
        if ($typeId > 0) { $sql .= ' AND attendance_types.id=?'; $params[] = $typeId; }
        if ($start !== '') { $sql .= ' AND attendance.attended_at>=?'; $params[] = $start . ' 00:00:00'; }
        if ($end !== '') { $sql .= ' AND attendance.attended_at<=?'; $params[] = $end . ' 23:59:59'; }
        $rows = Database::query($sql, $params)->fetchAll(PDO::FETCH_ASSOC);
        echo '<html><head><title>Report</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" /></head><body><div class="container py-3">';
        echo '<h3>Report</h3><table class="table table-bordered"><thead><tr>';
        foreach ($headers as $h) { echo '<th>' . e($h) . '</th>'; }
        echo '</tr></thead><tbody>';
        foreach ($rows as $r) { echo '<tr>'; foreach ($headers as $h) { echo '<td>' . e((string)($r[$h] ?? '')) . '</td>'; } echo '</tr>'; }
        echo '</tbody></table><script>window.print();</script></div></body></html>';
        exit;
    }
}
if ($route === 'report_template_save') {
    Auth::requireRole('admin');
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check($_POST['csrf'] ?? '')) {
        $name = trim($_POST['name'] ?? '');
        $fields = $_POST['fields'] ?? [];
        if ($name !== '' && $fields) {
            Database::exec('INSERT INTO report_templates(name,fields,created_by) VALUES(?,?,?)', [$name, json_encode($fields), Auth::user()['id']]);
        }
    }
    redirect_route('reports');
}
render('home', ['title' => 'Attendance System']);
?>