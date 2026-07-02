document.addEventListener("DOMContentLoaded", function () {

    // ==========================
    // Modal
    // ==========================

    const skillModalEl = document.getElementById("skillModal");
    const deleteModalEl = document.getElementById("skillDeleteModal");

    const skillModal = skillModalEl
        ? new bootstrap.Modal(skillModalEl)
        : null;

    const deleteModal = deleteModalEl
        ? new bootstrap.Modal(deleteModalEl)
        : null;

    // ==========================
    // Form
    // ==========================

    const form = document.getElementById("skillForm");

    if (!form) return;

    const title = document.getElementById("skillModalTitle");
    const nameInput = document.getElementById("skillModalName");
    const descInput = document.getElementById("skillModalDesc");
    const saveBtn = document.getElementById("skillModalSaveBtn");

    const storeUrl = form.dataset.storeUrl;
    const updateUrl = form.dataset.updateUrl;

    // ==========================
    // Tambah Skill
    // ==========================

    window.openAddSkillModal = function () {

        form.action = storeUrl;

        // Hapus _method jika sebelumnya edit
        const methodInput = form.querySelector('input[name="_method"]');
        if (methodInput) {
            methodInput.remove();
        }

        title.textContent = "Tambah Skill";
        saveBtn.textContent = "Simpan";

        form.reset();

        skillModal.show();
    };

    // ==========================
    // Edit Skill
    // ==========================

    document.querySelectorAll(".btn-edit").forEach(btn => {

        btn.addEventListener("click", function () {

            const id = this.dataset.id;

            form.action = `${updateUrl}/${id}/update`;

            // Route update menggunakan POST
            // Jadi tidak perlu @method('PUT')

            const methodInput = form.querySelector('input[name="_method"]');
            if (methodInput) {
                methodInput.remove();
            }

            title.textContent = "Edit Skill";
            saveBtn.textContent = "Update";

            nameInput.value = this.dataset.name;
            descInput.value = this.dataset.deskripsi;

            skillModal.show();

        });

    });

    // ==========================
    // Delete Skill
    // ==========================

    const deleteForm = document.getElementById("deleteSkillForm");
    const deleteName = document.getElementById("skillDeleteName");

    document.querySelectorAll(".btn-delete").forEach(btn => {

        btn.addEventListener("click", function () {

            const id = this.dataset.id;

            deleteName.textContent = this.dataset.name;

            deleteForm.action = `${updateUrl}/${id}/delete`;

            deleteModal.show();

        });

    });

});
