<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation d'achat - BiblioOnline</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 0;
            -webkit-font-smoothing: antialiased;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            background-color: #2563eb;
            color: #ffffff;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
        }
        .content {
            padding: 40px;
            color: #333333;
        }
        .greeting {
            font-size: 18px;
            margin-bottom: 20px;
        }
        .order-card {
            background-color: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 30px;
        }
        .order-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            border-bottom: 1px solid #f3f4f6;
            padding-bottom: 8px;
        }
        .order-row:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        .label {
            color: #6b7280;
            font-weight: 500;
        }
        .value {
            color: #111827;
            font-weight: 600;
        }
        .button-container {
            text-align: center;
            margin-top: 30px;
        }
        .button {
            background-color: #2563eb;
            color: #ffffff;
            padding: 14px 28px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            display: inline-block;
        }
        .footer {
            background-color: #f9fafb;
            color: #9ca3af;
            text-align: center;
            padding: 20px;
            font-size: 12px;
        }
        .footer p {
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>BiblioOnline</h1>
        </div>
        <div class="content">
            <div class="greeting">
                Bonjour <strong>{{ $purchaseData['customer_name'] }}</strong>,
            </div>
            <p>Merci pour votre achat ! Votre commande a été traitée avec succès. Voici le récapitulatif de votre achat :</p>
            
            <div class="order-card">
                <div class="order-row">
                    <span class="label">Numéro de commande :</span>
                    <span class="value">#{{ $purchaseData['order_number'] }}</span>
                </div>
                <div class="order-row">
                    <span class="label">Livre :</span>
                    <span class="value">{{ $purchaseData['book_title'] }}</span>
                </div>
                <div class="order-row">
                    <span class="label">Prix :</span>
                    <span class="value">{{ number_format($purchaseData['price'], 2) }} €</span>
                </div>
                <div class="order-row">
                    <span class="label">Date d'achat :</span>
                    <span class="value">{{ $purchaseData['purchase_date'] }}</span>
                </div>
            </div>

            <p>Vous pouvez accéder à votre livre dès maintenant depuis votre bibliothèque personnelle.</p>

            <div class="button-container">
                <a href="{{ config('app.url') }}/dashboard" class="button">Accéder à ma bibliothèque</a>
            </div>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} BiblioOnline. Tous droits réservés.</p>
            <p>Ceci est un email automatique, merci de ne pas y répondre.</p>
        </div>
    </div>
</body>
</html>
