<?php
include 'includes/config.php';
include 'includes/ForwardChaining.php';

$selected = isset($_POST['prefs']) ? array_map('intval', $_POST['prefs']) : [];
if (count($selected) == 0) {
    header('Location: konsultasi.php'); exit;
}

$results = infer_recommendations($koneksi, $selected, 0.40);

// Save konsultasi log (session token + prefs + recommended JSON)
$token = bin2hex(random_bytes(8));
$selected_csv = implode(',', $selected);
$recommended_json = json_encode($results);
$stmt = $koneksi->prepare("INSERT INTO konsultasi (session_token, user_name, selected_prefs, recommended) VALUES (?, ?, ?, ?)");
$usern = 'guest';
$stmt->bind_param('ssss', $token, $usern, $selected_csv, $recommended_json);
$stmt->execute();

$_SESSION['last_selected_prefs'] = $selected;
$_SESSION['last_results'] = $results;
header('Location: hasil.php'); exit;
?>