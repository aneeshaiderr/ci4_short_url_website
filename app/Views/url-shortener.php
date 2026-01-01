<!DOCTYPE html>
<html>
<head>
    <title>URL Shortener</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css">

    <?php echo link_tag('style.css')?>
</head>
<body>
    <div class="main-container">
        <h1>URL Shortener</h1>
        <form action="<?php echo base_url('url-shortener')?>" method="post" id="frm_url">
            <label for="long_url">Enter Your Long URL</label>
            <input type="text" name="long_url" id="long_url" placeholder="Enter Long URL" required>
            <button id="shorten-btn" type="submit">Shorten</button>
        </form>

        <div id="short-url-container">
            <p>Here's your shortened URL:</p>
            <div id="short-url">

                <a href="<?= $longurl ?>" target="_blank" id="short-link">
    <?= base_url($shortcode) ?>
</a>
                <button type="button" id="copy-btn">Copy</button>
            </div>
        </div>
    </div>
    <script src="https://cdn-script.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.20.0/jquery.validate.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
</body>
</html>
