    <form class="form" action="../crud_user/update.php" method="POST" >
        <input type="hidden" id="id" name="id" value="<?=  $user['id']?>">
        <div class="input-group">
            <Label for="name">Nom</Label>
            <input id="name" name="name" type="text" placeholder="Nom" maxlength="75" required value="<?= htmlspecialchars($user["Nom"])?>">
        </div>
        <div class="input-group">
            <Label for="firstName">Prénom</Label>
            <input id="firstName" name="firstName" type="text" placeholder="Prénom" maxlength="75" required value="<?= htmlspecialchars($user["Prenom"])?>">
        </div>
        <div class="input-group">
            <Label for="email">Email</Label>
            <input id="email" name="email" type="email" placeholder="Email" maxlength="75" required value="<?= htmlspecialchars($user["email"])?>">
        </div>
        <div class="input-group">
            <Label for="phone">Téléphone</Label>
            <input id="phone" name="phone" type="text" placeholder="Téléphone" maxlength="14" value="<?= htmlspecialchars($user["telephone"])?>">
        </div>
        <button type="submit">Mettre à jour</button>
    </form>
