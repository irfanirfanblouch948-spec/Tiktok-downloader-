<?php
function get_data($url) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    $res = curl_exec($ch);
    curl_close($ch);
    return $res;
}

$data = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tiktok_url = trim($_POST['tiktok_url']);
    if ($tiktok_url) {
        $api_url = "https://tikwm.com/api/?url=" . urlencode($tiktok_url);
        $response = get_data($api_url);
        $json = json_decode($response, true);

        if ($json && $json['code'] === 0) {
            $data = $json['data'];
        } else {
            $error = "Invalid response from API.";
        }
    } else {
        $error = "Please enter a TikTok video URL.";
    }
}

function format_date($timestamp) {
    return date("d M Y, h:i A", $timestamp);
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>TikTok Downloader</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
    body {
        font-family: Arial, sans-serif;
        background: linear-gradient(135deg, #1a1a2e, #16213e);
        color: #fff;
        margin: 0;
        padding: 0;
        display: flex;
        justify-content: center;
        align-items: flex-start;
        min-height: 100vh;
        padding-top: 40px;
    }
    .container {
        width: 90%;
        max-width: 700px;
        background: rgba(255, 255, 255, 0.05);
        padding: 20px;
        border-radius: 15px;
        backdrop-filter: blur(10px);
        box-shadow: 0 0 15px rgba(0,0,0,0.3);
    }
    h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #00ffcc;
    }
    input[type=text] {
        width: 100%;
        padding: 12px;
        border-radius: 8px;
        border: none;
        margin-top: 5px;
        font-size: 16px;
        outline: none;
    }
    button {
        width: 100%;
        padding: 12px;
        background: #00ffcc;
        color: #000;
        font-size: 16px;
        font-weight: bold;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        margin-top: 10px;
        transition: 0.3s;
    }
    button:hover { background: #00ccaa; }
    .buttons {
        display: flex;
        justify-content: space-between;
        margin-top: 20px;
        flex-wrap: wrap;
    }
    .buttons a {
        flex: 1;
        text-align: center;
        padding: 12px;
        margin: 5px;
        border-radius: 8px;
        color: white;
        font-weight: bold;
        text-decoration: none;
        transition: 0.3s;
    }
    .btn-video { background: #28a745; }
    .btn-wm { background: #dc3545; }
    .btn-music { background: #007bff; }
    .buttons a:hover { opacity: 0.8; }
    .card {
        margin-top: 20px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 10px;
        padding: 15px;
    }
    .author {
        display: flex;
        align-items: center;
    }
    .author img {
        border-radius: 50%;
        margin-right: 10px;
    }
    .stats {
        display: flex;
        justify-content: space-around;
        flex-wrap: wrap;
        margin-top: 10px;
    }
    .stats div {
        margin: 5px;
    }
    .stats i {
        margin-right: 5px;
        color: #00ffcc;
    }
    .cover {
        margin-top: 15px;
        border-radius: 8px;
        overflow: hidden;
    }
    .cover img {
        width: 100%;
        border-radius: 8px;
    }
</style>
</head>
<body>
<div class="container">
    <h2><i class="fab fa-tiktok"></i> TikTok Downloader</h2>
    <form method="post">
        <label>Enter TikTok URL:</label>
        <input type="text" name="tiktok_url" placeholder="https://www.tiktok.com/@user/video/123..." required>
        <button type="submit">Get Download Links</button>
    </form>

    <?php if ($error): ?>
    <p style="color: red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <?php if ($data): ?>
    <div class="buttons">
        <a href="download.php?file=<?= urlencode($data['play']) ?>&name=no_watermark.mp4" class="btn-video"><i class="fas fa-video"></i> No Watermark</a>
        <a href="download.php?file=<?= urlencode($data['wmplay']) ?>&name=with_watermark.mp4" class="btn-wm"><i class="fas fa-video"></i> With Watermark</a>
        <a href="download.php?file=<?= urlencode($data['music']) ?>&name=music.mp3" class="btn-music"><i class="fas fa-music"></i> Music</a>
    </div>

    <div class="card">
        <h3><?= htmlspecialchars($data['title']) ?></h3>
        <div class="author">
            <img src="<?= htmlspecialchars($data['author']['avatar']) ?>" width="50" height="50">
            <div>
                <strong><?= htmlspecialchars($data['author']['nickname']) ?></strong><br>
                @<?= htmlspecialchars($data['author']['unique_id']) ?>
            </div>
        </div>
        <div class="cover">
            <img src="<?= htmlspecialchars($data['cover']) ?>">
        </div>
        <div class="stats">
            <div><i class="fas fa-heart"></i><?= $data['digg_count'] ?></div>
            <div><i class="fas fa-comment"></i><?= $data['comment_count'] ?></div>
            <div><i class="fas fa-share"></i><?= $data['share_count'] ?></div>
            <div><i class="fas fa-eye"></i><?= $data['play_count'] ?></div>
            <div><i class="fas fa-download"></i><?= $data['download_count'] ?></div>
            <div><i class="fas fa-star"></i><?= $data['collect_count'] ?></div>
        </div>
        <p style="margin-top: 10px; font-size: 14px; color: #ccc;">
            Uploaded on: <?= format_date($data['create_time']) ?>
        </p>
    </div>
    <?php endif; ?>
</div>
</body>
</html>
