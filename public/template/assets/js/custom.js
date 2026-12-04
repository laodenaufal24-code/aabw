/**
 *
 * You can write your JS code here, DO NOT touch the default style file
 * because it will make it harder for you to update.
 *
 */

"use strict";

/**
 * Menandai menu sidebar yang sedang aktif.
 * Membandingkan path halaman saat ini dengan path tiap link menu,
 * contoh: /index.php/akun1 cocok dengan /index.php/akun1/new.
 */
$(function () {
    const currentPath = location.pathname.replace(/\/+$/, "");

    $("ul.sidebar-menu li a").each(function () {
        const href = $(this).attr("href");

        // Lewati link kosong atau placeholder
        if (!href || href === "#") return;

        const linkPath = this.pathname.replace(/\/+$/, "");

        // Link ke root ("/") hanya aktif kalau benar-benar di root
        const isActive =
            linkPath === ""
                ? currentPath === ""
                : currentPath === linkPath || currentPath.startsWith(linkPath + "/");

        if (isActive) {
            $(this)
                .parent()
                .addClass("active")
                .parent()
                .parent("li")
                .addClass("active"); // induk menu dropdown
        }
    });
});

// pagenation
$(document).ready(function () {
    $('#table1').DataTable();
});

// Form Dinamis Transaksi (#tableLoop)
function Barisbaru() {
    var Nomor = $("#tableLoop tbody tr").length + 1;
    var Baris = '<tr>';
    Baris += '<td class="text-center">' + Nomor + '</td>';
    Baris += '<td>';
    Baris += '<input type="hidden" name="id_nilai[]" value="">';
    Baris += '<select class="form-control" name="kode_akun3[]" id="kode_akun3' + Nomor + '" required> </select>';
    Baris += '</td>';
    Baris += '<td>';
    Baris += '<input type="number" name="debit[]" class="form-control debit" placeholder="Debit..." value="0" min="0" step="any" required>';
    Baris += '</td>';
    Baris += '<td>';
    Baris += '<input type="number" name="kredit[]" class="form-control kredit" placeholder="Kredit..." value="0" min="0" step="any" required>';
    Baris += '</td>';
    Baris += '<td>';
    Baris += '<select class="form-control" name="id_status[]" id="id_status' + Nomor + '" required> </select>';
    Baris += '</td>';
    Baris += '<td class="text-center">';
    Baris += '<button type="button" class="btn btn-sm btn-warning" title="Hapus Baris" id="HapusBaris"><i class="fas fa-times"></i></button>';
    Baris += '</td>';
    Baris += '</tr>';

    $("#tableLoop tbody").append(Baris);
    $("#tableLoop tbody tr").each(function () {
        $(this).find('td:nth-child(2) input').focus();
    });

    FormSelectAkun(Nomor);
    FormSelectStatus(Nomor);
    hitungTotalTransaksi();
}

function FormSelectAkun(Nomor) {
    var output = [];
    output.push('<option value="">- Pilih Data -</option>');
    var urlAkun3 = (typeof BASE_URL !== 'undefined' ? BASE_URL : '/') + 'transaksi/akun3';
    $.getJSON(urlAkun3, function (data) {
        $.each(data, function (key, value) {
            output.push('<option value="' + value.kode_akun3 + '">' + value.kode_akun3 + ' | ' + value.nama_akun3 + '</option>');
        });
        $('#kode_akun3' + Nomor).html(output.join(''));
    });
}

function FormSelectStatus(Nomor) {
    var output = [];
    output.push('<option value="">- Pilih Data -</option>');
    var urlStatus = (typeof BASE_URL !== 'undefined' ? BASE_URL : '/') + 'transaksi/status';
    $.getJSON(urlStatus, function (data) {
        $.each(data, function (key, value) {
            output.push('<option value="' + value.id_status + '">' + value.status + '</option>');
        });
        $('#id_status' + Nomor).html(output.join(''));
    });
}

function hitungTotalTransaksi() {
    if (!$("#tableLoop").length) return;

    var totalDebit = 0;
    var totalKredit = 0;

    $('#tableLoop tbody input[name="debit[]"]').each(function () {
        var val = parseFloat($(this).val());
        if (!isNaN(val)) totalDebit += val;
    });

    $('#tableLoop tbody input[name="kredit[]"]').each(function () {
        var val = parseFloat($(this).val());
        if (!isNaN(val)) totalKredit += val;
    });

    $('#totalDebitDisplay').text('Rp ' + totalDebit.toLocaleString('id-ID'));
    $('#totalKreditDisplay').text('Rp ' + totalKredit.toLocaleString('id-ID'));

    var badge = $('#statusBalance');
    if (totalDebit === 0 && totalKredit === 0) {
        badge.attr('class', 'badge badge-secondary').text('Belum Diisi');
    } else if (Math.abs(totalDebit - totalKredit) < 0.001) {
        badge.attr('class', 'badge badge-success').text('Balance');
    } else {
        badge.attr('class', 'badge badge-danger').text('Unbalanced');
    }
}

$(document).ready(function () {
    // Hanya tambahkan baris otomatis jika berada di form tambah transaksi (tbody masih kosong)
    if ($("#tableLoop").length && $("#tableLoop tbody tr").length === 0) {
        for (var B = 1; B <= 1; B++) {
            Barisbaru();
        }
    } else if ($("#tableLoop").length) {
        hitungTotalTransaksi();
    }

    $('#BarisBaru').click(function (e) {
        e.preventDefault();
        Barisbaru();
    });

    $("#tableLoop tbody").find('input[type=text]').filter(':visible:first').focus();
});

$(document).on('click', '#HapusBaris', function (e) {
    e.preventDefault();
    var Nomor = 1;
    $(this).parent().parent().remove();
    $('#tableLoop tbody tr').each(function () {
        $(this).find('td:nth-child(1)').html(Nomor);
        Nomor++;
    });
    hitungTotalTransaksi();
});

$(document).on('input change', '#tableLoop tbody input[name="debit[]"], #tableLoop tbody input[name="kredit[]"]', function () {
    hitungTotalTransaksi();
});

$(document).on('reset', 'form', function () {
    setTimeout(hitungTotalTransaksi, 50);
});

// Fungsi hitung otomatis Jumlah Penyesuaian (jumlah = nilai / waktu)
function hitung() {
    var nilai = parseFloat($('input[name="nilai"]').val()) || 0;
    var waktu = parseFloat($('input[name="waktu"]').val()) || 0;
    var hasil = waktu > 0 ? (nilai / waktu) : 0;
    $('input[name="jumlah"]').val(hasil ? Math.round(hasil * 100) / 100 : 0);
}

$(document).on('input keyup change', 'input[name="nilai"], input[name="waktu"]', function () {
    hitung();
});
