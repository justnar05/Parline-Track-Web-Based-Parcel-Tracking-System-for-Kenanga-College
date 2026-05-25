<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['cmsaid']) == 0) {
    echo json_encode(['error'=>'Unauthorized']); exit();
}
header('Content-Type: application/json');

$view = $_POST['view'] ?? 'day';
$type = $_POST['type'] ?? 'All'; // always All now

// ── Colours per status type ────────────────────────────────────────────────────
$colours = [
    'Total'     => ['bg'=>'rgba(13,96,96,0.75)',   'border'=>'rgba(13,96,96,1)'],
    'New'       => ['bg'=>'rgba(255,102,102,0.75)', 'border'=>'rgba(255,102,102,1)'],
    'Delivered' => ['bg'=>'rgba(13,96,96,0.45)',    'border'=>'rgba(77,184,184,1)'],
    'Pickup'    => ['bg'=>'rgba(200,169,81,0.75)',  'border'=>'rgba(200,169,81,1)'],
];
$typeLabels = [
    'Total'     => 'Total Parcel',
    'New'       => 'New Parcel',
    'Delivered' => 'Not Yet Pickup',
    'Pickup'    => 'Parcel Pickup',
];

function statusCond($t) {
    if ($t === 'New')      return "AND (Status='' OR Status IS NULL)";
    if ($t === 'Delivered') return "AND Status='Delivered'";
    if ($t === 'Pickup')   return "AND Status='Parcel Pickup'";
    return '';
}

function makeDatasets($labels_keys, $queryFn, $colours, $typeLabels) {
    $datasets = [];
    foreach (['New','Delivered','Pickup'] as $t) {
        $values = [];
        foreach ($labels_keys as $key) {
            $values[] = $queryFn($t, $key);
        }
        $datasets[] = [
            'label'           => $typeLabels[$t],
            'data'            => $values,
            'backgroundColor' => $colours[$t]['bg'],
            'borderColor'     => $colours[$t]['border'],
            'borderWidth'     => 1.5,
            'borderRadius'    => 3,
        ];
    }
    return $datasets;
}

// ── BY DAY ─────────────────────────────────────────────────────────────────────
if ($view === 'day') {
    $fromdate = mysqli_real_escape_string($con, $_POST['fromdate'] ?? date('Y-m-01'));
    $todate   = mysqli_real_escape_string($con, $_POST['todate']   ?? date('Y-m-d'));

    $begin = new DateTime($fromdate);
    $end   = new DateTime($todate);
    $end->modify('+1 day');
    $range = new DatePeriod($begin, new DateInterval('P1D'), $end);

    $dates  = [];
    $labels = [];
    foreach ($range as $dt) {
        $dates[]  = $dt->format('Y-m-d');
        $labels[] = $dt->format('d M');
    }

    $datasets = makeDatasets($dates, function($t, $d) use ($con) {
        $sc = statusCond($t);
        $r  = mysqli_fetch_assoc(mysqli_query($con,
            "SELECT COUNT(*) cnt FROM tblcourier WHERE DATE(CourierDate)='$d' $sc"));
        return (int)$r['cnt'];
    }, $colours, $typeLabels);

    echo json_encode([
        'labels'   => $labels,
        'datasets' => $datasets,
        'subtitle' => $fromdate . ' to ' . $todate,
    ]);
    exit();
}

// ── BY WEEK ────────────────────────────────────────────────────────────────────
if ($view === 'week') {
    $month = max(1, min(12, (int)($_POST['month'] ?? date('m'))));
    $year  = (int)($_POST['year'] ?? date('Y'));

    // Split month into 4 weeks: 1-7, 8-14, 15-21, 22-end
    $lastDay = (int)date('t', mktime(0,0,0,$month,1,$year));
    $weeks = [
        ['Week 1', sprintf('%04d-%02d-01',$year,$month), sprintf('%04d-%02d-07',$year,$month)],
        ['Week 2', sprintf('%04d-%02d-08',$year,$month), sprintf('%04d-%02d-14',$year,$month)],
        ['Week 3', sprintf('%04d-%02d-15',$year,$month), sprintf('%04d-%02d-21',$year,$month)],
        ['Week 4', sprintf('%04d-%02d-22',$year,$month), sprintf('%04d-%02d-%02d',$year,$month,$lastDay)],
    ];

    $labels = array_column($weeks, 0);

    $datasets = makeDatasets($weeks, function($t, $w) use ($con) {
        $sc = statusCond($t);
        $r  = mysqli_fetch_assoc(mysqli_query($con,
            "SELECT COUNT(*) cnt FROM tblcourier
             WHERE DATE(CourierDate) BETWEEN '{$w[1]}' AND '{$w[2]}' $sc"));
        return (int)$r['cnt'];
    }, $colours, $typeLabels);

    $allMonths = ['January','February','March','April','May','June',
                  'July','August','September','October','November','December'];
    $subtitle  = $allMonths[$month-1] . ' ' . $year;
    echo json_encode(['labels'=>$labels, 'datasets'=>$datasets, 'subtitle'=>$subtitle]);
    exit();
}

// ── BY MONTH ───────────────────────────────────────────────────────────────────
if ($view === 'month') {
    $year       = (int)($_POST['year']       ?? date('Y'));
    $month_from = max(1, min(12, (int)($_POST['month_from'] ?? 1)));
    $month_to   = max(1, min(12, (int)($_POST['month_to']   ?? 12)));
    if ($month_from > $month_to) { [$month_from,$month_to] = [$month_to,$month_from]; }

    $allMonths = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    $monthNums = range($month_from, $month_to);
    $labels    = array_map(fn($m) => $allMonths[$m-1], $monthNums);

    $datasets = makeDatasets($monthNums, function($t, $m) use ($con, $year) {
        $sc = statusCond($t);
        $r  = mysqli_fetch_assoc(mysqli_query($con,
            "SELECT COUNT(*) cnt FROM tblcourier
             WHERE YEAR(CourierDate)='$year' AND MONTH(CourierDate)='$m' $sc"));
        return (int)$r['cnt'];
    }, $colours, $typeLabels);

    $subtitle = $allMonths[$month_from-1] . ' – ' . $allMonths[$month_to-1] . ' ' . $year;
    echo json_encode(['labels'=>$labels, 'datasets'=>$datasets, 'subtitle'=>$subtitle]);
    exit();
}

// ── BY YEAR ────────────────────────────────────────────────────────────────────
if ($view === 'year') {
    $yr = mysqli_query($con,
        "SELECT DISTINCT YEAR(CourierDate) as yr FROM tblcourier ORDER BY yr ASC");
    $years = [];
    while ($row = mysqli_fetch_assoc($yr)) $years[] = (int)$row['yr'];
    if (empty($years)) { echo json_encode(['labels'=>[],'datasets'=>[]]); exit(); }

    $labels   = array_map('strval', $years);
    $datasets = makeDatasets($years, function($t, $y) use ($con) {
        $sc = statusCond($t);
        $r  = mysqli_fetch_assoc(mysqli_query($con,
            "SELECT COUNT(*) cnt FROM tblcourier WHERE YEAR(CourierDate)='$y' $sc"));
        return (int)$r['cnt'];
    }, $colours, $typeLabels);

    echo json_encode([
        'labels'   => $labels,
        'datasets' => $datasets,
        'subtitle' => 'All Years',
    ]);
    exit();
}

echo json_encode(['error'=>'Invalid view type']);