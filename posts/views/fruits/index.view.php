<?php require "views/components/header.php"; ?>
<?php require "views/components/navbar.php"; ?>

<h1 class = "virsraksts">Augļi</h1>

<form class = "form">
    <input name='search_query' value='<?= $_GET["search_query"] ?? "" ?>' />
    <button>Meklēt</button>
</form>

<?php if (count($fruits) == 0){ ?>
    <p> ❌ Nav atrasts neviens ieraksts. 😭 Lūdzu, pamēģini citu vārdu vai frāzi 🐣</p>
        <?php 
}
else { ?>
    <ul>
        <?php foreach($fruits as $fruit) { ?>
            <li class = "ieraksti"> 
                <a href = "show?id=<?= $fruit["id"] ?>"> <?= htmlspecialchars($fruits["content"]) ?> </a> 
            </li>
            <?php } ?>
    </ul>
<?php } ?>

<?php require "views/components/footer.php"; ?>