<?php
include 'config/connection.php';
$conn = getConnection();
include './handlers/delete_pet.php';
include './handlers/update_pet.php';
include './handlers/read_pet.php';
include './handlers/add_pet.php';
?>


<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Pet Adoption </title>

<!--    GOOGLE FONTS -->
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
<!--    FONTAWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<!--    BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

<!--    CUSTOM CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include './pages/navbar.php'; ?>

<main>
    <?php include './pages/banner.php'; ?>
    <?php include './pages/stats.php'; ?>
    <?php include './pages/pets_section.php'; ?>
    <?php include './pages/category.php'; ?>
    <?php include './pages/how-it-works.php'; ?>
    <?php include './pages/cta.php'; ?>
</main>

<!-- ADD PET MODAL -->
<?php include './pages/modal_add_pet.php'; ?>

<!--BOOTSTRAP -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

<!--SWEET ALERT -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Delete SweetAlert
    document.querySelectorAll('.swal-delete').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const name = this.dataset.name;

            Swal.fire({
                title: 'Delete ' + name + '?',
                text: 'This action cannot be undone.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#e74c3c',
                cancelButtonColor: '#6c757d'
            }).then(result => {
                if (result.isConfirmed) {
                    window.location.href = 'index.php?delete=' + id;
                }
            });
        });
    });

    // Update confirmation
    document.querySelectorAll('.edit-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Save changes?',
                text: 'Are you sure you want to update this pet?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, update',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#f97316',
                cancelButtonColor: '#6c757d'
            }).then(result => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    // Success alert after update redirect
    if (window.location.search.includes('updated=')) {
        Swal.fire({
            title: 'Updated!',
            text: 'Pet has been updated successfully.',
            icon: 'success',
            confirmButtonColor: '#f97316',
            timer: 3000,
            timerProgressBar: true
        });
        history.replaceState(null, '', 'index.php');
    }

    // Success alert after delete redirect
    if (window.location.search.includes('deleted=')) {
        Swal.fire({
            title: 'Deleted!',
            text: 'Pet has been removed.',
            icon: 'success',
            confirmButtonColor: '#f97316',
            timer: 3000,
            timerProgressBar: true
        });
    }

    if (window.location.search.includes('success=')) {
        Swal.fire({
            title: 'Success!',
            text: 'Pet added successfully!',
            icon: 'success',
            confirmButtonColor: '#f97316',
            timer: 3000,
            timerProgressBar: true
        });
        history.replaceState(null, '', 'index.php');
    }

</script>
</body>
</html>