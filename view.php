<?php

require "config/database.php";

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    header("Location: index.php");
    exit;
}

$id = $_GET["id"];

$sql = "SELECT * FROM scp_records WHERE id = :id";
$statement = $connection->prepare($sql);
$statement->execute([
    ":id" => $id
]);

$record = $statement->fetch(PDO::FETCH_ASSOC);

if (!$record) {
    header(
        "Location: index.php?message=" .
        urlencode("SCP record not found.")
    );
    exit;
}

include "includes/header.php";

?>

<section class="page-heading">

    <h1>
        <?php echo htmlspecialchars($record["scp_number"]); ?>
    </h1>

    <h2>
        <?php echo htmlspecialchars($record["title"]); ?>
    </h2>

    <p>
        <strong>Object Class:</strong>
        <?php echo htmlspecialchars($record["object_class"]); ?>
    </p>

</section>

<?php if (!empty($record["image"])): ?>

    <img
        src="<?php echo htmlspecialchars($record["image"]); ?>"
        alt="<?php echo htmlspecialchars($record["scp_number"]); ?>"
        style="width:100%; max-width:500px; border-radius:10px;"
    >

<?php endif; ?>

<section>

    <h2>Special Containment Procedures</h2>

    <p>
        <?php
        echo nl2br(
            htmlspecialchars($record["containment"])
        );
        ?>
    </p>

    <h2>Description</h2>

    <p>
        <?php
        echo nl2br(
            htmlspecialchars($record["description"])
        );
        ?>
    </p>

</section>

<div class="actions">

    <a
        class="button button-edit"
        href="edit.php?id=<?php echo $record["id"]; ?>"
    >
        Edit Record
    </a>

    <a
        class="button button-delete"
        href="delete.php?id=<?php echo $record["id"]; ?>"
    >
        Delete Record
    </a>

    <a class="button" href="index.php">
        Back to Catalogue
    </a>

</div>

<?php include "includes/footer.php"; ?>