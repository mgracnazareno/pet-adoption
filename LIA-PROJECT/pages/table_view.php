
<div class="table-responsive">
    <table class="pets-table">
        <thead>
        <tr>
            <th>Pet</th>
            <th>Species</th>
            <th>Age group</th>
            <th>Status</th>
            <th>Traits</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php while ($pet = $resultTable->fetch_assoc()):
            $petTraits = array_map('trim', explode(', ', $pet['traits']));
            ?>
            <tr data-species="<?= strtolower($pet['species']) ?>">
                <td>
                    <div class="tbl-pet-cell">
                        <img class="tbl-thumb" src="<?= htmlspecialchars($pet['image_url']) ?>"
                             alt="<?= htmlspecialchars($pet['name']) ?>"/>
                        <div>
                            <div class="tbl-name"><?= htmlspecialchars($pet['name']) ?></div>
                            <div class="tbl-info"><?= htmlspecialchars($pet['gender']) ?>
                                · <?= htmlspecialchars($pet['age_num']) ?> yrs
                            </div>
                        </div>
                    </div>
                </td>
                <td><?= htmlspecialchars($pet['species']) ?></td>
                <td><?= htmlspecialchars($pet['age_group']) ?></td>
                <td>
                    <span class="pet-status-badge" style="position:static;display:inline-block">
                        <?= $pet['status'] ?>
                    </span>
                </td>
                <td>
                    <div class="tbl-traits">
                        <?php foreach ($petTraits as $trait): ?>
                            <span class="trait-pill"><?= htmlspecialchars($trait) ?></span>
                        <?php endforeach; ?>
                    </div>
                </td>
                <td><?= htmlspecialchars($pet['description']) ?></td>
                <td>
                    <div class="tbl-actions">
                        <button class="tbl-btn-edit" data-bs-toggle="modal"
                                data-bs-target="#editModal-<?= $pet['id'] ?>">Edit
                        </button>
                        <a href="#" class="tbl-btn-delete tbl-del swal-delete"
                           data-id="<?= $pet['id'] ?>"
                           data-name="<?= htmlspecialchars($pet['name']) ?>">Delete</a>
                        <button class="tbl-btn-view">View</button>
                    </div>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>