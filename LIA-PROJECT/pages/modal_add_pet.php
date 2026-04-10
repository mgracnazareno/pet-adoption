<div class="modal fade" id="addPetModal" tabindex="-1" aria-labelledby="addPetModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content add-pet-modal">

            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title" id="addPetModalLabel">
                    🐾 List Your Pet
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                <form action="handlers/add_pet.php" method="POST" id="addPetForm">
                    <div class="row g-3">

                        <div class="col-12 col-md-6">
                            <div class="form-row">
                                <label for="mPetName">Pet's Name</label>
                                <input type="text" id="mPetName" name="name" class="form-control" placeholder="e.g. Buddy" required>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="form-row">
                                <label for="mSpecies">Species</label>
                                <select id="mSpecies" name="species" class="form-select" required>
                                    <option value="" disabled selected>Select species</option>
                                    <option value="dog">Dog</option>
                                    <option value="cat">Cat</option>
                                    <option value="rabbit">Rabbit</option>
                                    <option value="bird">Bird</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="form-row">
                                <label for="mGender">Gender</label>
                                <select id="mGender" name="gender" class="form-select" required>
                                    <option value="" disabled selected>Select gender</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="form-row">
                                <label for="mAge">Age (years)</label>
                                <input type="number" id="mAge" name="age" class="form-control" placeholder="e.g. 2" min="0" required>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="form-row">
                                <label for="mAgeGroup">Age Group</label>
                                <select id="mAgeGroup" name="age_group" class="form-select" required>
                                    <option value="" disabled selected>Select age group</option>
                                    <option value="baby">Baby</option>
                                    <option value="young">Young</option>
                                    <option value="adult">Adult</option>
                                    <option value="senior">Senior</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="form-row">
                                <label for="mImageUrl">Image URL</label>
                                <input type="text" id="mImageUrl" name="image_url" class="form-control" placeholder="https://...">
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-row">
                                <label>Adoption Status</label>
                                <div class="d-flex gap-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="status" id="mAvailable" value="available" checked required>
                                        <label class="form-check-label" for="mAvailable">Available</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="status" id="mReserved" value="reserved">
                                        <label class="form-check-label" for="mReserved">Reserved</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="status" id="mAdopted" value="adopted">
                                        <label class="form-check-label" for="mAdopted">Adopted</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-row">
                                <label>Traits</label>
                                <div class="d-flex flex-wrap gap-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="traits[]" id="mFriendly" value="friendly" required>
                                        <label class="form-check-label" for="mFriendly">Friendly</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="traits[]" id="mHouseTrained" value="house-trained">
                                        <label class="form-check-label" for="mHouseTrained">House-trained</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="traits[]" id="mGoodWithKids" value="good with kids">
                                        <label class="form-check-label" for="mGoodWithKids">Good with kids</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="traits[]" id="mPlayful" value="playful">
                                        <label class="form-check-label" for="mPlayful">Playful</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="traits[]" id="mCalm" value="calm">
                                        <label class="form-check-label" for="mCalm">Calm</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="traits[]" id="mVaccinated" value="vaccinated">
                                        <label class="form-check-label" for="mVaccinated">Vaccinated</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-row">
                                <label for="mDescription">Description</label>
                                <textarea id="mDescription" name="description" class="form-control" rows="3" placeholder="Tell us about this pet..."></textarea>
                            </div>
                        </div>

                    </div>
                </form>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="addPetForm" class="btn btn-brand">List My Pet 🐾</button>
            </div>
        </div>
    </div>
</div>
