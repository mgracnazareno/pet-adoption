<?php
$updateErrors = [];
$updateSuccess = "";

if (isset($_POST['updatePetBtn']) && !empty($_POST['pet_id'])) {

    $idToUpdate = (int) $_POST['pet_id'];

    $name        = trim($_POST['pet_name']);
    $species     = $_POST['pet_species'];
    $age         = $_POST['pet_age'];
    $ageNum      = $_POST['pet_age_num'];
    $gender      = $_POST['pet_gender_' . $idToUpdate] ?? "";
    $status      = $_POST['pet_status_' . $idToUpdate] ?? "";
    $trait       = isset($_POST['pet_traits']) ? $_POST['pet_traits'] : [];
    $imageUrl    = $_POST['pet_image_url'];
    $description = trim($_POST['pet_description']);

    $traitsText = implode(", ", $trait);

    // VALIDATIONS
    if ($name === "")    $updateErrors[] = "Pet's name is required";
    if ($species === "") $updateErrors[] = "Please select a species";
    if ($ageNum === "")  $updateErrors[] = "Age in years is required";
    elseif ((int)$ageNum < 0 || (int)$ageNum > 30) $updateErrors[] = "Age must be between 0 and 30";
    if ($age === "")     $updateErrors[] = "Please select an age group";
    if ($gender === "")  $updateErrors[] = "Gender is required";
    if ($status === "")  $updateErrors[] = "Please select an adoption status";

    // DATABASE REQUEST
    if (count($updateErrors) === 0) {
        // $updateConn = getConnection();
        $updateStmt = $conn->prepare(
            "UPDATE pets SET name=?, species=?, age_group=?, gender=?, age_num=?, status=?, traits=?, image_url=?, description=? WHERE id=?"
        );

        $updateStmt->bind_param("ssssissssi", $name, $species, $age, $gender, $ageNum, $status, $traitsText, $imageUrl, $description, $idToUpdate);

        if ($updateStmt->execute()) {
            $updateSuccess = "Pet updated successfully";
            header("Location: index.php?updated=" . $idToUpdate);
            exit;
        } else {
            $updateErrors[] = "Failed to update pet: " . $updateStmt->error;
        }
        $updateStmt->close();
    }

}