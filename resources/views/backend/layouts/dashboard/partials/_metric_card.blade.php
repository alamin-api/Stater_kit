{{-- resources/views/backend/layouts/dashboard/partials/_metric_card.blade.php --}}
<style> 
    .metric-card {
        background: white;
        border: #DFE1E7 1px solid;
        padding: 15px 15px;
    }

    .icon-align {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 35px;
        height: 35px;
        padding: 20px;
        border-radius: 8px;
        border: #DFE1E7 solid 1px;
    }
</style>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="rounded-lg metric-card">
            <div class="simgle_monitor_count metric-label d-flex justify-content-between">
                <div class="icon-align"><i class="fa fa-users fa-lg text-primary"></i></div>
                <div><a href=""><i class="fa fa-arrow-right fa-lg text-muted2"></i></a></div>
            </div>
            <h4 class="metric-value counter mt-2">{{ number_format($total_users ?? 0) }}</h4>
            <small class="text-muted2">Total Users</small>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="rounded-lg metric-card">
            <div class="simgle_monitor_count metric-label d-flex justify-content-between">
                <div class="icon-align"><i class="fa fa-briefcase fa-lg text-primary"></i></div>
                <div><a href=""><i class="fa fa-arrow-right fa-lg text-muted2"></i></a></div>
            </div>
            <h4 class="metric-value counter mt-2">{{ number_format($total_jobs ?? 0) }}</h4>
            <small class="text-muted2">Total Jobs Posted</small>
        </div>
    </div>

    <div class="col-md-3">
        <div class="rounded-lg metric-card">
            <div class="simgle_monitor_count metric-label d-flex justify-content-between">
                <div class="icon-align"><i class="fa fa-building fa-lg text-primary"></i></div>
                <div><a href=""><i class="fa fa-arrow-right fa-lg text-muted2"></i></a></div>
            </div>
            <h4 class="metric-value counter mt-2">{{ number_format($active_companies ?? 0) }}</h4>
            <small class="text-muted2">Active Companies</small>
        </div>
    </div>

    <div class="col-md-3">
        <div class="rounded-lg metric-card">
            <div class="simgle_monitor_count metric-label d-flex justify-content-between">
                <div class="icon-align"><i class="fa fa-file-alt fa-lg text-primary"></i></div>
                <div><a href=""><i class="fa fa-arrow-right fa-lg text-muted2"></i></a></div>
            </div>
            <h4 class="metric-value counter mt-2">{{ number_format($total_applications ?? 0) }}</h4>
            <small class="text-muted2">Total Applications</small>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="rounded-lg metric-card">
            <div class="simgle_monitor_count metric-label d-flex justify-content-between">
                <div class="icon-align"><i class="fa fa-user-shield fa-lg text-primary"></i></div>
                <div><a href=""><i class="fa fa-arrow-right fa-lg text-muted2"></i></a></div>
            </div>
            <h4 class="metric-value counter mt-2">{{ number_format($aerohire_jobs ?? 0) }}</h4>
            <small class="text-muted2">AeroHire Jobs</small>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="rounded-lg metric-card">
            <div class="simgle_monitor_count metric-label d-flex justify-content-between">
                <div class="icon-align"><i class="fa fa-star fa-lg text-primary"></i></div>
                <div><a href=""><i class="fa fa-arrow-right fa-lg text-muted2"></i></a></div>
            </div>
            <h4 class="metric-value counter mt-2">{{ number_format($featured_jobs ?? 0) }}</h4>
            <small class="text-muted2">Total Jobs Featured</small>
        </div>
    </div>

    <div class="col-md-3">
        <div class="rounded-lg metric-card">
            <div class="simgle_monitor_count metric-label d-flex justify-content-between">
                <div class="icon-align"><i class="fa fa-external-link-alt fa-lg text-primary"></i></div>
                <div><a href=""><i class="fa fa-arrow-right fa-lg text-muted2"></i></a></div>
            </div>
            <h4 class="metric-value counter mt-2">{{ number_format($external_job_listings ?? 0) }}</h4>
            <small class="text-muted2">Posted Job Listing (external)</small>
        </div>
    </div>

    <div class="col-md-3">
        <div class="rounded-lg metric-card">
            <div class="simgle_monitor_count metric-label d-flex justify-content-between">
                <div class="icon-align"><i class="fa fa-user-check fa-lg text-primary"></i></div>
                <div><a href=""><i class="fa fa-arrow-right fa-lg text-muted2"></i></a></div>
            </div>
            <h4 class="metric-value counter mt-2">{{ number_format($hired_through_aeroselect ?? 0) }}</h4>
            <small class="text-muted2">Hired through AeroSelect</small>
        </div>
    </div>
</div>