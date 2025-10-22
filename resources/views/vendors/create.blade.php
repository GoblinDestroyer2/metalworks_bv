<!DOCTYPE html>
<html>
<head>
    <title>Leverancier toevoegen</title>
</head>
<body>
    <h1>Leverancier toevoegen</h1>
    <form action="{{ route('vendors.store') }}" method="POST">
        @csrf
        <label>Bedrijfsnaam:</label>
        <input type="text" name="bedrijfsnaam" required><br>

        <label>Contactpersoon:</label>
        <input type="text" name="contactpersoon" required><br>

        <label>Email:</label>
        <input type="email" name="email" required><br>

        <label>Telefoonnummer:</label>
        <input type="text" name="telefoonnummer"><br>

        <label>Adres:</label>
        <input type="text" name="adres"><br>

        <label>Postcode:</label>
        <input type="text" name="postcode"><br>

        <label>Plaats:</label>
        <input type="text" name="plaats"><br>

        <label>Land:</label>
        <input type="text" name="land"><br>

        <label>KvK-nummer:</label>
        <input type="text" name="kvk_nummer"><br>

        <label>BTW-nummer:</label>
        <input type="text" name="btw_nummer"><br>

        <label>Bankrekening:</label>
        <input type="text" name="bankrekening"><br>

        <button type="submit">Opslaan</button>
    </form>
</body>
</html>