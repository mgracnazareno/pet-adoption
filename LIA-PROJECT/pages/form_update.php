<section class="form-update">
    <div class="container">
        <div class="form-card">

            <h2 class="mb-1">Update Pet</h2>
            <p class="text-muted mb-4">Edit the details of this pet.</p>
            <hr>

            <?php if ($petToEdit): ?>

                <form action="index.php" method="POST">

                    <!-- Hidden input - carries the pet id to the update logic -->
                    <input type="hidden" name="pet_id" value="<?= $petToEdit['id'] ?>">

                    <!-- PET NAME -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="petName" class="form-label">Pet name</label>
                            <input type="text" class="form-control" id="petName" name="pet_name"
                                   value="<?= htmlspecialchars($petToEdit['name']) ?>">
                        </div>

                        <!-- SPECIES -->
                        <div class="col-md-6">
                            <label for="species" class="form-label">Species</label>
                            <select class="form-select" id="species" name="pet_species">
                                <option value="">Select species</option>
                                <option value="Dog" <?= $petToEdit['species'] === "Dog" ? "selected" : "" ?>>Dog</option>
                                <option value="Cat" <?= $petToEdit['species'] === "Cat" ? "selected" : "" ?>>Cat</option>
                                <option value="Rabbit" <?= $petToEdit['species'] === "Rabbit" ? "selected" : "" ?>>Rabbit</option>
                                <option value="Bird" <?= $petToEdit['species'] === "Bird" ? "selected" : "" ?>>Bird</option>
                            </select>
                        </div>
                    </div>

                    <!-- AGE GROUP + AGE IN NUMBER -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="age_group" class="form-label">Age group</label>
                            <select class="form-select" id="age_group" name="pet_age">
                                <option value="">Select age</option>
                                <option value="Baby" <?= $petToEdit['age_group'] === "Baby" ? "selected" : "" ?>>Baby</option>
                                <option value="Young" <?= $petToEdit['age_group'] === "Young" ? "selected" : "" ?>>Young</option>
                                <option value="Adult" <?= $petToEdit['age_group'] === "Adult" ? "selected" : "" ?>>Adult</option>
                                <option value="Senior" <?= $petToEdit['age_group'] === "Senior" ? "selected" : "" ?>>Senior</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="petAge" class="form-label">Age (in years)</label>
                            <input type="number" class="form-control" id="petAge" name="pet_age_num"
                                   min="0" max="30" value="<?= $petToEdit['age_num'] ?>">
                        </div>
                    </div>

                    <!-- GENDER + STATUS -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label d-block">Gender</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" value="Male" name="pet_gender" id="male"
                                    <?= $petToEdit['gender'] === "Male" ? "checked" : "" ?>>
                                <label class="form-check-label" for="male">Male</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" value="Female" name="pet_gender" id="female"
                                    <?= $petToEdit['gender'] === "Female" ? "checked" : "" ?>>
                                <label class="form-check-label" for="female">Female</label>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label d-block">Adoption status</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" value="available" name="pet_status" id="available"
                                    <?= $petToEdit['status'] === "available" ? "checked" : "" ?>>
                                <label class="form-check-label" for="available">Available</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" value="reserved" name="pet_status" id="reserved"
                                    <?= $petToEdit['status'] === "reserved" ? "checked" : "" ?>>
                                <label class="form-check-label" for="reserved">Reserved</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" value="adopted" name="pet_status" id="adopted"
                                    <?= $petToEdit['status'] === "adopted" ? "checked" : "" ?>>
                                <label class="form-check-label" for="adopted">Adopted</label>
                            </div>
                        </div>
                    </div>

                    <!-- TRAITS -->
                    <?php $editTraits = explode(", ", $petToEdit['traits']); ?>
                    <div class="mb-3">
                        <label class="form-label d-block">Traits</label>
                        <div class="d-flex flex-wrap gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="pet_traits[]" id="checkFriendly" value="Friendly"
                                    <?= in_array("Friendly", $editTraits) ? "checked" : "" ?>>
                                <label class="form-check-label" for="checkFriendly">Friendly</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="pet_traits[]" id="checkHouseTrained" value="House-trained"
                                    <?= in_array("House-trained", $editTraits) ? "checked" : "" ?>>
                                <label class="form-check-label" for="checkHouseTrained">House-trained</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="pet_traits[]" id="checkGoodWithKids" value="Good with kids"
                                    <?= in_array("Good with kids", $editTraits) ? "checked" : "" ?>>
                                <label class="form-check-label" for="checkGoodWithKids">Good with kids</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="pet_traits[]" id="checkPlayful" value="Playful"
                                    <?= in_array("Playful", $editTraits) ? "checked" : "" ?>>
                                <label class="form-check-label" for="checkPlayful">Playful</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="pet_traits[]" id="checkCalm" value="Calm"
                                    <?= in_array("Calm", $editTraits) ? "checked" : "" ?>>
                                <label class="form-check-label" for="checkCalm">Calm</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="pet_traits[]" id="checkVaccinated" value="Vaccinated"
                                    <?= in_array("Vaccinated", $editTraits) ? "checked" : "" ?>>
                                <label class="form-check-label" for="checkVaccinated">Vaccinated</label>
                            </div>
                        </div>
                    </div>

                    <!-- IMAGE URL -->
                    <div class="mb-3">
                        <label for="imageUrl" class="form-label">Image URL</label>
                        <input type="url" class="form-control" id="imageUrl" name="pet_image_url"
                               value="<?= htmlspecialchars($petToEdit['image_url']) ?>">
                    </div>

                    <!-- DESCRIPTION -->
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" rows="4" name="pet_description"><?= htmlspecialchars($petToEdit['description']) ?></textarea>
                    </div>

                    <!-- BUTTON -->
                    <div class="mb-3">
                        <input type="submit" class="btn btn-success" value="Save Changes" name="updatePetBtn">
                        <a href="index.php" class="btn btn-secondary">Cancel</a>
                    </div>

                    <!-- FEEDBACK -->
                    <div class="feedback">
                        <p class="text-danger">
                            <?php if (!empty($updateErrors)) foreach ($updateErrors as $error) echo $error . "<br>"; ?>
                        </p>
                    </div>

                </form>

            <?php else: ?>
                <p class="text-muted">No pet selected for editing.</p>
            <?php endif; ?>

        </div>
    </div>
</section>