<?php

require "config/database.php";

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    header("Location: index.php");
    exit;
}

$id = $_GET["id"];
$error = "";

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

    $scpNumber = trim($_POST["scp_number"]);
    $title = trim($_POST["title"]);
    $objectClass = trim($_POST["object_class"]);
    $image = trim($_POST["image"]);
    $containment = trim($_POST["containment"]);
    $description = trim($_POST["description"]);

    if (
        $scpNumber === "" ||
        $title === "" ||
        $objectClass === "" ||
        $containment === "" ||
        $description === ""
    ) {
        $error = "Please complete all required fields.";
    } else {

        try {

            $sql = "
                UPDATE scp_records
                SET
                    scp_number = :scp_number,
                    title = :title,
                    object_class = :object_class,
                    image = :image,
                    containment = :containment,
                    description = :description
                WHERE id = :id
            ";

            $statement = $connection->prepare($sql);

            $statement->execute([
                ":scp_number" => $scpNumber,
                ":title" => $title,
                ":object_class" => $objectClass,
                ":image" => $image,
                ":containment" => $containment,
                ":description" => $description,
                ":id" => $id
            ]);

            header(
                "Location: index.php?message=" .
                urlencode("SCP record updated successfully.")
            );

            exit;

        } catch (PDOException $errorMessage) {

            if ($errorMessage->getCode() === "23000") {
                $error = "That SCP number already exists.";
            } else {
                $error = "The SCP record could not be updated.";
            }
        }
    }

    $record["scp_number"] = $scpNumber;
    $record["title"] = $title;
    $record["object_class"] = $objectClass;
    $record["image"] = $image;
    $record["containment"] = $containment;
    $record["description"] = $description;
}

include "includes/header.php";

?>

<section class="page-heading">

    <h1>Edit SCP Record</h1>

    <p>
        Update the information for
        <?php echo htmlspecialchars($record["scp_number"]); ?>.
    </p>

</section>

<?php if ($error !== ""): ?>

    <div class="message error">
        <?php echo htmlspecialchars($error); ?>
    </div>

<?php endif; ?>

<form method="post" action="edit.php?id=<?php echo $record["id"]; ?>">

    <div class="form-group">

        <label for="scp_number">
            SCP Number *
        </label>

        <input
            type="text"
            id="scp_number"
            name="scp_number"
            value="<?php echo htmlspecialchars($record["scp_number"]); ?>"
            required
        >

    </div>

    <div class="form-group">

        <label for="title">
            Title *
        </label>

        <input
            type="text"
            id="title"
            name="title"
            value="<?php echo htmlspecialchars($record["title"]); ?>"
            required
        >

    </div>

    <div class="form-group">

        <label for="object_class">
            Object Class *
        </label>

        <select
            id="object_class"
            name="object_class"
            required
        >

            <option value="Safe"
                <?php
                if ($record["object_class"] === "Safe") {
                    echo "selected";
                }
                ?>
            >
                Safe
            </option>

            <option value="Euclid"
                <?php
                if ($record["object_class"] === "Euclid") {
                    echo "selected";
                }
                ?>
            >
                Euclid
            </option>

            <option value="Keter"
                <?php
                if ($record["object_class"] === "Keter") {
                    echo "selected";
                }
                ?>
            >
                Keter
            </option>

        </select>

    </div>

    <div class="form-group">

        <label for="image">
            Image Path
        </label>

        <input
            type="text"
            id="image"
            name="image"
            value="<?php echo htmlspecialchars($record["image"]); ?>"
            placeholder="Example: images/scp-007.jpg"
        >

    </div>

    <div class="form-group">

        <label for="containment">
            Special Containment Procedures *
        </label>

        <textarea
            id="containment"
            name="containment"
            required
        ><?php echo htmlspecialchars($record["containment"]); ?></textarea>

    </div>

    <div class="form-group">

        <label for="description">
            Description *
        </label>

        <textarea
            id="description"
            name="description"
            required
        ><?php echo htmlspecialchars($record["description"]); ?></textarea>

    </div>

    <button class="button button-edit" type="submit">
        Update SCP Record
    </button>

    <a
        class="button"
        href="view.php?id=<?php echo $record["id"]; ?>"
    >
        Cancel
    </a>

</form>

<?php include "includes/footer.php"; ?>
