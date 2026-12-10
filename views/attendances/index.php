<?php include __DIR__.'/../partials/head.php' ?>
<main class="page-main">
    <h1>Prendre les présences : Séance 11</h1>
    <section>
        <h2 id="details-seance" class="hidden">Détails de la séance</h2>

        <dl class="info-cours">
            <dt>Activité d’apprentissage</dt>
            <dd>Systèmes de gestion de contenu (45)</dd>
            <dt>Début</dt>
            <dd>
                <time datetime="2025-12-05 08:30:00">vendredi 5 décembre 2025 à 08:30</time>
            </dd>

            <dt>Fin</dt>
            <dd>
                <time datetime="2025-12-05 12:30:00">vendredi 5 décembre 2025 à 12:30</time>
            </dd>

            <dt>Unité d’enseignement</dt>
            <dd>(W) Systèmes de gestion de contenu</dd>

            <dt>Enseignant</dt>
            <dd>Daniel&nbsp;Schreurs</dd>

            <dt>Local</dt>
            <dd>Léo</dd>

            <dt>Groupe</dt>
            <dd>TECG2 W202</dd>

            <dt>Nombre d’étudiants (attendus)</dt>
            <dd>7</dd>
        </dl>
    </section>
    <form action="" method="POST">
        <ol class="student-list">
            <li>
                <input id="1" type="checkbox" name="students[]" value="1">
                <label for="1">Alyssa &nbsp;Baaroun</label>
            </li>
            <li>
                <input id="2" type="checkbox" name="students[]" value="2">
                <label for="2">Chiara &nbsp;Bibbiano</label>
            </li>
            <li>
                <input id="3" type="checkbox" name="students[]" value="3">
                <label for="3">Maé &nbsp;Brohée</label>
            </li>
            <li>
                <input id="4" type="checkbox" name="students[]" value="4">
                <label for="4">Sükeyne-Havin &nbsp;Cakir</label>
            </li>
            <li>
                <input id="5" type="checkbox" name="students[]" value="5">
                <label for="5">Samantha &nbsp;Claes</label>
            </li>
            <li>
                <input id="6" type="checkbox" name="students[]" value="6">
                <label for="6">Seren &nbsp;Coban</label>
            </li>
            <li>
                <input id="7" type="checkbox" name="students[]" value="7">
                <label for="7">Isabella &nbsp;de Freitas</label>
            </li>
            <li>
                <input id="8" type="checkbox" name="students[]" value="8">
                <label for="8">Amina &nbsp;Dida</label>
            </li>
            <li>
                <input id="9" type="checkbox" name="students[]" value="9">
                <label for="9">Julien &nbsp;Gaspar</label>
            </li>
            <li>
                <input id="10" type="checkbox" name="students[]" value="10">
                <label for="10">Dimitri &nbsp;Gerard</label>
            </li>
            <li>
                <input id="11" type="checkbox" name="students[]" value="11">
                <label for="11">Laura &nbsp;Gurrera</label>
            </li>
            <li>
                <input id="12" type="checkbox" name="students[]" value="12">
                <label for="12">Maroia &nbsp;Haddaji</label>
            </li>
            <li>
                <input id="13" type="checkbox" name="students[]" value="13">
                <label for="13">Marie &nbsp;Jacquemin-Fanti</label>
            </li>
            <li>
                <input id="14" type="checkbox" name="students[]" value="14">
                <label for="14">Jennifer &nbsp;Keza</label>
            </li>
            <li>
                <input id="16" type="checkbox" name="students[]" value="16">
                <label for="16">Eliott &nbsp;Lèbre</label>
            </li>
            <li>
                <input id="15" type="checkbox" name="students[]" value="15">
                <label for="15">Gabriel &nbsp;Ledina</label>
            </li>
            <li>
                <input id="17" type="checkbox" name="students[]" value="17">
                <label for="17">Laurine &nbsp;Malchair</label>
            </li>
            <li>
                <input id="18" type="checkbox" name="students[]" value="18">
                <label for="18">Valentin &nbsp;Meex</label>
            </li>
            <li>
                <input id="19" type="checkbox" name="students[]" value="19">
                <label for="19">Wassila &nbsp;Meziani</label>
            </li>
            <li>
                <input id="20" type="checkbox" name="students[]" value="20">
                <label for="20">Edyta &nbsp;Okulska</label>
            </li>
            <li>
                <input id="21" type="checkbox" name="students[]" value="21">
                <label for="21">Aleksander &nbsp;Onysiak</label>
            </li>
            <li>
                <input id="22" type="checkbox" name="students[]" value="22">
                <label for="22">Dorian &nbsp;Pennartz</label>
            </li>
            <li>
                <input id="23" type="checkbox" name="students[]" value="23">
                <label for="23">Noah &nbsp;Perpète</label>
            </li>
            <li>
                <input id="24" type="checkbox" name="students[]" value="24">
                <label for="24">Assia &nbsp;Rabhioui</label>
            </li>
            <li>
                <input id="25" type="checkbox" name="students[]" value="25">
                <label for="25">Eline &nbsp;Schmitz</label>
            </li>
        </ol>

        <button type="submit">Enregistrer les présences</button>
    </form>
    <button class="randomStudentBtn hidden">Choisir un·e étudiant·e</button>
    <p class="currentStudent hidden"></p>
</main>

<?php include __DIR__.'/../partials/nav.php' ?>
<?php include __DIR__.'/../partials/footer.php' ?>