<?php include __DIR__ . '/../partials/head.php' ?>

<main class="page-main">
    <h1>Tous les étudiants</h1>
    <dl class="person-list">
        <?php foreach (getAllStudents() as $student): ?>
            <div class="person-list__card">
                <dt><?php echo $student['first_name'] ?>-<?php echo $student['last_name'] ?></dt>
                <dd>
                    <p>Matricule&nbsp;: 7340109162</p>
                    <p><a href="mailto:alyssa.baaroun@student.hepl.be">alyssa.baaroun@student.hepl.be</a></p>
                    <p>Nombre d'<abbr title="unité d’enseignement">UE</abbr>s à son <abbr
                                title="programme annuel de l'étudiant">PAE</abbr>: 13 .
                    </p>
                    <p>
                        57&nbsp;crédits à son <abbr title="programme annuel de l'étudiant">PAE</abbr>.
                    </p>
                </dd>
            </div>
        <?php endforeach; ?>

    </dl>

</main>

<?php include __DIR__ . '/../partials/nav.php' ?>
<?php include __DIR__ . '/../partials/footer.php' ?>
