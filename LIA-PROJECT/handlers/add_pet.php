<?php

// no redeclaration


$errors = [];
$successMessage = "";


if (isset($_POST['addPetBtn'])){
    $name = trim($_POST['pet_name']);
    $species = $_POST['pet_species'];
    $ageNum  = $_POST['pet_age_num'];
    $age = $_POST['pet_age'];
    $gender = $_POST['pet_gender'] ?? "";
    $status = $_POST['pet_status'] ?? "";
    $trait = isset($_POST['pet_traits']) ? $_POST['pet_traits'] : [];
    $imageUrl = $_POST['pet_image_url'];
    $description = trim($_POST['pet_description']);

    $traitsText = implode(", ", $trait);

    //VALIDATIONS
    if  ($name === "") {
        $errors[] = "Pet's name is required";
    }

    if ($species === "" || $species === "Select species"){
        $errors[] = "Please select a species";
    }

    if ($ageNum === ""){
        $errors[] = "Age in years is required";
    }elseif ((int) $ageNum < 0 || (int) $ageNum > 30){
        $errors[] = "Age must be between 0 and 30";
    }

    if ($age === "" || $age === "Select age"){
        $errors[] = "Please select an age group";
    }

    if ($gender === ""){
        $errors[] ="Gender is required";
    }

    if ($status === ""){
        $errors[] ="Please select an adoption status";
    }

    if (empty($trait)) {
        $errors[] = "Please select at least one trait";
    }

    if (count($errors) === 0) {
        $stmt = $conn->prepare("INSERT INTO pets (name, species, age_group, age_num, gender, status, traits, image_url, description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssisssss", $name, $species, $age, $ageNum, $gender, $status, $traitsText, $imageUrl, $description);

        if ($stmt->execute()) {
            header("Location: index.php?success=1");
            exit;
        } else {
            header("Location: index.php?error=1");
            exit;
        }
        $stmt->close();
    } else {
        header("Location: index.php?error=1");
        exit;
    }
}

