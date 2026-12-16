<?php include __DIR__ . '/../partials/head.php' ?>

<main class="page-main">
    <h1>Tous les profs</h1>
    <dl class="person-list">
        <?php foreach (getAllTeachersInfo() as $teacher): ?>
            <div class="person-list__card">
                <dt><?php echo $teacher['first_name'] ?></dt>
                <dd>
                    <?php if ($teacher['phone'] != null): ?>
                        <p><a href="tel: <?php echo $teacher['phone'] ?>"><?php echo $teacher['phone'] ?></a></p>
                    <?php else: ?>
                        <p>Tel ???? </p>
                    <?php endif; ?>
                    <p><a href="mailto:olivier.borremans@hepl.be">olivier.borremans@hepl.be</a></p>

                    <p class="person-list__no-role">Aucun rôle pédagogique renseigné</p>
                </dd>
            </div>
        <?php endforeach; ?>
    </dl>

</main>


<?php include __DIR__ . '/../partials/nav.php' ?>
<?php include __DIR__ . '/../partials/footer.php' ?>

