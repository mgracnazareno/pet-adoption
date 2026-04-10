<section class="form-create">
    <div class="container">
        <div class="form-card">


        <h2 class="mb-1">Add a pet</h2>
        <p class="text-muted mb-4">Fill in the details to list a new pet for adoption.</p>
        <hr>

        <form action="index.php" method="POST"  id="addPetForm">

<!--             PET NAME -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="petName" class="form-label">Pet name</label>
                    <input type="text" class="form-control" id="petName" name="pet_name" placeholder="e.g. Mochi" required>
                </div>

<!--                SPECIES -->
                <div class="col-md-6">
                    <label for="species" class="form-label">Species</label>
                    <select class="form-select" id="species" name="pet_species" required>
                        <option value="" disabled selected>Select species</option>
                        <option value="Dog">Dog</option>
                        <option value="Cat">Cat</option>
                        <option value="Rabbit">Rabbit</option>
                        <option value="Bird">Bird</option>
                    </select>
                </div>
            </div>

            <div class="row mb-3">
<!--                AGE GROUP -->
                <div class="col-md-6">
                    <label for="age_group" class="form-label">Age group</label>
                    <select class="form-select" id="age_group" name="pet_age" required>
                        <option value ="" disabled selected>Select age</option>
                        <option value="Baby">Baby</option>
                        <option value="Young">Young</option>
                        <option value="Adult">Adult</option>
                        <option value="Senior">Senior</option>
                    </select>
                </div>

<!--                AGE IN NUMBER -->
                <div class="col-md-6">
                    <label for="petAge" class="form-label">Age (in years)</label>
                    <input type="number" class="form-control" id="petAge" name="pet_age_num" min="0" max="30" placeholder="e.g. 2" required>
                </div>
            </div>

            <div class="row mb-3">

<!--                Gender-->
                <div class="col-md-6">
                    <label class="form-label d-block">Gender</label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" value="Male" name="pet_gender" id="male" required>
                        <label class="form-check-label" for="male">Male</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" value="Female" name="pet_gender" id="female" required>
                        <label class="form-check-label" for="female">Female</label>
                    </div>
                </div>

<!--                ADOPTION STATUS -->
                <div class="col-md-6">
                    <label class="form-label d-block">Adoption status</label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" value="available" name="pet_status" id="available" required>
                        <label class="form-check-label" for="available">Available</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" value="reserved" name="pet_status" id="reserved">
                        <label class="form-check-label" for="reserved">Reserved</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" value="adopted" name="pet_status" id="adopted">
                        <label class="form-check-label" for="adopted">Adopted</label>
                    </div>
                </div>
            </div>

            <div class="mb-3">
<!--                TRAITS -->
                <label class="form-label d-block">Traits</label>

                <div class="d-flex flex-wrap gap-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="pet_traits[]" id="checkFriendly" value="Friendly" >
                        <label class="form-check-label" for="checkFriendly">Friendly</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="pet_traits[]" id="checkHouseTrained" value="House-trained">
                        <label class="form-check-label" for="checkHouseTrained">House-trained</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="pet_traits[]" id="checkGoodWithKids" value="Good with kids">
                        <label class="form-check-label" for="checkGoodWithKids">Good with kids</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="pet_traits[]" id="checkPlayful" value="Playful">
                        <label class="form-check-label" for="checkPlayful">Playful</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="pet_traits[]" id="checkCalm" value="Calm">
                        <label class="form-check-label" for="checkCalm">Calm</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="pet_traits[]" id="checkVaccinated" value="Vaccinated">
                        <label class="form-check-label" for="checkVaccinated">Vaccinated</label>
                    </div>
                </div>
            </div>

<!--            IMAGE URL -->
            <div class="mb-3">
                <label for="imageUrl" class="form-label">Image URL</label>
                <input type="url" class="form-control" id="imageUrl" name="pet_image_url" required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" rows="4" name="pet_description" required></textarea>
            </div>

<!--            BUTTON -->
            <div class="error-box text-danger mb-2"></div>
            <div class="mb-3">
                <input type="submit" class="btn btn-success" value="Add pet" name="addPetBtn">
            </div>

            <div class="feedback">
                <?php if(isset($_GET['success'])): ?>
                    <p class="text-success">Pet added successfully!</p>
                <?php endif; ?>
                <?php if(isset($_GET['error'])): ?>
                    <p class="text-danger">Failed to add pet. Please try again.</p>
                <?php endif; ?>
            </div>

        </form>
        </div> <!-- end form-card -->
    </div> <!-- end container -->

    <script>
        const addPetForm = document.querySelector('#addPetForm');
        const errorBox = document.querySelector('.error-box');

        addPetForm.addEventListener('submit', function(e) {
            let errors = [];

            const traits = addPetForm.querySelectorAll('input[name="pet_traits[]"]:checked');

            if (traits.length === 0) {
                errors.push("Please select at least one trait.");
            }
            if (errors.length > 0) {
                e.preventDefault();
                errorBox.innerHTML = errors.join("<br>");
            } else {
                errorBox.innerHTML = "";
            }
        });
    </script>

</section>