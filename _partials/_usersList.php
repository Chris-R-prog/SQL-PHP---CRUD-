<?php
require_once './config/db.php';

try {
    $userRequest = $db->prepare("SELECT * FROM user");
    $userRequest ->execute();
    $Users =  $userRequest ->fetchAll();
}

catch(PDOException $error){
    echo "Erreur : ". $error->getMessage();
}

if (empty($Users)): ?>
    <p>Aucun utilisateur.</p>
<?php else: ?>
    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Supprimer</th>
                <th>Modifier</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach($Users as $user): ?>
            <tr>
                <td><?= htmlspecialchars($user["Nom"])?></td>
                <td><?= htmlspecialchars($user["Prenom"])?></td>
                <td><?= htmlspecialchars($user["email"])?></td>
                <td><?= htmlspecialchars($user["telephone"])?></td>

                <td>
                    <form class="delete" action="./crud_user/delete.php" method="POST">
                        <input type="hidden" name="id" value="<?= $user['id'] ?>">
                        <button type="submit">Supprimer</button>
                    </form>
                </td>

                <td>
                    <a href="../Projet/crud_user/edit.php?id=<?=  $user['id'] ?>">Modifier</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>