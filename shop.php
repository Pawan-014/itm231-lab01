<?php
    date_default_timezone_set('Asia/Bangkok');
    $shopname = 'ITM Coffee shop' ;
    @now = date("d/m/y H:i");
    ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo $shopname; ?></title>
</head>
    <body>
            <?=$shopname?>
        <h1><?=$shopname?></h1>
        <p>
            Time: <?=$now?>
        </p>

        </p>
            สินค้าเเนะนำ <?=$features?> ราคา <?=$price?> บาท
        </p>
        
    </body>
    </html>