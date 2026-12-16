$(document).ready(function () {

    // =========================================================
    // ORDER TYPE
    // =========================================================

    function resetDetailSections() {

        $('#dtf-detail').hide();
        $('#kaos-polos-detail').hide();
        $('#full-order-detail').hide();
        $('#kaos-anak-detail').hide();
        $('#jogger-detail').hide();
    }


    $('select[name="order_type"]').on('change', function () {

        var orderType = $(this).val();

        resetDetailSections();

        if (orderType === 'dtf') {
            $('#dtf-detail').show();
        }

        if (orderType === 'kaos_polos') {
            $('#kaos-polos-detail').show();
        }

        if (orderType === 'full_order') {
            $('#full-order-detail').show();
        }

        if (orderType === 'kaos_anak') {
            $('#kaos-anak-detail').show();
        }

        if (orderType === 'jogger') {
            $('#jogger-detail').show();
        }

    });


    // =========================================================
    // DTF INDEX
    // =========================================================

    var dtfIndex = 1;


    // =========================================================
    // HITUNG TOTAL CETAK
    // =========================================================

    function hitungTotalCetak(row) {

        var layoutValue = row.find('.dtf-layout').val() || '';

        layoutValue = layoutValue.replace(',', '.');

        var layout = parseFloat(layoutValue) || 0;

        var jumlah = parseInt(
            row.find('.dtf-jumlah').val()
        ) || 0;

        var total = layout * jumlah;

        row.find('.dtf-total').val(
            total
                .toFixed(2)
                .replace('.', ',')
        );
    }


    // =========================================================
    // EVENT HITUNG TOTAL CETAK
    // =========================================================

    $(document).on(
        'input',
        '.dtf-layout, .dtf-jumlah',
        function () {

            var row = $(this).closest('.dtf-row');

            hitungTotalCetak(row);
        }
    );


    // =========================================================
    // TAMBAH CETAKAN DTF
    // =========================================================

    $('#btn-tambah-dtf').on('click', function () {

        dtfIndex++;

        var html = '';

        html += '<div class="dtf-row border rounded p-3 mb-3"';
        html += ' data-dtf-index="' + dtfIndex + '"';
        html += ' data-jasa-index="0">';


        // =====================================================
        // HEADER DETAIL
        // =====================================================

        html += '    <div class="d-flex justify-content-between align-items-center mb-3">';

        html += '        <strong style="font-size: 14px;">';
        html += '            Cetakan ' + dtfIndex;
        html += '        </strong>';

        html += '        <button';
        html += '            type="button"';
        html += '            class="btn btn-sm btn-outline-danger btn-hapus-dtf"';
        html += '        >';
        html += '            Hapus';
        html += '        </button>';

        html += '    </div>';


        // =====================================================
        // DATA CETAKAN
        // =====================================================

        html += '    <div class="row g-3">';


        // =====================================================
        // NAMA CETAKAN
        // =====================================================

        html += '        <div class="col-md-4">';

        html += '            <label class="form-label">';
        html += '                Nama Cetakan';
        html += '            </label>';

        html += '            <input';
        html += '                type="text"';
        html += '                name="dtf_nama_cetakan[]"';
        html += '                class="form-control dtf-nama"';
        html += '                placeholder="Contoh: Logo Depan"';
        html += '            >';

        html += '        </div>';


        // =====================================================
        // LAYOUT
        // =====================================================

        html += '        <div class="col-md-2">';

        html += '            <label class="form-label">';
        html += '                Layout (Meter)';
        html += '            </label>';

        html += '            <input';
        html += '                type="text"';
        html += '                name="dtf_layout[]"';
        html += '                class="form-control dtf-layout"';
        html += '                placeholder="0,00"';
        html += '                inputmode="decimal"';
        html += '            >';

        html += '        </div>';


        // =====================================================
        // JUMLAH CETAK
        // =====================================================

        html += '        <div class="col-md-2">';

        html += '            <label class="form-label">';
        html += '                Jumlah Cetak';
        html += '            </label>';

        html += '            <input';
        html += '                type="number"';
        html += '                name="dtf_jumlah_cetak[]"';
        html += '                class="form-control dtf-jumlah"';
        html += '                placeholder="0"';
        html += '                min="1"';
        html += '            >';

        html += '        </div>';


        // =====================================================
        // TOTAL CETAK
        // =====================================================

        html += '        <div class="col-md-2">';

        html += '            <label class="form-label">';
        html += '                Total Cetak (Meter)';
        html += '            </label>';

        html += '            <input';
        html += '                type="text"';
        html += '                name="dtf_total_cetak[]"';
        html += '                class="form-control dtf-total"';
        html += '                value="0"';
        html += '                readonly';
        html += '            >';

        html += '        </div>';


        // =====================================================
        // STATUS
        // =====================================================

        html += '        <div class="col-md-2">';

        html += '            <label class="form-label">';
        html += '                Status Cetakan';
        html += '            </label>';

        html += '            <select';
        html += '                name="dtf_status_cetakan[]"';
        html += '                class="form-select"';
        html += '            >';

        html += '                <option value="normal">';
        html += '                    Normal';
        html += '                </option>';

        html += '                <option value="urgent">';
        html += '                    Urgent';
        html += '                </option>';

        html += '            </select>';

        html += '        </div>';

        html += '    </div>';

                // =====================================================
        // PREVIEW SCREENSHOT
        // =====================================================

        html += '    <div class="mt-3">';

        html += '        <label class="form-label">';
        html += '            Preview Screenshot';
        html += '        </label>';

        html += '        <div';
        html += '            class="dtf-preview-paste border rounded p-3 text-center"';
        html += '            tabindex="0"';
        html += '            style="min-height: 120px; cursor: pointer;"';
        html += '        >';

        html += '            <div class="text-muted dtf-preview-placeholder">';
        html += '                Paste screenshot di sini dengan ';
        html += '                <strong>Ctrl + V</strong>';
        html += '            </div>';

        html += '            <img';
        html += '                src=""';
        html += '                class="dtf-preview-image img-fluid d-none"';
        html += '                style="max-height: 300px;"';
        html += '                alt="Preview cetakan"';
        html += '            >';

        html += '        </div>';

        html += '    </div>';


        // =====================================================
        // JASA
        // =====================================================

        html += '    <div class="mt-4 pt-3 border-top">';

        html += '        <div class="d-flex justify-content-between align-items-center mb-2">';

        html += '            <div>';

        html += '                <strong style="font-size: 13px;">';
        html += '                    Tambahan Biaya Jasa';
        html += '                </strong>';

        html += '                <div class="text-muted" style="font-size: 12px;">';
        html += '                    Biaya tambahan berdasarkan pekerjaan file.';
        html += '                </div>';

        html += '            </div>';

        html += '            <button';
        html += '                type="button"';
        html += '                class="btn btn-sm btn-outline-primary btn-tambah-jasa"';
        html += '            >';
        html += '                + Tambah Jasa';
        html += '            </button>';

        html += '        </div>';


        // =====================================================
        // TABLE JASA
        // =====================================================

        html += '        <div class="table-responsive">';

        html += '            <table class="table table-bordered align-middle mb-0">';

        html += '                <thead>';

        html += '                    <tr>';

        html += '                        <th>Jasa</th>';
        html += '                        <th style="width: 18%;">Jumlah</th>';
        html += '                        <th style="width: 20%;">Harga Jasa</th>';
        html += '                        <th style="width: 20%;">Total</th>';
        html += '                        <th style="width: 80px;">Aksi</th>';

        html += '                    </tr>';

        html += '                </thead>';

        html += '                <tbody class="dtf-jasa-list">';
        html += '                </tbody>';

        html += '            </table>';

        html += '        </div>';

        html += '    </div>';

        html += '</div>';


        $('#dtf-detail-list').append(html);
    });

    // =====================================================
// PASTE PREVIEW SCREENSHOT - CREATE ORDER
// =====================================================

document.addEventListener('paste', function (event) {

    const items = event.clipboardData.items;

    for (let i = 0; i < items.length; i++) {

        const item = items[i];

        if (!item.type.startsWith('image/')) {
            continue;
        }

        const blob = item.getAsFile();

        if (!blob) {
            continue;
        }

        const activeElement = document.activeElement;

        const row = activeElement.closest('.dtf-row');

        if (!row) {
            return;
        }

        const previewBox =
            row.querySelector('.dtf-preview-paste');

        const previewImage =
            row.querySelector('.dtf-preview-image');

        const placeholder =
            row.querySelector('.dtf-preview-placeholder');

        if (!previewBox || !previewImage) {
            return;
        }

        const imageUrl =
            URL.createObjectURL(blob);

        previewImage.src = imageUrl;

        previewImage.classList.remove('d-none');

        if (placeholder) {
            placeholder.classList.add('d-none');
        }

        previewBox._previewBlob = blob;
        const reader = new FileReader();

reader.onload = function (e) {
    let hiddenInput = row.querySelector('.dtf-preview-data');

    if (!hiddenInput) {
        hiddenInput = document.createElement('input');
        hiddenInput.type = 'hidden';
        hiddenInput.name = 'dtf_preview_image[]';
        hiddenInput.classList.add('dtf-preview-data');
        row.appendChild(hiddenInput);
    }

    hiddenInput.value = e.target.result;
};

reader.readAsDataURL(blob);

        event.preventDefault();

        break;
    }
});

    // =========================================================
    // HAPUS CETAKAN
    // =========================================================
$(document).on(
    'click',
    '.btn-hapus-dtf',
    function () {

        $(this)
            .closest('.dtf-row')
            .remove();

        refreshDtfNumber();
    }
);


    // =========================================================
    // REFRESH NOMOR CETAKAN + NAME JASA
    // =========================================================

    function refreshDtfNumber() {

        $('#dtf-detail-list .dtf-row').each(function (index) {

            var newIndex = index + 1;

            var row = $(this);

            row.attr('data-dtf-index', newIndex);

            row.find('strong')
                .first()
                .text('Cetakan ' + newIndex);


            // -------------------------------------------------
            // UPDATE NAME JASA
            // -------------------------------------------------

            row.find('.dtf-jasa-row').each(function (jasaIndex) {

                var jasaRow = $(this);

                jasaRow
                    .find('.jasa-select')
                    .attr(
                        'name',
                        'dtf_jasa[' +
                        newIndex +
                        '][' +
                        jasaIndex +
                        '][master_jasa_id]'
                    );

                jasaRow
                    .find('.jasa-jumlah')
                    .attr(
                        'name',
                        'dtf_jasa[' +
                        newIndex +
                        '][' +
                        jasaIndex +
                        '][jumlah]'
                    );

                jasaRow
                    .find('.jasa-harga')
                    .attr(
                        'name',
                        'dtf_jasa[' +
                        newIndex +
                        '][' +
                        jasaIndex +
                        '][harga]'
                    );

                jasaRow
                    .find('.jasa-total')
                    .attr(
                        'name',
                        'dtf_jasa[' +
                        newIndex +
                        '][' +
                        jasaIndex +
                        '][total]'
                    );
            });


            // -------------------------------------------------
            // SET COUNTER JASA
            // -------------------------------------------------

            row.attr(
                'data-jasa-index',
                row.find('.dtf-jasa-row').length
            );

        });


        // -----------------------------------------------------
        // SYNC DTF INDEX GLOBAL
        // -----------------------------------------------------

        dtfIndex =
            $('#dtf-detail-list .dtf-row').length;

    }


    // =========================================================
    // TAMBAH JASA
    // =========================================================

    $(document).on(
        'click',
        '.btn-tambah-jasa',
        function () {

            var row =
                $(this).closest('.dtf-row');

            var jasaList =
                row.find('.dtf-jasa-list');

            var dtfIndex =
                parseInt(
                    row.attr('data-dtf-index'),
                    10
                ) || 1;

            var jasaIndex =
                parseInt(
                    row.attr('data-jasa-index'),
                    10
                ) || 0;


            // -------------------------------------------------
            // INDEX JASA BERIKUTNYA
            // -------------------------------------------------

            row.attr(
                'data-jasa-index',
                jasaIndex + 1
            );


            var html = '';


            // =================================================
            // ROW JASA
            // =================================================

            html += '<tr class="dtf-jasa-row">';


            // =================================================
            // SELECT JASA
            // =================================================

            html += '    <td>';

            html += '        <select';
            html += '            name="dtf_jasa[' +
                dtfIndex +
                '][' +
                jasaIndex +
                '][master_jasa_id]"';

            html += '            class="form-select jasa-select"';
            html += '        >';

            html += '            <option value="">';
            html += '                -- Pilih Jasa --';
            html += '            </option>';


            if (
                typeof window.masterJasa !== 'undefined' &&
                Array.isArray(window.masterJasa)
            ) {

                window.masterJasa.forEach(function (jasa) {

                    var jasaId =
                        jasa.id || '';

                    var jasaNama =
                        jasa.nama ||
                        jasa.nama_jasa ||
                        '';

                    var jasaHarga =
                        jasa.harga ||
                        jasa.harga_jasa ||
                        0;


                    html += '            <option';
                    html += '                value="' +
                        jasaId +
                        '"';

                    html += '                data-harga="' +
                        jasaHarga +
                        '"';

                    html += '            >';

                    html += '                ' +
                        jasaNama;

                    html += '            </option>';
                });
            }


            html += '        </select>';

            html += '    </td>';


            // =================================================
            // JUMLAH
            // =================================================

            html += '    <td>';

            html += '        <input';
            html += '            type="number"';
            html += '            name="dtf_jasa[' +
                dtfIndex +
                '][' +
                jasaIndex +
                '][jumlah]"';

            html += '            class="form-control jasa-jumlah"';
            html += '            value="1"';
            html += '            min="1"';
            html += '        >';

            html += '    </td>';


            // =================================================
            // HARGA
            // =================================================

            html += '    <td>';

            html += '        <input';
            html += '            type="number"';
            html += '            name="dtf_jasa[' +
                dtfIndex +
                '][' +
                jasaIndex +
                '][harga]"';

            html += '            class="form-control jasa-harga"';
            html += '            value="0"';
            html += '            readonly';
            html += '        >';

            html += '    </td>';


            // =================================================
            // TOTAL
            // =================================================

            html += '    <td>';

            html += '        <input';
            html += '            type="number"';
            html += '            name="dtf_jasa[' +
                dtfIndex +
                '][' +
                jasaIndex +
                '][total]"';

            html += '            class="form-control jasa-total"';
            html += '            value="0"';
            html += '            readonly';
            html += '        >';

            html += '    </td>';


            // =================================================
            // AKSI
            // =================================================

            html += '    <td class="text-center">';

            html += '        <button';
            html += '            type="button"';
            html += '            class="btn btn-sm btn-outline-danger btn-hapus-jasa"';
            html += '        >';

            html += '            Hapus';

            html += '        </button>';

            html += '    </td>';

            html += '</tr>';


            jasaList.append(html);
        }
    );


    // =========================================================
    // PILIH JASA
    // =========================================================

    $(document).on(
        'change',
        '.jasa-select',
        function () {

            var select = $(this);

            var selectedOption =
                select.find('option:selected');

            var harga =
                parseFloat(
                    selectedOption.data('harga')
                ) || 0;

            var row =
                select.closest('.dtf-jasa-row');

            row.find('.jasa-harga')
                .val(harga);

            hitungTotalJasa(row);
        }
    );


    // =========================================================
    // JUMLAH JASA
    // =========================================================

    $(document).on(
        'input',
        '.jasa-jumlah',
        function () {

            var row =
                $(this).closest('.dtf-jasa-row');

            hitungTotalJasa(row);
        }
    );


    // =========================================================
    // HITUNG TOTAL JASA
    // =========================================================

    function hitungTotalJasa(row) {

        var harga =
            parseFloat(
                row.find('.jasa-harga').val()
            ) || 0;

        var jumlah =
            parseInt(
                row.find('.jasa-jumlah').val()
            ) || 0;

        var total =
            harga * jumlah;

        row.find('.jasa-total')
            .val(total);
    }


    // =========================================================
    // HAPUS JASA
    // =========================================================

    $(document).on(
        'click',
        '.btn-hapus-jasa',
        function () {

            var row =
                $(this).closest('.dtf-row');

            $(this)
                .closest('.dtf-jasa-row')
                .remove();


            // -------------------------------------------------
            // RAPATKAN INDEX JASA
            // -------------------------------------------------

            var dtfIndex =
                parseInt(
                    row.attr('data-dtf-index'),
                    10
                ) || 1;

            var jasaRows =
                row.find('.dtf-jasa-row');


            jasaRows.each(function (jasaIndex) {

                var jasaRow = $(this);

                jasaRow
                    .find('.jasa-select')
                    .attr(
                        'name',
                        'dtf_jasa[' +
                        dtfIndex +
                        '][' +
                        jasaIndex +
                        '][master_jasa_id]'
                    );

                jasaRow
                    .find('.jasa-jumlah')
                    .attr(
                        'name',
                        'dtf_jasa[' +
                        dtfIndex +
                        '][' +
                        jasaIndex +
                        '][jumlah]'
                    );

                jasaRow
                    .find('.jasa-harga')
                    .attr(
                        'name',
                        'dtf_jasa[' +
                        dtfIndex +
                        '][' +
                        jasaIndex +
                        '][harga]'
                    );

                jasaRow
                    .find('.jasa-total')
                    .attr(
                        'name',
                        'dtf_jasa[' +
                        dtfIndex +
                        '][' +
                        jasaIndex +
                        '][total]'
                    );
            });


            row.attr(
                'data-jasa-index',
                jasaRows.length
            );
        }
    );

    // =========================================================
    // UPDATE STATUS PRODUKSI
    // =========================================================

    $(document).on(
        'click',
        '.btn-status-produksi',
        function () {

            var button = $(this);

            var orderId =
                button.data('order-id');

            var detailId =
                button.data('detail-id');

            var nextStatus =
                button.data('next-status');

            if (!orderId || !nextStatus) {
                return;
            }

            $.ajax({
    url: baseUrl + 'order/production-status/update',
    type: 'POST',
    dataType: 'json',
    data: {
        order_id: orderId,
        detail_id: detailId || '',
        status_produksi: nextStatus,
        csrf_test_name: $('input[name="csrf_test_name"]').val()
    },

    success: function (response) {

        if (!response.success) {

            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: response.message || 'Status gagal diperbarui.'
            });

            return;
        }

        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: response.message || 'Status produksi berhasil diperbarui.',
            timer: 1200,
            showConfirmButton: false
        }).then(function () {

            location.reload();

        });
    },

    error: function (xhr) {

        console.log(xhr.responseText);

        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Terjadi kesalahan saat memperbarui status produksi.'
        });
    }
});
        }
    );
    // =========================================================
    // FORM SUBMIT
    // =========================================================

    $('#order-form').on(
        'submit',
        function (e) {

            var orderType =
                $('select[name="order_type"]').val();


            // -------------------------------------------------
            // JENIS ORDER
            // -------------------------------------------------

            if (!orderType) {

                e.preventDefault();

                Swal.fire({
                    icon: 'warning',
                    title: 'Jenis Order Belum Dipilih',
                    text: 'Silakan pilih jenis order terlebih dahulu.'
                });

                return;
            }


            // -------------------------------------------------
            // DTF
            // -------------------------------------------------

       
        }
    );


    // =========================================================
    // INITIAL STATE
    // =========================================================

    resetDetailSections();

});