<div class="row">
    <?php while ($pet = $resultCard->fetch_assoc()):
        $petTraits = array_map('trim', explode(",", $pet['traits']));
        ?>
        <div class="col-md-4 mb-4">
            <div class="pet-card">
                <div class="pet-img-holder">
                    <img src="<?= $pet['image_url'] ?>" alt="" class="card-img-top">
                </div>
                <span class="pet-status-badge"><?= $pet['status'] ?></span>
                <div class="card-body px-4">
                    <div class="pet-card-header d-flex justify-content-between align-items-center my-3">
                        <p class="pet-name"><?= $pet['name'] ?></p>
                        <span class="pet-age"><?= $pet['age_group'] ?></span>
                    </div>
                    <div class="pet-info d-flex">
                        <p class="pet-species"><?= $pet['species'] ?></p>
                        <p class="pet-gender"><?= $pet['gender'] ?></p>
                        <p class="pet-age-year"><?= $pet['age_num'] ?> <?= $pet['age_num'] == 1 ? 'yr' : 'yrs' ?></p>

                    </div>
                    <p class="description"><?= $pet['description'] ?></p>
                    <div class="pet-traits">
                        <?php foreach ($petTraits as $trait): ?>
                            <span class="trait-pill"><?= htmlspecialchars($trait) ?></span>
                        <?php endforeach; ?>
                    </div>

                    <div class="pet-actions">
                        <button class="btn-edit" data-bs-toggle="modal"
                                data-bs-target="#editModal-<?= $pet['id'] ?>">Edit
                        </button>
                        <!--                                        <a href="index.php?delete=--><?php //= $pet['id']
                        ?><!--" class="btn-delete">Delete</a>-->
                        <a href="#" class="btn-delete swal-delete"
                           data-id="<?= $pet['id'] ?>"
                           data-name="<?= htmlspecialchars($pet['name']) ?>">Delete</a>

                        <button class="btn-view">View Profile</button>
                    </div>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
</div>

