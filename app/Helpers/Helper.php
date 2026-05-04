<?php
function addDays($numOfDays)
{
    return date('Y-m-d', strtotime(date('Y-m-d') . ' + ' . $numOfDays . ' days'));
}
function subDays($numOfDays)
{
    return date('Y-m-d', strtotime(date('Y-m-d') . ' - ' . $numOfDays . ' days'));
}
function currentDate()
{
    return date('Y-m-d');
}
function currentTimeStamp()
{
    return date('Y-m-d H:i:s');
}
function dateFormat($date)
{
    return date('d F, Y', strtotime($date));
}
function time24HoursFormat($time)
{
    return date('H:i:s', strtotime($time));
}
function time12HoursFormat($time)
{
    return date('h:i:s A', strtotime($time));
}
function dateTime($date)
{
    return date('d F,Y h:i A', strtotime($date));
}

function getActiveMenuClass($routeName)
{
    return (url()->full() == route($routeName)) ? 'active' : '';
}

function getYesNoBadge($status)
{
    return ($status == 'Active') ? 'badge-success text-dark' : 'badge-danger text-dark';
}
function getYesNoColor($status)
{
    return ($status == 'Active') ? 'text-success' : 'text-danger';
}

function getStatusBadge($status)
{
    if ($status == 'Active')
        return 'badge-success ';
    if ($status == 'Inactive')
        return 'badge-warning';
    if ($status == 'Deleted')
        return 'badge-danger ';
}
function getStatusChangeBtn($status)
{
    if ($status == 'Active')
        return 'btn-secondary ';
    if ($status == 'Inactive')
        return 'btn-success';
}
function getStatusChangeIcon($status)
{
    return ($status == 'Active') ? "x-circle" : "check-circle";
}

function getVerifedChangeBtn($is_verified)
{
    if ($is_verified == 'Verified')
        return 'btn-secondary ';
    if ($is_verified == 'Pending')
        return 'btn-success';
}

function getverifiedChangeIcon($is_verified)
{
    return ($is_verified == 'Verified') ? "check" : "check-circle";
}


function priceFormat($amount)
{
    return number_format($amount, 2);
}

function getDaysNumber()
{
    return [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 29, 30, 31];
}
function getRandomColor()
{
    return '#' . substr(str_shuffle("0123456789ABCDEF"), 0, 6);
}

function regeneratePagination($datas, $total, $perPage, $currentPage)
{
    $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
        $datas,
        $total,
        $perPage,
        $currentPage,
        ['path' => \Illuminate\Pagination\Paginator::resolveCurrentPath()]
    );


    return $paginator;
}

function getDataFrom($datas)
{
    return ($datas->currentPage() - 1) * $datas->perPage() + 1;
}

function getDataTo($datas)
{
    return min(getDataFrom($datas) + $datas->perPage() - 1, $datas->total());
}

function rowClass($key)
{
    return (($key % 2) ? "even-row" : "odd-row");
}

function isActiveUrl($routeName)
{
    return request()->route()->getName() === $routeName;
}

function userPhoto()
{
    return env('APP_URL') . '/public/frontend/images/profile.jpg';
}
function imageNotFound()
{
    return asset('/images/no-image.png');
}

