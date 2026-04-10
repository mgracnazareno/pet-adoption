<?php

?>

<section class="pets py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="pets-subheader">
                    <span class="section-eyebrow">Meet the animals</span>
                    <h2 class="section-title">Pets looking for a home</h2>
                    <p class="section-sub">Each one has a story. Find the one that feels like yours.</p>
                </div>
            </div>
            <div class="col-md-6 d-flex align-items-end justify-content-md-end mb-4">
                <div class="filter-row d-flex justify-content-start align-items-end flex-wrap mb-3">
                    <button class="filter-tab">All</button>
                    <button class="filter-tab">Dogs</button>
                    <button class="filter-tab">Cats</button>
                    <button class="filter-tab">Rabbits</button>
                    <button class="filter-tab">Other</button>
                </div>
            </div>
        </div>

        <ul class="nav pawfind-tabs" id="viewTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="cards-tab" data-bs-toggle="tab"
                        data-bs-target="#cardsPane" type="button" role="tab" aria-selected="true">
                    <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="7" height="7"></rect>
                        <rect x="14" y="3" width="7" height="7"></rect>
                        <rect x="3" y="14" width="7" height="7"></rect>
                        <rect x="14" y="14" width="7" height="7"></rect>
                    </svg>Cards view
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="table-tab" data-bs-toggle="tab"
                        data-bs-target="#tablePane" type="button" role="tab" aria-selected="false">
                    <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <line x1="3" y1="12" x2="21" y2="12"></line>
                        <line x1="3" y1="18" x2="21" y2="18"></line>
                    </svg>Tables view
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="add-pet-tab" data-bs-toggle="tab"
                        data-bs-target="#addPetPane" type="button" role="tab" aria-selected="false">
                    <svg viewBox="0 0 24 24" width="20" height="20" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" fill="none">
                        <line x1="12" y1="5" x2="12" y2="19"/>
                        <line x1="5" y1="12" x2="19" y2="12"/>
                    </svg>Add Pet
                </button>
            </li>
        </ul>

        <div class="tab-content" id="viewTabContent">

            <!-- ========== CARDS PANE ========== -->
            <div class="tab-pane fade active show" id="cardsPane" role="tabpanel" aria-labelledby="cards-tab">
                <?php include 'cards_view.php'; ?>
            </div>
            <!-- ========== END CARDS PANE ========== -->

            <!-- ========== TABLE PANE ========== -->
            <div class="tab-pane fade" id="tablePane" role="tabpanel" aria-labelledby="table-tab">
                <?php include 'table_view.php'; ?>
            </div>
            <!-- ========== END TABLE PANE ========== -->

            <!-- ========== ADD PET PANE ========== -->
            <div class="tab-pane fade" id="addPetPane" role="tabpanel" aria-labelledby="add-pet-tab">
                <?php include (__DIR__ . '/form_create.php'); ?>
            </div>
        </div>
    </div>
</section>

<!-- ========== EDIT MODALS  ========== -->
<?php  include 'edit_modals.php'; ?>
<!-- ========== END EDIT MODALS ========== -->