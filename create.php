<?php

require "config/database.php";

$error = "";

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
                INSERT INTO scp_records
                (
                    scp_number,
                    title,
                    object_class,
                    image,
                    containment,
                    description
                )
                VALUES
                (
                    :scp_number,
                    :title,
                    :object_class,
                    :image,
                    :containment,
                    :description
                )
            ";

            $statement = $connection->prepare($sql);

            $statement->execute([
                ":scp_number" => $scpNumber,
                ":title" => $title,
                ":object_class" => $objectClass,
                ":image" => $image,
                ":containment" => $containment,
                ":description" => $description
            ]);

            header(
                "Location: index.php?message=" .
                urlencode("SCP record added successfully.")
            );

            exit;

        } catch (PDOException $errorMessage) {

            if ($errorMessage->getCode() === "23000") {
                $error = "That SCP number already exists.";
            } else {
                $error = "The SCP record could not be added.";
            }
        }
    }
}

include "includes/header.php";

?>

<section class="page-heading">
    <h1>Add New SCP Record</h1>
    <p>Complete the form to add an SCP subject to the database.</p>
</section>

<?php if ($error !== ""): ?>

    <div class="message error">
        <?php echo htmlspecialchars($error); ?>
    </div>

<?php endif; ?>

<form method="post" action="create.php">

    <div class="form-group">
        <label for="scp_number">SCP Number *</label>

        <input
            type="text"
            id="scp_number"
            name="scp_number"
            placeholder="Example: SCP-007"
            required
        >
    </div>

    <div class="form-group">
        <label for="title">Title *</label>

        <input
            type="text"
            id="title"
            name="title"
            placeholder="Example: Abdominal Planet"
            required
        >
    </div>

    <div class="form-group">
        <label for="object_class">Object Class *</label>

        <select id="object_class" name="object_class" required>
            <option value="">Choose an object class</option>
            <option value="Safe">Safe</option>
            <option value="Euclid">Euclid</option>
            <option value="Keter">Keter</option>
        </select>
    </div>

    <div class="form-group">
        <label for="image">Image Path</label>

        <input
            type="text"
            id="image"
            name="image"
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
        ></textarea>
    </div>

    <div class="form-group">
        <label for="description">Description *</label>

        <textarea
            id="description"
            name="description"
            required
        ></textarea>
    </div>

    <button class="button" type="submit">
        Add SCP Record
    </button>

    <a class="button button-delete" href="index.php">
        Cancel
    </a>

</form>

<?php include "includes/footer.php"; ?>