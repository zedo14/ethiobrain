<table><tr><th>Name</th><th>Email</th><th>Joined</th></tr>
<?php foreach ($rows as $row): ?><tr><td><?= e($row['name']) ?></td><td><?= e($row['email']) ?></td><td><?= e($row['created_at']) ?></td></tr><?php endforeach; ?>
</table>
