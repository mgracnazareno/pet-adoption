<section class="cta">
    <div class="container">
        <div class="row align-items-center g-5">

            <!-- LEFT — text content -->
            <div class="col-12 col-md-6">
                <div class="cta-left">
                    <h2 class="section-title">Have a pet that needs a <span class="d-inline-block">new home?</span></h2>
                    <p class="section-sub">List them on Pawfind and connect them with the right family. Every pet deserves a second chance — it only takes a minute to create a listing.</p>
                </div>
            </div>

            <!-- RIGHT — short form -->
            <div class="col-12 col-md-6">
                <div class="cta-form">
                    <div class="cta-form-title">Quick Listing</div>
                    <div class="row g-3">

                        <!-- Pet Name -->
                        <div class="row">
                            <label for="petName" class="form-label">Pet's Name</label>
                            <input type="text" id="petName" class="form-control" placeholder="e.g. Buddy">
                        </div>

                        <!-- Species -->
                        <div class="row">
                            <label for="species" class="form-label">Species</label>
                            <select id="species" class="form-select">
                                <option value="" disabled selected>Select species</option>
                                <option value="dog">Dog</option>
                                <option value="cat">Cat</option>
                                <option value="rabbit">Rabbit</option>
                                <option value="bird">Bird</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <!-- Age Group -->
                        <div class="row">
                            <label for="ageGroup" class="form-label">Age Group</label>
                            <select id="ageGroup" class="form-select">
                                <option value="" disabled selected>Select age group</option>
                                <option value="baby">Baby</option>
                                <option value="young">Young</option>
                                <option value="adult">Adult</option>
                                <option value="senior">Senior</option>
                            </select>
                        </div>

                        <!-- Button -->
                        <div class="row">
                            <button type="button" class="btn btn-brand w-100"
                                    data-bs-toggle="modal"
                                    data-bs-target="#addPetModal">
                                Continue Listing →
                            </button>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>