<?php

require "config/database.php";

$sql = "SELECT * FROM scp_records ORDER BY scp_number ASC";
$statement = $connection->prepare($sql);
$statement->execute();

$records = $statement->fetchAll(PDO::FETCH_ASSOC);

include "includes/header.php";

?>

<section class="page-heading">

    <h1>SCP Foundation Database</h1>

    <p>
        View and manage SCP subject records stored in the MySQL database.
    </p>

    <a class="button" href="create.php">
        Add New SCP Record
    </a>

</section>

<?php if (isset($_GET["message"])): ?>

    <div class="message">
        <?php echo htmlspecialchars($_GET["message"]); ?>
    </div>

<?php endif; ?>

<?php if (count($records) > 0): ?>

    <section class="records">

        <?php foreach ($records as $record): ?>

            <article class="card">

                <?php if (!empty($record["image"])): ?>

                    <img
                        src="<?php echo htmlspecialchars($record["image"]); ?>"
                        alt="<?php echo htmlspecialchars($record["scp_number"]); ?>"
                    >

                <?php else: ?>

                    <div class="image-placeholder">
                        No image available
                    </div>

                <?php endif; ?>

                <div class="card-content">

                    <span class="object-class">
                        <?php echo htmlspecialchars($record["object_class"]); ?>
                    </span>

                    <h2>
                        <?php echo htmlspecialchars($record["scp_number"]); ?>
                    </h2>

                    <h3>
                        <?php echo htmlspecialchars($record["title"]); ?>
                    </h3>

                    <p>
                        <?php
                        $shortDescription = substr(
                            $record["description"],
                            0,
                            180
                        );

                        echo htmlspecialchars($shortDescription);
                        ?>...
                    </p>

                    <div class="actions">

                        <a
                            class="button"
                            href="view.php?id=<?php echo $record["id"]; ?>"
                        >
                            View
                        </a>

                        <a
                            class="button button-edit"
                            href="edit.php?id=<?php echo $record["id"]; ?>"
                        >
                            Edit
                        </a>

                        <a
                            class="button button-delete"
                            href="delete.php?id=<?php echo $record["id"]; ?>"
                        >
                            Delete
                        </a>

                    </div>

                </div>

            </article>

        <?php endforeach; ?>

    </section>

<?php else: ?>

    <div class="message">
        No SCP records have been added yet.
    </div>

<?php endif; ?>

<?php include "includes/footer.php"; ?>
