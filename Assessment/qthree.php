<?php
require_once __DIR__ . '/../config.php';

$pageTitle = 'Question 3';
$activeMenu = 'qthree.php';
$extraStyles = ['https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css'];

$boundsQuery = db()->query('SELECT MIN(DATE(req_dt)) AS min_date, MAX(DATE(req_dt)) AS max_date FROM assdt_service_consumption_table');
$bounds = $boundsQuery ? $boundsQuery->fetch_assoc() : ['min_date' => date('Y-m-d'), 'max_date' => date('Y-m-d')];
$defaultStart = $bounds['min_date'];
$defaultEnd = $bounds['max_date'];

include __DIR__ . '/../includes/app-header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
    <section id="main-content">
        <section class="wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <section class="panel">
                        <header class="panel-heading">
                            Service Consumption Matrix (Q3)
                        </header>
                        <div class="panel-body">
                            <p>Select any date range to view the aggregated service consumption pivoted per user and servicetype. Values represent summed transaction amounts (transamt) in INR.</p>
                            <form id="dateFilterForm" class="form-inline" style="display:flex;flex-wrap:wrap;gap:10px;align-items:flex-end;">
                                <div class="form-group">
                                    <label for="start_date">From</label>
                                    <input type="date" class="form-control" name="start_date" id="start_date" value="<?= htmlspecialchars($defaultStart); ?>" min="<?= htmlspecialchars($bounds['min_date']); ?>" max="<?= htmlspecialchars($bounds['max_date']); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="end_date">To</label>
                                    <input type="date" class="form-control" name="end_date" id="end_date" value="<?= htmlspecialchars($defaultEnd); ?>" min="<?= htmlspecialchars($bounds['min_date']); ?>" max="<?= htmlspecialchars($bounds['max_date']); ?>" required>
                                </div>
                                <button type="submit" class="btn btn-primary">Load</button>
                            </form>
                            <hr>
                            <div id="tableAlert" class="alert alert-info" style="display:none;"></div>
                            <div class="table-responsive">
                                <table id="serviceReportTable" class="display table table-striped" style="width:100%;">
                                    <thead></thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </section>
    </section>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script>
        const $form = $('#dateFilterForm');
        const $alert = $('#tableAlert');
        let dataTableInstance = null;

        function renderTable(columns, rows) {
            const $table = $('#serviceReportTable');
            const $thead = $table.find('thead').empty();
            const $headerRow = $('<tr/>');
            columns.forEach(function (title) {
                $headerRow.append($('<th/>').text(title));
            });
            $thead.append($headerRow);

            if (dataTableInstance) {
                dataTableInstance.destroy();
            }

            dataTableInstance = $table.DataTable({
                data: rows,
                columns: columns.map(function (title) { return { title: title }; }),
                paging: true,
                searching: true,
                destroy: true
            });
        }

        function loadReport(params) {
            $alert.removeClass('alert-danger alert-success').addClass('alert-info').text('Loading data...').show();
            $.ajax({
                url: '../api/service-report.php',
                data: params,
                dataType: 'json'
            }).done(function (response) {
                if (!response.success) {
                    $alert.removeClass('alert-info').addClass('alert-danger').text(response.message || 'Unable to fetch data.').show();
                    return;
                }
                const note = response.message ? response.message : 'Report updated for the selected range.';
                $alert.removeClass('alert-info').addClass('alert-success').text(note).show();
                renderTable(response.columns, response.rows);
            }).fail(function () {
                $alert.removeClass('alert-info').addClass('alert-danger').text('Request failed. Please try again.').show();
            });
        }

        $form.on('submit', function (event) {
            event.preventDefault();
            const payload = {
                start_date: $('#start_date').val(),
                end_date: $('#end_date').val()
            };
            loadReport(payload);
        });

        loadReport({
            start_date: $('#start_date').val(),
            end_date: $('#end_date').val()
        });
    </script>
<?php include __DIR__ . '/../includes/app-footer.php'; ?>

