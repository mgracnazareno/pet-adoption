<?php while ($pet = $resultModals->fetch_assoc()):
    $petTraits = array_map('trim', explode(",", $pet['traits']));
    ?>
    <div class="modal fade" id="editModal-<?= $pet['id'] ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit <?= htmlspecialchars($pet['name']) ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="index.php" method="POST" class="edit-form">
                        <input type="hidden" name="updatePetBtn" value="1">
                        <input type="hidden" name="pet_id" value="<?= $pet['id'] ?>">

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Pet name</label>
                                <input type="text" class="form-control" name="pet_name"
                                       value="<?= htmlspecialchars($pet['name']) ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Species</label>
                                <select class="form-select" name="pet_species">
                                    <option value="">Select species</option>
                                    <option value="Dog" <?= $pet['species'] === "Dog" ? "selected" : "" ?>>Dog</option>
                                    <option value="Cat" <?= $pet['species'] === "Cat" ? "selected" : "" ?>>Cat</option>
                                    <option value="Rabbit" <?= $pet['species'] === "Rabbit" ? "selected" : "" ?>>
                                        Rabbit
                                    </option>
                                    <option value="Bird" <?= $pet['species'] === "Bird" ? "selected" : "" ?>>Bird
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Age group</label>
                                <select class="form-select" name="pet_age">
                                    <option value="">Select age</option>
                                    <option value="Baby" <?= $pet['age_group'] === "Baby" ? "selected" : "" ?>>Baby
                                    </option>
                                    <option value="Young" <?= $pet['age_group'] === "Young" ? "selected" : "" ?>>Young
                                    </option>
                                    <option value="Adult" <?= $pet['age_group'] === "Adult" ? "selected" : "" ?>>Adult
                                    </option>
                                    <option value="Senior" <?= $pet['age_group'] === "Senior" ? "selected" : "" ?>>
                                        Senior
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Age (in years)</label>
                                <input type="number" class="form-control" name="pet_age_num"
                                       min="0" max="30" value="<?= $pet['age_num'] ?>">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label d-block">Gender</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" value="Male"
                                           name="pet_gender_<?= $pet['id'] ?>"
                                        <?= $pet['gender'] === "Male" ? "checked" : "" ?>>
                                    <label class="form-check-label">Male</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" value="Female"
                                           name="pet_gender_<?= $pet['id'] ?>"
                                        <?= $pet['gender'] === "Female" ? "checked" : "" ?>>
                                    <label class="form-check-label">Female</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label d-block">Adoption status</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" value="available"
                                           name="pet_status_<?= $pet['id'] ?>"
                                        <?= $pet['status'] === "available" ? "checked" : "" ?>>
                                    <label class="form-check-label">Available</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" value="reserved"
                                           name="pet_status_<?= $pet['id'] ?>"
                                        <?= $pet['status'] === "reserved" ? "checked" : "" ?>>
                                    <label class="form-check-label">Reserved</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" value="adopted"
                                           name="pet_status_<?= $pet['id'] ?>"
                                        <?= $pet['status'] === "adopted" ? "checked" : "" ?>>
                                    <label class="form-check-label">Adopted</label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label d-block">Traits</label>
                            <div class="d-flex flex-wrap gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="pet_traits[]" value="Friendly"
                                        <?= in_array("Friendly", $petTraits) ? "checked" : "" ?>>
                                    <label class="form-check-label">Friendly</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="pet_traits[]"
                                           value="House-trained"
                                        <?= in_array("House-trained", $petTraits) ? "checked" : "" ?>>
                                    <label class="form-check-label">House-trained</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="pet_traits[]"
                                           value="Good with kids"
                                        <?= in_array("Good with kids", $petTraits) ? "checked" : "" ?>>
                                    <label class="form-check-label">Good with kids</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="pet_traits[]" value="Playful"
                                        <?= in_array("Playful", $petTraits) ? "checked" : "" ?>>
                                    <label class="form-check-label">Playful</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="pet_traits[]" value="Calm"
                                        <?= in_array("Calm", $petTraits) ? "checked" : "" ?>>
                                    <label class="form-check-label">Calm</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="pet_traits[]"
                                           value="Vaccinated"
                                        <?= in_array("Vaccinated", $petTraits) ? "checked" : "" ?>>
                                    <label class="form-check-label">Vaccinated</label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Image URL</label>
                            <input type="url" class="form-control" name="pet_image_url"
                                   value="<?= htmlspecialchars($pet['image_url']) ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" rows="4"
                                      name="pet_description"><?= htmlspecialchars($pet['description']) ?></textarea>
                        </div>

                        <div class="d-flex gap-2 justify-content-end">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <input type="submit" class="btn btn-success" value="Save Changes" name="updatePetBtn">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php endwhile; ?>
