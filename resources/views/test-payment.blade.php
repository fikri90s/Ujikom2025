<!DOCTYPE html>
<html>
<head>
    <title>Test Midtrans Payment</title>
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
</head>
<body>
    <h1>Test Midtrans Payment</h1>
    <button id="pay-button">Bayar Sekarang</button>

    <script type="text/javascript">
        document.getElementById('pay-button').onclick = function(){
            snap.pay('{{ $snapToken }}', {
                onSuccess: function(result){
                    alert("Payment success!");
                    console.log(result);
                },
                onPending: function(result){
                    alert("Waiting for payment!");
                    console.log(result);
                },
                onError: function(result){
                    alert("Payment failed!");
                    console.log(result);
                }
            });
        };
    </script>
</body>
</html>