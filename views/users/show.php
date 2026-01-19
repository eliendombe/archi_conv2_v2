<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Details</title>
</head>
<body>
    <h1>User Details</h1>
    <p><strong>ID:</strong> <?= htmlspecialchars($user->id) ?></p>
    <p><strong>Name:</strong> <?= htmlspecialchars($user->name) ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($user->email) ?></p>
    <a href="/users">Back to list</a>
</body>
</html>
