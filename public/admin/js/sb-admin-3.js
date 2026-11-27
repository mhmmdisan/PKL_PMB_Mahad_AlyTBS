$(document).ready(function () {





    // untuk create mahasantri
    let rowIndex1 = 1; // Mulai dari indeks 1 karena baris default menggunakan indeks 0.

    // Tambah baris baru
    $('#addRow1').on('click', function () {
        let newRow1 = `
            <tr>
                <input type="hidden" name="mahasantri[${rowIndex1}][role]" value="mahasantri">
                <input type="hidden" name="mahasantri[${rowIndex1}][password]" value="12345678">

                <td>
                    <input type="text" name="mahasantri[${rowIndex1}][username]"
                        class="form-control" placeholder="Nim">
                </td>
                <td>
                    <input type="text" name="mahasantri[${rowIndex1}][name]"
                        class="form-control" placeholder="Nama">
                </td>
                <td>
                    <input type="email" name="mahasantri[${rowIndex1}][email]"
                        class="form-control" placeholder="Email">
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-danger remove-row1">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </td>
            </tr>`;
        $('#tambahMahasantriTable1 tbody').append(newRow1);
        rowIndex1++;
    });

    // Hapus baris
    $(document).on('click', '.remove-row1', function () {
        $(this).closest('tr').remove();
    });



    // untuk create dosen
    let rowIndex2 = 1; // Mulai dari indeks 1 karena baris default menggunakan indeks 0.

    // Tambah baris baru
    $('#addRow2').on('click', function () {
        let newRow2 = `
            <tr>
                <input type="hidden" name="mahasantri[${rowIndex2}][role]" value="dosen">
                <input type="hidden" name="mahasantri[${rowIndex2}][password]" value="12345678">

                <td>
                    <input type="text" name="mahasantri[${rowIndex2}][username]"
                        class="form-control" placeholder="Nidn">
                </td>
                <td>
                    <input type="text" name="mahasantri[${rowIndex2}][name]"
                        class="form-control" placeholder="Nama">
                </td>
                <td>
                    <input type="email" name="mahasantri[${rowIndex2}][email]"
                        class="form-control" placeholder="Email">
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-danger remove-row2">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </td>
            </tr>`;
        $('#tambahDosenTable2 tbody').append(newRow2);
        rowIndex2++;
    });

    // Hapus baris
    $(document).on('click', '.remove-row2', function () {
        $(this).closest('tr').remove();
    });


    // untuk create matkul
    let rowIndex3 = 1; // Mulai dari indeks 1 karena baris default menggunakan indeks 0.

    // Tambah baris baru
    $('#addRow3').on('click', function () {
        const dropdownOptions = prodis.map(prodi =>
            `<option value="${prodi.id}">${prodi.name}</option>`
        ).join("");

        let newRow3 = `
            <div class="form-rows">
                            <div class="form-row mb-1">
                                <div class="col-md-4">
                                    <label for="kode" class="col-form-label">Kode</label>
                                    <input type="text" name="matkul[${rowIndex3}][kode]" class="form-control" placeholder="Kode">
                                </div>
                                <div class="col-md-4">
                                    <label for="name" class="col-form-label">Nama</label>
                                    <input type="text" id="name${rowIndex3}" name="matkul[${rowIndex3}][name]" class="form-control" placeholder="Nama Matkul">
                                </div>
                                <div class="col-md-4">
                                    <label for="slug" class="col-form-label">Slug</label>
                                    <input type="text" id="slug${rowIndex3}" name="matkul[${rowIndex3}][slug]" class="form-control" placeholder="Slug" readonly>
                                </div>

                            </div>
                            <div class="form-row">
                                <div class="col-md-4">
                                    <label for="deskripsi" class="col-form-label">Deskripsi</label>
                                    <input type="text" name="matkul[${rowIndex3}][deskripsi]" class="form-control" placeholder="Deskripsi">
                                </div>

                                <div class="col-md-4">
                                    <label for="semester" class="col-form-label">Semester</label>
                                    <input type="number" name="matkul[${rowIndex3}][semester]" class="form-control" placeholder="Semester">
                                </div>
                                <div class="col-md-4">
                                    <label for="sks" class="col-form-label">SKS</label>
                                    <input type="number" name="matkul[${rowIndex3}][sks]" class="form-control" placeholder="SKS">
                                </div>

                            </div>
                            <div class="form-row">
                                <div class="col-md-4">
                                    <label for="tipe_matkul" class="col-form-label">Tipe Matkul</label>
                                    <select name="matkul[${rowIndex3}][tipe_matkul]" class="form-control">
                                        <option value="Wajib">Wajib</option>
                                        <option value="Pilihan">Pilihan</option>
                                        <option value="Umum">Umum</option>
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label for="prodi_id" class="col-form-label">Prodi</label>
                                    <select name="matkul[${rowIndex3}][prodi_id]" class="form-control">
                                        <option value="">Pilih Prodi</option>
                                        ${dropdownOptions}
                                    </select>
                                </div>

                            </div>
                            <div class="form-row">
                                <button type="button" class="btn btn-sm btn-danger remove-row3 mt-3">
                                    <i class="fas fa-trash-alt"></i> Hapus
                                </button>
                            </div>
                            <hr>

                        </div>`;
        $('#tambahMatkul').append(newRow3);
        rowIndex3++;
    });



    // Hapus baris
    $(document).on('click', '.remove-row3', function () {
        $(this).closest('.form-rows').remove();
    });



    // untuk create matkul
    let rowIndex4 = 1; // Mulai dari indeks 1 karena baris default menggunakan indeks 0.

    // Tambah baris baru
    $('#addRow4').on('click', function () {
        let newRow4 = `
                        <tr>
                                <td>
                                    <input type="text" name="prodi[${rowIndex4}][kode]"
                                        class="form-control"
                                        placeholder="Kode">
                                </td>
                                <td>
                                    <input type="text" name="prodi[${rowIndex4}][name]"
                                        class="form-control"
                                        placeholder="Nama">

                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-danger remove-row4"><i
                                            class="fas fa-trash-alt"></i></button>
                                </td>
                            </tr>`;
        $('#tambahProdiTable4 tbody').append(newRow4);
        rowIndex4++;
    });
    // Hapus baris
    $(document).on('click', '.remove-row4', function () {
        $(this).closest('tr').remove();
    });


    $(document).on('change', '[id^=name]', function () {
        const index = this.id.replace('name', ''); // Mendapatkan index baris
        const nameValue = $(this).val();

        fetch(`/dashboard/matkuls/checkSlug?name=${nameValue}`)
            .then(response => response.json())
            .then(data => {
                $(`#slug${index}`).val(data.slug); // Menetapkan slug berdasarkan index baris
            });
    });






    // untuk file upload




});
