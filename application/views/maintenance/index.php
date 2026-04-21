<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="content-wrapper">

    <section class="content-header">
        <h1>Maintenance Report <small>Schedule &amp; send maintenance reminders</small></h1>
        <ol class="breadcrumb">
            <li><a href="<?= base_url('dashboard') ?>"><i class="fa fa-dashboard"></i> Dashboard</a></li>
            <li class="active">Maintenance Report</li>
        </ol>
    </section>

    <section class="content">

        <!-- ── Filter ───────────────────────────────────────────────────── -->
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-filter"></i> Filter by Date Range</h3>
            </div>
            <div class="box-body">
                <form id="filterForm">
                    <div class="row">
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label>Start Date <span class="text-danger">*</span></label>
                                <input type="date" id="start_date" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label>End Date <span class="text-danger">*</span></label>
                                <input type="date" id="end_date" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label>&nbsp;</label>
                                <div>
                                    <button type="submit" id="btnSearch" class="btn btn-primary">
                                        <i class="fa fa-search"></i> Search
                                    </button>
                                    <button type="button" id="btnSend" class="btn btn-success" disabled>
                                        <i class="fa fa-envelope-o"></i> Send Emails
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="alertFilter" style="display:none;margin-top:10px;"></div>
                </form>
            </div>
        </div>

        <!-- ── Results Table ─────────────────────────────────────────────── -->
        <div class="box box-default" id="tableBox" style="display:none;">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-table"></i> Results</h3>
                <div class="box-tools pull-right">
                    <span id="selCount" class="label label-primary">0 selected</span>
                </div>
            </div>
            <div class="box-body">
                <div class="table-responsive">
                    <table id="tblMaintenance" class="table table-bordered table-striped table-hover">
                        <thead>
                            <tr>
                                <th width="35"><input type="checkbox" id="chkAll" title="Select / Deselect all"></th>
                                <th>Client</th>
                                <th>Address</th>
                                <th>Maintenance</th>
                                <th>Target Date</th>
                                <th>Email Sent</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

    </section>
</div>

<footer class="main-footer">
    <strong>Maintenance Report</strong>
</footer>
</div><!-- /.wrapper -->

<!-- DataTables 2.2.1 + Bootstrap 3 integration -->
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.1/css/dataTables.bootstrap.min.css">
<script src="https://cdn.datatables.net/2.2.1/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.2.1/js/dataTables.bootstrap.min.js"></script>

<style>
    #tblMaintenance th,
    #tblMaintenance td { vertical-align: middle !important; }
</style>

<script>
$(function () {

    /* ── CSRF token (refreshed after every AJAX call) ─────────────────── */
    var csrfName = '<?= $this->security->get_csrf_token_name() ?>';
    var csrfHash = '<?= $this->security->get_csrf_hash() ?>';

    function csrf() {
        var d = {};
        d[csrfName] = csrfHash;
        return d;
    }

    function refreshCsrf(res) {
        if (res && res.csrf_hash) csrfHash = res.csrf_hash;
    }

    /* ── DataTable 2.2.1 ──────────────────────────────────────────────── */
    var table = $('#tblMaintenance').DataTable({
        data      : [],
        columns   : [
            {
                data        : null,
                orderable   : false,
                searchable  : false,
                render      : function (d, t, row) {
                    var dis = row.email_sent ? ' disabled' : '';
                    return '<input type="checkbox" class="row-chk" value="' + row.id + '"' + dis + '>';
                }
            },
            { data: 'client' },
            { data: 'address' },
            { data: 'maintenance' },
            { data: 'target_date' },
            {
                data      : 'email_sent',
                orderable : false,
                render    : function (d) {
                    return d
                        ? '<span class="label label-success">Yes</span>'
                        : '<span class="label label-warning">No</span>';
                }
            }
        ],
        order     : [[4, 'asc']],
        pageLength: 25,
        language  : {
            emptyTable: 'No records found for the selected date range.',
            zeroRecords: 'No matching records found.'
        }
    });

    /* ── Search / filter ──────────────────────────────────────────────── */
    $('#filterForm').on('submit', function (e) {
        e.preventDefault();
        loadTable();
    });

    function loadTable() {
        var start = $('#start_date').val();
        var end   = $('#end_date').val();

        hideAlert();

        if (!start || !end)  { return showAlert('danger', 'Both dates are required.'); }
        if (start > end)     { return showAlert('danger', 'Start date must be &le; end date.'); }

        setSearching(true);
        resetSelection();

        $.ajax({
            url     : '<?= base_url('Controller_Maintenance/getData') ?>',
            type    : 'POST',
            data    : $.extend(csrf(), { start_date: start, end_date: end }),
            dataType: 'json',
            success : function (res) {
                refreshCsrf(res);
                if (res.error) {
                    showAlert('danger', res.error);
                    $('#tableBox').hide();
                    return;
                }
                table.clear().rows.add(res.data).draw();
                $('#tableBox').show();
            },
            error   : function () { showAlert('danger', 'Server error. Please try again.'); },
            complete: function () { setSearching(false); }
        });
    }

    /* ── Select All ───────────────────────────────────────────────────── */
    $('#chkAll').on('change', function () {
        activeCheckboxes().prop('checked', this.checked);
        updateUI();
    });

    $('#tblMaintenance').on('change', '.row-chk', function () {
        syncChkAll();
        updateUI();
    });

    table.on('draw', function () {
        syncChkAll();
        updateUI();
    });

    /* ── Send Emails ──────────────────────────────────────────────────── */
    $('#btnSend').on('click', function () {
        var ids = selectedIds();

        if (!ids.length) {
            return alert('Select at least one record.');
        }
        if (!confirm('Send maintenance reminder emails to ' + ids.length + ' recipient(s)?')) {
            return;
        }

        setSending(true);

        var postData = $.extend(csrf(), {});
        $.each(ids, function (i, id) { postData['ids[' + i + ']'] = id; });

        $.ajax({
            url     : '<?= base_url('Controller_Maintenance/sendEmails') ?>',
            type    : 'POST',
            data    : postData,
            dataType: 'json',
            success : function (res) {
                refreshCsrf(res);

                if (res.error) {
                    return showAlert('danger', res.error);
                }

                var type = (res.failed && res.failed.length) ? 'warning' : 'success';
                var msg  = '<i class="fa fa-check"></i> <strong>Sent:</strong> ' + res.sent +
                           ' &nbsp;&nbsp; <strong>Skipped (already sent):</strong> ' + res.skipped;

                if (res.failed && res.failed.length) {
                    msg += ' &nbsp;&nbsp; <strong>Failed:</strong> ' + res.failed.length +
                           '<ul style="margin-top:6px;margin-bottom:0;">' +
                           '<li>' + res.failed.join('</li><li>') + '</li>' +
                           '</ul>';
                }

                showAlert(type, msg);
                loadTable(); // refresh table so "Email Sent" column updates
            },
            error   : function () { showAlert('danger', 'Server error while sending emails.'); },
            complete: function () { setSending(false); }
        });
    });

    /* ── Helpers ──────────────────────────────────────────────────────── */
    function activeCheckboxes() {
        return $('#tblMaintenance tbody .row-chk:not([disabled])');
    }

    function selectedIds() {
        return activeCheckboxes().filter(':checked').map(function () {
            return this.value;
        }).get();
    }

    function syncChkAll() {
        var tot = activeCheckboxes().length;
        var sel = activeCheckboxes().filter(':checked').length;
        $('#chkAll')
            .prop('checked',       tot > 0 && tot === sel)
            .prop('indeterminate', sel > 0 && sel < tot);
    }

    function updateUI() {
        var n = selectedIds().length;
        $('#selCount').text(n + ' selected');
        $('#btnSend').prop('disabled', n === 0);
    }

    function resetSelection() {
        $('#chkAll').prop('checked', false).prop('indeterminate', false);
        updateUI();
    }

    function setSearching(on) {
        $('#btnSearch')
            .prop('disabled', on)
            .html(on
                ? '<i class="fa fa-spinner fa-spin"></i> Searching...'
                : '<i class="fa fa-search"></i> Search'
            );
    }

    function setSending(on) {
        $('#btnSend')
            .prop('disabled', on)
            .html(on
                ? '<i class="fa fa-spinner fa-spin"></i> Sending...'
                : '<i class="fa fa-envelope-o"></i> Send Emails'
            );
    }

    function showAlert(type, msg) {
        $('#alertFilter')
            .removeClass('alert-success alert-danger alert-warning alert-info')
            .addClass('alert alert-' + type)
            .html(msg)
            .show();
    }

    function hideAlert() {
        $('#alertFilter').hide().html('');
    }

});
</script>

</body>
</html>
