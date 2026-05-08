<?php ob_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>BitBrief - Free URL Shortener Tool</title>

    <!-- SEO Meta Tags -->
    <meta name="description" content="BitBrief is a free URL shortener tool. Easily create short links and share them instantly.">
    <meta name="keywords" content="URL shortener, short links, BitBrief, link shortener, free url shortener">
    <meta name="author" content="Sumit Rathor">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://sumitrathor.rf.gd/bitBrief/" />

    <!-- Open Graph -->
    <meta property="og:title" content="BitBrief - Free URL Shortener Tool" />
    <meta property="og:description" content="Shorten your long links easily with BitBrief." />
    <meta property="og:image" content="https://sumitrathor.rf.gd/bitBrief/icon.png" />
    <meta property="og:url" content="https://sumitrathor.rf.gd/bitBrief/" />
    <meta property="og:type" content="website" />

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="BitBrief - Free URL Shortener" />
    <meta name="twitter:description" content="Shorten your long links easily with BitBrief." />
    <meta name="twitter:image" content="https://sumitrathor.rf.gd/bitBrief/icon.png" />

    <link rel="icon" href="favicon.ico" type="image/x-icon" />

    <!-- Fonts & Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css?family=Rubik+Glitch" rel="stylesheet">
    <link rel="stylesheet" href="main.css" />
</head>

<body>
    <header>
        <div class="container text-center">
            <div class="row">
                <div class="col-md-12 d-flex justify-content-center align-items-center">
                    <div class="logo">
                        <img src="icon1.png" alt="BitBrief logo" />
                    </div>
                    <div class="BitBrief p-3">
                        <h1>BitBrief</h1>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main>
        <!-- URL Input Form -->
        <div class="container text-center">
            <div class="row">
                <form method="POST">
                    <div class="d-flex justify-content-center">
                        <input type="url" class="form-control getlink" placeholder="Enter URL..." name="link" id="link" required>
                    </div>
                    <br />
                    <button type="submit" class="btn button1 btn-primary">Submit</button>
                </form>
            </div>
        </div>

        <!-- Second Logo -->
        <div class="container text-center mt-4">
            <div class="row">
                <div class="col-md-12 d-flex justify-content-center">
                    <div class="logo2">
                        <img src="icon.png" alt="URL shortener branding" />
                    </div>
                </div>
            </div>
        </div>

        <!-- Output Short Link -->
        <div class="container text-center mt-4">
            <div class="row">
                <div>
                    <div class="d-flex justify-content-center">
                        <input type="text" class="form-control getlink" placeholder="Shortened URL..." id="newLink" disabled>
                    </div>
                    <br />
                    <button type="button" class="btn button1 btn-primary" onclick="copy()" id="copy-btn">Copy</button>
                </div>
            </div>
        </div>
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Copy Script -->
    <script>
        function copy() {
            let newLink = document.getElementById("newLink");
            newLink.select();
            newLink.setSelectionRange(0, 99999);
            navigator.clipboard.writeText(newLink.value)
                .then(() => {
                    document.getElementById("copy-btn").innerHTML = "Copied";
                })
                .catch(err => {
                    console.error('Could not copy text: ', err);
                });
        }
    </script>
</body>

</html>

<?php
include "connection.php";

function random_strings($length_of_string)
{
    $str_result = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';
    return substr(str_shuffle($str_result), 0, $length_of_string);
}

if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['link'])) {
    $link = trim($_POST['link']);

    $Alllink = "SELECT * FROM `linkdata` WHERE oldLink = '$link'";
    $result = $conn->query($Alllink);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $newLink = $row['newLink'];
    } else {
        $lastRow = $conn->query("SELECT * FROM linkdata ORDER BY s DESC LIMIT 1");
        $i = ($lastRow->num_rows > 0) ? $lastRow->fetch_assoc()['s'] + 1 : 1;

        $verify = random_strings(7);
        $newLink = "https://localhost/bitBrief?s=$i&v=$verify";

        $stmt = $conn->prepare("INSERT INTO linkdata (s, v, newLink, oldLink) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $i, $verify, $newLink, $link);
        $stmt->execute();
    }

    echo "<script>
        document.getElementById('link').value = '$link';
        document.getElementById('newLink').value = '$newLink';
    </script>";
}

// Handle short link redirection
if (isset($_GET['s']) && isset($_GET['v'])) {
    $sno = intval($_GET['s']);
    $verify = $_GET['v'];

    $query = "SELECT * FROM `linkdata` WHERE s='$sno' AND v='$verify'";
    $result1 = $conn->query($query);
    if ($result1 && $row = $result1->fetch_assoc()) {
        header("Location: " . $row['oldLink']);
        exit();
    }
}
?>
