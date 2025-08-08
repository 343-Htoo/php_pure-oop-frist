<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php foreach ($tasks as $student): ?>
        <div>
            <h2><?= htmlspecialchars($student->name) ?></h2>  
        </div>
    <?php endforeach; ?>

     <?php foreach ($post as $p): ?>
        <div>
            <h2><?= htmlspecialchars($p->email) ?></h2>  
        </div>
    <?php endforeach; ?>
</body>
</html>