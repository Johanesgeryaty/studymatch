<form id="userForm" method="POST" action="{{ route('admin.users.store') }}"
    data-store-url="{{ route('admin.users.store') }}" data-update-url="{{ url('admin/users') }}">

    @csrf

    <input type="hidden" id="formMethod" name="_method" value="POST">

    <input type="hidden" name="role" value="admin">

    <div class="modal fade" id="userModal" tabindex="-1">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title" id="userModalTitle">

                        Tambah Admin

                    </h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <div class="mb-3">

                        <label>Nama</label>

                        <input id="userName" name="name" class="form-control" required>

                    </div>

                    <div class="mb-3">

                        <label>Email</label>

                        <input id="userEmail" name="email" type="email" class="form-control" required>

                    </div>

                    <div class="mb-3">

                        <label>Password</label>

                        <input id="userPassword" name="password" type="password" class="form-control">

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">

                        Batal

                    </button>

                    <button id="userModalSaveBtn" class="btn btn-primary">

                        Simpan

                    </button>

                </div>

            </div>

        </div>

    </div>

</form>

<form id="deleteForm" method="POST">

    @csrf
    @method('DELETE')

    <div class="modal fade" id="deleteModal">

        <div class="modal-dialog modal-dialog-centered modal-sm">

            <div class="modal-content">

                <div class="modal-body text-center">

                    <h5>Hapus Pengguna?</h5>

                    <p>

                        <strong id="deleteUserName"></strong>

                    </p>

                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">

                        Batal

                    </button>

                    <button class="btn btn-danger">

                        Hapus

                    </button>

                </div>

            </div>

        </div>

    </div>

</form>
