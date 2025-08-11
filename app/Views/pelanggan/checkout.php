<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script type="text/javascript" src="https://app.stg.midtrans.com/snap/snap.js"
        data-client-key="SB-Mid-client-3tzrUI2pqvmp5oyY"></script>
    <title>Document</title>
</head>

<body>
    <button id="pay-button">Pay!</button>

    <div id="snap-container"></div>

    <script type="text/javascript">
        let snapToken = "<?= $snapToken ?>";
        var payButton = document.getElementById('pay-button');
        payButton.addEventListener('click', function () {.
            window.snap.embed(snapToken, {
                embedId: 'snap-container'
            });
        });
    </script>
</body>

</html>