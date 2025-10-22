<!DOCTYPE html>
<html>
<head>
    <title>Leveranciers</title>
</head>
<body>
    <h1>Leverancierslijst</h1>
    <a href="{{ route('vendors.create') }}">Nieuwe leverancier toevoegen</a>
    <table border="1">
        <thead>
            <tr>
                <th>Bedrijfsnaam</th>
                <th>Contactpersoon</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            @foreach($vendors as $vendor)
            <tr>
                <td>{{ $vendor->bedrijfsnaam }}</td>
                <td>{{ $vendor->contactpersoon }}</td>
                <td>{{ $vendor->email }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>