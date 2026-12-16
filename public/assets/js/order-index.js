$(document).ready(function () {

    let dtfIndex = 0;

    /*
     * ==========================================
     * MODAL DETAIL DTF
     * ==========================================
     */

    const dtfModalElement = document.getElementById('dtfDetailModal');

    let dtfModal = null;

    if (dtfModalElement) {
        dtfModal = new bootstrap.Modal(dtfModalElement);
    }


    /*
     * ==========================================
     * FORMAT ANGKA
     * ==========================================
     */

    function parseDecimal(value) {

        value = String(value || '')
            .trim()
            .replace(',', '.');

        const number = parseFloat(value);

        return isNaN(number) ? 0 : number;
    }


    function formatDecimal(value) {

        if (!value || value === 0) {
            return '0';
        }

        return Number(value)
            .toFixed(2)
            .replace(/\.00$/, '')
            .replace('.', ',');
    }


    /*
     * ==========================================
     * HITUNG TOTAL CETAK
     * ==========================================
     */

    function hitungTotalCetak(row) {

        const layout = parseDecimal(
            row.find('.dtf-layout').val()
        );

        const jumlah = parseInt(
            row.find('.dtf-jumlah').val()
        ) || 0;

        const total = layout * jumlah;

        row.find('.dtf-total').val(
            formatDecimal(total)
        );
    }


    /*
     * ==========================================
     * RENUMBER CETAKAN
     * ==========================================
     */

    function renumberDtf() {

        $('#dtfDetailsContainer .dtf-detail-row')
            .each(function (index) {

                const row = $(this);

                row.attr('data-index', index);

                row.find('.dtf-number')
                    .text(index + 1);

                row.find('.dtf-nama')
                    .attr(
                        'name',
                        `details[${index}][nama_cetakan]`
                    );

                row.find('.dtf-layout')
                    .attr(
                        'name',
                        `details[${index}][layout]`
                    );

                row.find('.dtf-jumlah')
                    .attr(
                        'name',
                        `details[${index}][jumlah_cetak]`
                    );

                row.find('.dtf-total')
                    .attr(
                        'name',
                        `details[${index}][total_cetak]`
                    );

                row.find('.dtf-status')
                    .attr(
                        'name',
                        `details[${index}][status_cetakan]`
                    );

                row.find('.dtf-catatan')
                    .attr(
                        'name',
                        `details[${index}][catatan]`
                    );

                row.find('.dtf-jasa-row')
                    .each(function (jasaIndex) {

                        const jasaRow = $(this);

                        jasaRow.find('.jasa-id')
                            .attr(
                                'name',
                                `details[${index}][jasa][${jasaIndex}][master_jasa_id]`
                            );

                        jasaRow.find('.jasa-jumlah')
                            .attr(
                                'name',
                                `details[${index}][jasa][${jasaIndex}][jumlah]`
                            );

                        jasaRow.find('.jasa-harga')
                            .attr(
                                'name',
                                `details[${index}][jasa][${jasaIndex}][harga]`
                            );

                        jasaRow.find('.jasa-total')
                            .attr(
                                'name',
                                `details[${index}][jasa][${jasaIndex}][total]`
                            );
                    });
            });
    }


    /*
     * ==========================================
     * TEMPLATE CETAKAN
     * ==========================================
     */

    function createDtfDetail() {

        const index = dtfIndex++;

        return $(`
            <div
                class="card mb-4 dtf-detail-row"
                data-index="${index}"
            >

                <div class="card-header d-flex justify-content-between align-items-center">

                    <strong>
                        CETAKAN
                        <span class="dtf-number">${index + 1}</span>
                    </strong>

                    <button
                        type="button"
                        class="btn btn-sm btn-outline-danger btn-delete-dtf"
                    >
                        Hapus
                    </button>

                </div>

                <div class="card-body">

                    <!-- Nama Cetakan -->
                    <div class="mb-3">

                        <label class="form-label">
                            Nama Cetakan
                        </label>

                        <input
                            type="text"
                            class="form-control dtf-nama"
                            name="details[${index}][nama_cetakan]"
                            autocomplete="off"
                        >

                    </div>


                    <!-- Layout / Jumlah / Total -->
                    <div class="row">

                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                Layout (Meter)
                            </label>

                            <input
                                type="text"
                                class="form-control dtf-layout"
                                name="details[${index}][layout]"
                                inputmode="decimal"
                                placeholder="0,00"
                            >

                        </div>


                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                Jumlah Cetak
                            </label>

                            <input
                                type="number"
                                class="form-control dtf-jumlah"
                                name="details[${index}][jumlah_cetak]"
                                min="1"
                            >

                        </div>


                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                Total Cetak
                            </label>

                            <input
                                type="text"
                                class="form-control dtf-total"
                                name="details[${index}][total_cetak]"
                                readonly
                            >

                        </div>

                    </div>


                    <!-- Status -->
                    <div class="mb-3">

                        <label class="form-label">
                            Status Cetakan
                        </label>

                        <select
                            class="form-select dtf-status"
                            name="details[${index}][status_cetakan]"
                        >
                            <option value="normal">
                                Normal
                            </option>

                            <option value="urgent">
                                Urgent
                            </option>
                        </select>

                    </div>


                    <!-- Catatan Detail -->
                    <div class="mb-4">

                        <label class="form-label">
                            Catatan Cetakan
                        </label>

                        <textarea
                            class="form-control dtf-catatan"
                            name="details[${index}][catatan]"
                            rows="2"
                        ></textarea>

                    </div>


                    <hr>


                    <!-- JASA -->
                    <div>

                        <div class="d-flex justify-content-between align-items-center mb-2">

                            <strong>
                                Tambahan Biaya Jasa
                            </strong>

                            <button
                                type="button"
                                class="btn btn-sm btn-outline-primary btn-add-jasa"
                            >
                                + Tambah Jasa
                            </button>

                        </div>


                        <div class="jasa-container"></div>

                    </div>

                </div>

            </div>
        `);
    }


    /*
     * ==========================================
     * TEMPLATE JASA
     * ==========================================
     */

    function createJasaRow() {

    let options = `
        <option value="">
            Pilih Jasa
        </option>
    `;

    if (Array.isArray(window.masterJasa)) {

        window.masterJasa.forEach(function (jasa) {

            options += `
                <option
                    value="${jasa.id}"
                    data-harga="${jasa.harga}"
                >
                    ${jasa.nama_jasa}
                </option>
            `;
        });
    }

    return $(`
        <div class="row g-2 mb-2 dtf-jasa-row">

            <div class="col-md-4">

                <select
                    class="form-select jasa-id"
                >
                    ${options}
                </select>

            </div>

            <div class="col-md-2">

                <input
                    type="number"
                    class="form-control jasa-jumlah"
                    min="1"
                    value="1"
                    placeholder="Jumlah"
                >

            </div>

            <div class="col-md-2">

                <input
                    type="text"
                    class="form-control jasa-harga"
                    readonly
                    placeholder="Harga"
                >

            </div>

            <div class="col-md-3">

                <input
                    type="text"
                    class="form-control jasa-total"
                    readonly
                    placeholder="Total"
                >

            </div>

            <div class="col-md-1">

                <button
                    type="button"
                    class="btn btn-outline-danger btn-delete-jasa"
                >
                    ×
                </button>

            </div>

        </div>
    `);
}


    /*
     * ==========================================
     * TAMBAH CETAKAN
     * ==========================================
     */

    $('#btnAddDtfDetail').on('click', function () {

        const row = createDtfDetail();

        $('#dtfDetailsContainer').append(row);

        renumberDtf();
    });


    /*
     * ==========================================
     * HAPUS CETAKAN
     * ==========================================
     */

    $(document).on(
        'click',
        '.btn-delete-dtf',
        function () {

            const rows =
                $('#dtfDetailsContainer .dtf-detail-row');

            if (rows.length <= 1) {

                Swal.fire({
                    icon: 'warning',
                    title: 'Tidak bisa dihapus',
                    text: 'Minimal harus ada 1 cetakan.'
                });

                return;
            }

            $(this)
                .closest('.dtf-detail-row')
                .remove();

            renumberDtf();
        }
    );


    /*
     * ==========================================
     * HITUNG OTOMATIS
     * ==========================================
     */

    $(document).on(
        'input',
        '.dtf-layout, .dtf-jumlah',
        function () {

            const row =
                $(this).closest('.dtf-detail-row');

            hitungTotalCetak(row);
        }
    );


    /*
     * ==========================================
     * BUKA MODAL
     * ==========================================
     */

    $(document).on(
        'click',
        '.btn-open-dtf-detail',
        function () {

            const orderId =
                $(this).data('order-id');

            const catatan =
                $(this).data('catatan') || '';

            $('#dtfOrderId')
                .val(orderId);

            $('#dtfOrderCatatan')
                .val(catatan);

            $('#dtfDetailsContainer')
                .empty();

            dtfIndex = 0;

            const firstRow =
                createDtfDetail();

            $('#dtfDetailsContainer')
                .append(firstRow);

            renumberDtf();

            if (dtfModal) {
                dtfModal.show();
            }
        }
    );


    /*
     * ==========================================
     * SIMPAN MULTI DETAIL
     * ==========================================
     */

    $('#btnSaveDtfDetails').on('click', function () {

        const button = $(this);

        const orderId =
            $('#dtfOrderId').val();

        const rows =
            $('#dtfDetailsContainer .dtf-detail-row');

        if (!orderId) {

            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Order ID tidak ditemukan.'
            });

            return;
        }

        if (rows.length === 0) {

            Swal.fire({
                icon: 'warning',
                title: 'Detail kosong',
                text: 'Minimal harus ada 1 cetakan.'
            });

            return;
        }


        /*
         * Validasi frontend
         */

        let valid = true;
        let errorMessage = '';

        rows.each(function (index) {

            const row = $(this);

            const nama =
                $.trim(
                    row.find('.dtf-nama').val()
                );

            const layout =
                parseDecimal(
                    row.find('.dtf-layout').val()
                );

            const jumlah =
                parseInt(
                    row.find('.dtf-jumlah').val()
                ) || 0;

            if (!nama) {

                valid = false;

                errorMessage =
                    `Nama Cetakan ${index + 1} wajib diisi.`;

                return false;
            }

            if (layout <= 0) {

                valid = false;

                errorMessage =
                    `Layout Cetakan ${index + 1} harus lebih dari 0.`;

                return false;
            }

            if (jumlah <= 0) {

                valid = false;

                errorMessage =
                    `Jumlah Cetak ${index + 1} harus lebih dari 0.`;

                return false;
            }
        });


        if (!valid) {

            Swal.fire({
                icon: 'warning',
                title: 'Data belum lengkap',
                text: errorMessage
            });

            return;
        }


        renumberDtf();


        const formData = new FormData();

        formData.append(
            'order_id',
            orderId
        );


        /*
         * Ambil seluruh detail
         */

        rows.each(function (index) {

            const row = $(this);

            formData.append(
                `details[${index}][nama_cetakan]`,
                row.find('.dtf-nama').val()
            );

            formData.append(
                `details[${index}][layout]`,
                row.find('.dtf-layout').val()
            );

            formData.append(
                `details[${index}][jumlah_cetak]`,
                row.find('.dtf-jumlah').val()
            );

            formData.append(
                `details[${index}][status_cetakan]`,
                row.find('.dtf-status').val()
            );

            formData.append(
                `details[${index}][catatan]`,
                row.find('.dtf-catatan').val()
            );


            /*
             * Jasa
             */

            row.find('.dtf-jasa-row')
                .each(function (jasaIndex) {

                    const jasaRow = $(this);

                    formData.append(
                        `details[${index}][jasa][${jasaIndex}][master_jasa_id]`,
                        jasaRow.find('.jasa-id').val()
                    );

                    formData.append(
                        `details[${index}][jasa][${jasaIndex}][jumlah]`,
                        jasaRow.find('.jasa-jumlah').val()
                    );
                });
        });


        button
            .prop('disabled', true)
            .text('Menyimpan...');


        $.ajax({

            url:
                app.baseURL +
                'order/dtf-details/save',

            method: 'POST',

            data: formData,

            processData: false,

            contentType: false,

            dataType: 'json',

            success: function (response) {

                if (response.success) {

                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: response.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(function () {

                        window.location.reload();

                    });

                    return;
                }


                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text:
                        response.message ||
                        'Gagal menyimpan detail DTF.'
                });
            },

            error: function (xhr) {

                console.error(xhr);

                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Terjadi kesalahan saat menyimpan data.'
                });
            },

            complete: function () {

                button
                    .prop('disabled', false)
                    .text('Simpan & PDF READY');
            }

        });

    });
    $(document).on(
    'click',
    '.btn-add-jasa',
    function () {

        const detailRow =
            $(this).closest('.dtf-detail-row');

        const jasaContainer =
            detailRow.find('.jasa-container');

        const jasaRow =
            createJasaRow();

        jasaContainer.append(jasaRow);

        renumberDtf();
    }
);
function formatRupiah(value) {

    value = parseFloat(value) || 0;

    return new Intl.NumberFormat('id-ID').format(value);
}


function hitungTotalJasa(jasaRow) {

    const select =
        jasaRow.find('.jasa-id');

    const jumlah =
        parseInt(
            jasaRow.find('.jasa-jumlah').val()
        ) || 0;

    const harga =
        parseFloat(
            select.find(':selected').data('harga')
        ) || 0;

    const total = harga * jumlah;

    jasaRow.find('.jasa-harga')
        .val(formatRupiah(harga));

    jasaRow.find('.jasa-total')
        .val(formatRupiah(total));
}
$(document).on(
    'change',
    '.jasa-id',
    function () {

        const jasaRow =
            $(this).closest('.dtf-jasa-row');

        hitungTotalJasa(jasaRow);
    }
);


$(document).on(
    'input',
    '.jasa-jumlah',
    function () {

        const jasaRow =
            $(this).closest('.dtf-jasa-row');

        hitungTotalJasa(jasaRow);
    }
);
$(document).on(
    'click',
    '.btn-delete-jasa',
    function () {

        $(this)
            .closest('.dtf-jasa-row')
            .remove();

        renumberDtf();
    }
);

});