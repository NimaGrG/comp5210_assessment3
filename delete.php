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

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $sql = "DELETE FROM scp_records WHERE id = :id";
    $statement = $connection->prepare($sql);

    $statement->execute([
        ":id" => $id
    ]);

    header(
        "Location: index.php?message=" .
        urlencode("SCP record deleted successfully.")
    );

    exit;
}

include "includes/header.php";

?>

<section class="page-heading">

    <h1>Delete SCP Record</h1>

    <p>
        Are you sure you want to permanently delete this record?
    </p>

</section>

<div class="card">

    <div class="card-content">

        <h2>
            <?php echo htmlspecialchars($record["scp_number"]); ?>
        </h2>

        <h3>
            <?php echo htmlspecialchars($record["title"]); ?>
        </h3>

        <p>
            <strong>Object Class:</strong>
            <?php echo htmlspecialchars($record["object_class"]); ?>
        </p>

        <p>
            This action cannot be undone.
        </p>

        <form
            method="post"
            action="delete.php?id=<?php echo $record["id"]; ?>"
        >

            <button
                class="button button-delete"
                type="submit"
            >
                Yes, Delete Record
            </button>

            <a class="button" href="index.php">
                Cancel
            </a>

        </form>

    </div>

</div>

<?php include "includes/footer.php"; ?>