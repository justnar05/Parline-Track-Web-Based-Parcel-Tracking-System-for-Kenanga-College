<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['cmsaid']) == 0) { header('location:logout.php'); exit(); }

$totalAll    = mysqli_fetch_assoc(mysqli_query($con,"SELECT COUNT(*) cnt FROM tblcourier"))['cnt'];
$totalNew    = mysqli_fetch_assoc(mysqli_query($con,"SELECT COUNT(*) cnt FROM tblcourier WHERE Status='' OR Status IS NULL"))['cnt'];
$totalNYP    = mysqli_fetch_assoc(mysqli_query($con,"SELECT COUNT(*) cnt FROM tblcourier WHERE Status='Delivered'"))['cnt'];
$totalPickup = mysqli_fetch_assoc(mysqli_query($con,"SELECT COUNT(*) cnt FROM tblcourier WHERE Status='Parcel Pickup'"))['cnt'];

$yearsResult = mysqli_query($con,"SELECT DISTINCT YEAR(CourierDate) as yr FROM tblcourier ORDER BY yr DESC");
$years = [];
while ($yr = mysqli_fetch_assoc($yearsResult)) $years[] = $yr['yr'];
if (empty($years)) $years = [date('Y')];
$mnames = ['January','February','March','April','May','June','July','August','September','October','November','December'];
?>
<!doctype html>
<html lang="en">
<head>
    <title>Parline Track | Statistics Report</title>
    <link rel="icon" href="assets/images/users/favicon.ico">
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="assets/js/modernizr.min.js"></script>
    <style>
        .filter-card{background:#f8f9fa;border-radius:8px;padding:20px;margin-bottom:20px;border:1px solid #dee2e6;}
        .view-tabs{display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap;}
        .view-tab{padding:8px 20px;border-radius:20px;border:1.5px solid #0A3D3D;cursor:pointer;
                  font-size:13px;font-weight:600;background:#fff;color:#0A3D3D;transition:all .2s;}
        .view-tab.active{background:#0A3D3D;color:#fff;}
        .view-tab:hover:not(.active){background:#E0F2F1;}
        .chart-container{position:relative;height:400px;}
        .summary-cards{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:20px;}
        .sum-card{flex:1;min-width:130px;border-radius:8px;padding:14px 10px;text-align:center;}
        .sum-card .num{font-size:30px;font-weight:700;line-height:1;}
        .sum-card .lbl{font-size:11px;margin-top:5px;color:#555;}
        .sec-label{font-size:12px;font-weight:700;color:#0A3D3D;margin-bottom:8px;
                   text-transform:uppercase;letter-spacing:.5px;}
        .filter-section{display:none;}
        .filter-section.active{display:block;}
    </style>
</head>
<body class="fixed-left">
<div id="wrapper">
    <?php include_once('includes/header.php'); ?>
    <?php include_once('includes/leftbar.php'); ?>
    <div class="content-page"><div class="content"><div class="container-fluid">

        <div class="row"><div class="col-xl-12"><div class="page-title-box">
            <h4 class="page-title float-left">Statistics Report</h4>
            <div class="clearfix"></div>
        </div></div></div>

        <div class="row"><div class="col-12"><div class="card-box">

            <!-- Summary Cards -->
            <div class="summary-cards">
                <div class="sum-card" style="background:#E0F2F1;border:1.5px solid #4DB8B8;">
                    <div class="num" style="color:#0A3D3D;"><?php echo $totalAll; ?></div>
                    <div class="lbl">Total Parcel</div>
                </div>
                <div class="sum-card" style="background:#FFEBEE;border:1.5px solid #ff6666;">
                    <div class="num" style="color:#B71C1C;"><?php echo $totalNew; ?></div>
                    <div class="lbl">New</div>
                </div>
                <div class="sum-card" style="background:#E3F2FD;border:1.5px solid #0D6060;">
                    <div class="num" style="color:#0A3D3D;"><?php echo $totalNYP; ?></div>
                    <div class="lbl">Not Yet Pickup</div>
                </div>
                <div class="sum-card" style="background:#FFFDE7;border:1.5px solid #C8A951;">
                    <div class="num" style="color:#827717;"><?php echo $totalPickup; ?></div>
                    <div class="lbl">Parcel Pickup</div>
                </div>
            </div>

            <!-- View By Tabs -->
            <div class="sec-label">View By</div>
            <div class="view-tabs">
                <div class="view-tab active" onclick="setView('day',this)">By Day</div>
                <div class="view-tab" onclick="setView('week',this)">By Week</div>
                <div class="view-tab" onclick="setView('month',this)">By Month</div>
                <div class="view-tab" onclick="setView('year',this)">By Year</div>
            </div>

            <!-- Filters -->
            <div class="filter-card">

                <!-- BY DAY -->
                <div id="filter-day" class="filter-section active">
                    <div class="row">
                        <div class="col-md-4">
                            <label class="sec-label">From Date</label>
                            <input type="date" id="day-from" class="form-control"
                                value="<?php echo date('Y-m-01'); ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="sec-label">To Date</label>
                            <input type="date" id="day-to" class="form-control"
                                value="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button class="btn btn-primary w-100" onclick="loadChart()">
                                Generate Chart
                            </button>
                        </div>
                    </div>
                </div>

                <!-- BY WEEK -->
                <div id="filter-week" class="filter-section">
                    <div class="row">
                        <div class="col-md-4">
                            <label class="sec-label">Month</label>
                            <select id="week-month" class="form-control">
                                <?php foreach($mnames as $mi=>$mn): ?>
                                <option value="<?php echo $mi+1; ?>"
                                    <?php echo ($mi+1)==(int)date('m')?'selected':''; ?>>
                                    <?php echo $mn; ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="sec-label">Year</label>
                            <select id="week-year" class="form-control">
                                <?php foreach($years as $y): ?>
                                <option value="<?php echo $y; ?>"
                                    <?php echo $y==date('Y')?'selected':''; ?>>
                                    <?php echo $y; ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button class="btn btn-primary w-100" onclick="loadChart()">
                                Generate Chart
                            </button>
                        </div>
                    </div>
                    <p class="mt-2 mb-0" style="font-size:11px;color:#888;">
                        Shows Week 1, Week 2, Week 3, Week 4 of the selected month.
                    </p>
                </div>

                <!-- BY MONTH -->
                <div id="filter-month" class="filter-section">
                    <div class="row">
                        <div class="col-md-3">
                            <label class="sec-label">Year</label>
                            <select id="month-year" class="form-control">
                                <?php foreach($years as $y): ?>
                                <option value="<?php echo $y; ?>"
                                    <?php echo $y==date('Y')?'selected':''; ?>>
                                    <?php echo $y; ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="sec-label">From Month</label>
                            <select id="month-from" class="form-control">
                                <?php foreach($mnames as $mi=>$mn): ?>
                                <option value="<?php echo $mi+1; ?>"
                                    <?php echo ($mi+1)==1?'selected':''; ?>>
                                    <?php echo $mn; ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="sec-label">To Month</label>
                            <select id="month-to" class="form-control">
                                <?php foreach($mnames as $mi=>$mn): ?>
                                <option value="<?php echo $mi+1; ?>"
                                    <?php echo ($mi+1)==12?'selected':''; ?>>
                                    <?php echo $mn; ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button class="btn btn-primary w-100" onclick="loadChart()">
                                Generate Chart
                            </button>
                        </div>
                    </div>
                </div>

                <!-- BY YEAR -->
                <div id="filter-year" class="filter-section">
                    <div class="row">
                        <div class="col-md-8">
                            <label class="sec-label">All Available Years</label>
                            <p style="font-size:13px;color:#555;padding-top:6px;">
                                Showing data for: <b><?php echo implode(', ', $years); ?></b>
                            </p>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button class="btn btn-primary w-100" onclick="loadChart()">
                                Generate Chart
                            </button>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Chart -->
            <div class="card mt-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 id="chartTitle" class="m-0"
                            style="color:#0A3D3D;font-weight:700;">Bar Chart</h5>
                        <span id="chartSubtitle" style="font-size:12px;color:#888;"></span>
                    </div>
                    <div class="chart-container">
                        <canvas id="statsChart"></canvas>
                    </div>
                    <div id="noDataMsg"
                        style="display:none;text-align:center;padding:40px;color:#888;font-style:italic;">
                        No data found for the selected period.
                    </div>
                </div>
            </div>

        </div></div></div>
        <?php include_once('includes/footer.php'); ?>
    </div></div></div>

    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/waves.js"></script>
    <script src="assets/js/jquery.core.js"></script>
    <script src="assets/js/jquery.app.js"></script>
    <script>
    var currentView = 'day';
    var myChart     = null;

    function setView(view, el) {
        currentView = view;
        document.querySelectorAll('.view-tab').forEach(t => t.classList.remove('active'));
        el.classList.add('active');
        document.querySelectorAll('.filter-section').forEach(f => f.classList.remove('active'));
        document.getElementById('filter-' + view).classList.add('active');
    }

    function loadChart() {
        var params = new FormData();
        params.append('view', currentView);
        params.append('type', 'All');

        if (currentView === 'day') {
            var fd = document.getElementById('day-from').value;
            var td = document.getElementById('day-to').value;
            if (!fd || !td) { alert('Please select From Date and To Date.'); return; }
            params.append('fromdate', fd);
            params.append('todate',   td);

        } else if (currentView === 'week') {
            params.append('month', document.getElementById('week-month').value);
            params.append('year',  document.getElementById('week-year').value);

        } else if (currentView === 'month') {
            params.append('year',       document.getElementById('month-year').value);
            params.append('month_from', document.getElementById('month-from').value);
            params.append('month_to',   document.getElementById('month-to').value);
        }
        // year: no extra params needed

        fetch('bwdates-graph.php', { method:'POST', body:params })
            .then(r => r.json())
            .then(data => {
                if (!data || data.error) { alert(data ? data.error : 'Error'); return; }
                renderChart(data);
            })
            .catch(() => alert('Error loading chart data.'));
    }

    function renderChart(data) {
        var ctx = document.getElementById('statsChart').getContext('2d');
        if (myChart) { myChart.destroy(); myChart = null; }

        var allEmpty = data.datasets.every(ds => ds.data.every(v => v === 0));
        document.getElementById('noDataMsg').style.display  = allEmpty ? 'block' : 'none';
        document.getElementById('statsChart').style.display = allEmpty ? 'none'  : 'block';
        if (allEmpty) return;

        var labels = { day:'Daily', week:'Weekly', month:'Monthly', year:'Yearly' };
        document.getElementById('chartTitle').textContent    = (labels[currentView] || '') + ' Parcel Statistics';
        document.getElementById('chartSubtitle').textContent = data.subtitle || '';

        myChart = new Chart(ctx, {
            type: 'bar',
            data: { labels: data.labels, datasets: data.datasets },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position:'top', labels:{ font:{ size:12 }, padding:12 } }
                },
                scales: {
                    x: { grid:{ display:false } },
                    y: { beginAtZero:true, ticks:{ stepSize:1 },
                         grid:{ color:'rgba(0,0,0,0.05)' } }
                }
            }
        });
    }

    $(document).ready(function(){
        $('.dropdown-toggle').dropdown();
        loadChart();
    });
    </script>
</div>
</body>
</html>