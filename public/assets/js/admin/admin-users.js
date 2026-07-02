document.addEventListener("DOMContentLoaded", () => {

    const form = document.getElementById("userForm");

    const modalElement = document.getElementById("userModal");

    const deleteElement = document.getElementById("deleteModal");

    if (!form || !modalElement) return;

    const modal = new bootstrap.Modal(modalElement);

    const deleteModal = deleteElement
        ? new bootstrap.Modal(deleteElement)
        : null;

    /*
    |--------------------------------------------------------------------------
    | Tambah
    |--------------------------------------------------------------------------
    */

    window.openAddUserModal = function () {

        form.reset();

        form.action = form.dataset.storeUrl;

        document.getElementById("formMethod").value = "POST";

        document.getElementById("userPassword").required = true;

        document.getElementById("userModalTitle").innerText =
            "Tambah Admin";

        document.getElementById("userModalSaveBtn").innerText =
            "Simpan";

        modal.show();

    };

    /*
    |--------------------------------------------------------------------------
    | Edit
    |--------------------------------------------------------------------------
    */

    document.querySelectorAll(".btn-edit").forEach(button => {

        button.addEventListener("click", () => {

            form.action =
                `${form.dataset.updateUrl}/${button.dataset.id}/update`;

            document.getElementById("formMethod").value = "PUT";

            document.getElementById("userModalTitle").innerText =
                "Edit Admin";

            document.getElementById("userModalSaveBtn").innerText =
                "Perbarui";

            document.getElementById("userName").value =
                button.dataset.name;

            document.getElementById("userEmail").value =
                button.dataset.email;

            document.getElementById("userPassword").value = "";

            document.getElementById("userPassword").required = false;

            modal.show();

        });

    });

    /*
    |--------------------------------------------------------------------------
    | Delete
    |--------------------------------------------------------------------------
    */

    window.openDeleteModal = function (button) {

        if (!deleteModal) return;

        document.getElementById("deleteUserName").innerText =
            button.dataset.name;

        document.getElementById("deleteForm").action =
            `${form.dataset.updateUrl}/${button.dataset.id}/delete`;

        deleteModal.show();

    };

});
