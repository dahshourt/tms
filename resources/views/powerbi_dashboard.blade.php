@extends('layouts.app')

@section('content')

    @push('css')
        <style>
            /* ============================================================
                       TMS DASHBOARD  —  PowerBI-Matching Purple Theme
                    ============================================================ */
            :root {
                --pp: #7A53A9;
                --pp-dk: #5A3E8A;
                --pp-lt: #CFC8E3;
                --pp-med: #A08CC8;
                --bd: #B0A1D6;
                --bg: #F0EDF7;
                --white: #FFFFFF;
                --txt: #333333;
                --txt2: #555555;
            }

            .tms-board {
                padding: 0;
                background: var(--bg);
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                min-height: calc(100vh - 80px);
                color: var(--txt);
                box-sizing: border-box;
            }

            .tms-board * {
                box-sizing: border-box;
            }

            /* ---- HEADER ---- */
            .tb-header {
                background: #fff;
                border-bottom: 2px solid var(--bd);
                padding: 10px 18px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 10px;
            }

            .tb-header-title {
                font-size: 18px;
                font-weight: 700;
                color: var(--pp-dk);
            }

            .tb-header-title span {
                color: var(--pp);
            }

            .tb-page-nav {
                display: flex;
                gap: 8px;
            }

            .tb-nav-btn {
                background: var(--pp);
                color: #fff;
                font-size: 13px;
                font-weight: 600;
                padding: 6px 16px;
                border: none;
                cursor: pointer;
                clip-path: polygon(0 0, calc(100% - 10px) 0, 100% 50%, calc(100% - 10px) 100%, 0 100%);
                padding-right: 22px;
                transition: background .2s;
            }

            .tb-nav-btn:last-child {
                clip-path: polygon(10px 0, 100% 0, 100% 100%, 10px 100%, 0 50%);
                padding-left: 22px;
                padding-right: 16px;
            }

            .tb-nav-btn:hover {
                background: var(--pp-dk);
            }

            /* ---- PAGE WRAPPER ---- */
            .tb-page {
                display: none;
            }

            .tb-page.active {
                display: block;
            }

            /* ============================================================
                       PAGE 1 LAYOUT
                    ============================================================ */
            .p1-grid {
                display: grid;
                grid-template-columns: 200px 90px 1fr;
                gap: 0;
                height: calc(100vh - 155px);
                min-height: 550px;
                padding: 10px 14px;
                gap: 10px;
            }

            /* ---- LEFT COL: 3 status charts ---- */
            .p1-left {
                display: flex;
                flex-direction: column;
                gap: 8px;
            }

            .p1-status-box {
                border: 1.5px solid var(--bd);
                background: var(--white);
                flex: 1;
                display: flex;
                flex-direction: column;
                padding: 6px 8px;
                min-height: 0;
            }

            .p1-status-title {
                font-size: 11px;
                font-weight: 700;
                color: var(--txt2);
                text-align: center;
                margin-bottom: 4px;
                line-height: 1.2;
            }

            .p1-chart-area {
                flex: 1;
                position: relative;
                min-height: 0;
                overflow: hidden;
            }

            .p1-chart-scroll {
                position: absolute;
                inset: 0;
                overflow-y: auto;
                overflow-x: hidden;
            }

            /* ---- MIDDLE COL: Small KPI boxes ---- */
            .p1-mid {
                display: flex;
                flex-direction: column;
                gap: 8px;
            }

            .kpi-sm {
                background: var(--pp-lt);
                border: 1.5px solid var(--bd);
                flex: 1;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                padding: 4px;
                text-align: center;
            }

            .kpi-sm .kl {
                font-size: 10px;
                font-weight: 700;
                color: var(--txt2);
                line-height: 1.2;
                margin-bottom: 3px;
            }

            .kpi-sm .kv {
                font-size: 26px;
                font-weight: 700;
                color: #000;
                line-height: 1;
            }

            /* ---- RIGHT COL: main content ---- */
            .p1-right {
                display: flex;
                flex-direction: column;
                gap: 8px;
                min-width: 0;
            }

            /* Top 4-KPI row: Total + InHouse + Vendor + Promo */
            .kpi-lg-row {
                display: grid;
                grid-template-columns: 110px 1fr 1fr 1fr;
                gap: 8px;
                height: 80px;
                flex-shrink: 0;
            }

            /* Total CRs box — darker, no clip-path */
            .kpi-total-box {
                background: var(--pp);
                display: flex;
                flex-direction: column;
                align-items: flex-start;
                justify-content: center;
                padding: 8px 12px;
                text-align: left;
            }

            .kpi-total-box .kl {
                font-size: 11px;
                color: rgba(255, 255, 255, 0.85);
                margin-bottom: 4px;
                font-weight: 700;
            }

            .kpi-total-box .kv {
                font-size: 36px;
                font-weight: 700;
                color: #fff;
                line-height: 1;
            }

            .kpi-lg {
                background: var(--pp-lt);
                border: 1.5px solid var(--bd);
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                padding: 6px 10px;
                clip-path: polygon(14px 0, calc(100% - 14px) 0, 100% 14px, 100% 100%, 0 100%, 0 14px);
                text-align: center;
            }

            .kpi-lg .kl {
                font-size: 12px;
                color: #444;
                margin-bottom: 4px;
                font-weight: 600;
            }

            .kpi-lg .kv {
                font-size: 34px;
                font-weight: 700;
                color: #000;
                line-height: 1;
            }

            /* Targeted system chart */
            .cf {
                border: 1.5px solid var(--bd);
                background: var(--white);
                display: flex;
                flex-direction: column;
                flex: 1;
                padding: 6px 8px;
                min-height: 0;
            }

            .cf-t {
                font-size: 11px;
                font-weight: 700;
                color: #444;
                margin-bottom: 4px;
                white-space: nowrap;
            }

            .cf-body {
                flex: 1;
                position: relative;
                min-height: 0;
                overflow: hidden;
            }

            .hscroll {
                position: absolute;
                inset: 0;
                overflow-x: auto;
                overflow-y: hidden;
            }

            .hscroll-inner {
                position: relative;
                height: 100%;
            }

            /* Bottom 3 charts row */
            .p1-bot-row {
                display: grid;
                grid-template-columns: 1fr 160px 1fr;
                gap: 8px;
                flex-shrink: 0;
                height: 200px;
            }

            /* ---- BOTTOM BUTTON ROW ---- */
            .bbtn-row {
                display: flex;
                gap: 10px;
                align-items: stretch;
                height: 44px;
                flex-shrink: 0;
                margin-top: auto;
            }

            .bbtn {
                flex: 1;
                font-size: 18px;
                font-weight: 400;
                text-align: center;
                background: var(--pp);
                color: #fff;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: background .2s, font-weight .1s;
                border: none;
                user-select: none;
            }

            .bbtn:hover,
            .bbtn.active {
                background: var(--pp-dk);
                font-weight: 700;
            }

            .bbtn-e {
                background: #8D74B9;
                color: #fff;
                width: 48px;
                font-size: 20px;
                cursor: pointer;
                border: none;
                display: flex;
                align-items: center;
                justify-content: center;
                clip-path: polygon(10px 0, 100% 0, 100% 100%, 10px 100%, 0 50%);
                flex-shrink: 0;
                transition: background .2s;
            }

            .bbtn-e:hover {
                background: var(--pp-dk);
            }

            /* ============================================================
                       PAGE 2 LAYOUT
                    ============================================================ */
            .p2-grid {
                display: grid;
                grid-template-columns: 200px 1fr 54px;
                gap: 10px;
                padding: 10px 14px 6px;
                min-height: calc(100vh - 200px);
            }

            /* P2 left */
            .p2-left {
                display: flex;
                flex-direction: column;
                gap: 8px;
            }

            /* P2 right col (status filter buttons) */
            .p2-sf-col {
                display: flex;
                flex-direction: column;
                gap: 6px;
                align-items: stretch;
            }

            .p2-sf-btn {
                flex: 1;
                background: var(--pp);
                color: #fff;
                font-size: 11px;
                font-weight: 700;
                border: none;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                text-align: center;
                transition: background .2s;
                padding: 4px 2px;
            }

            .p2-sf-btn:hover,
            .p2-sf-btn.active {
                background: var(--pp-dk);
            }

            /* P2 center */
            .p2-center {
                display: flex;
                flex-direction: column;
                gap: 8px;
                min-width: 0;
            }

            .p2-kpi-row {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 8px;
                flex-shrink: 0;
            }

            .kpi-p2 {
                background: var(--pp-lt);
                border: 1.5px solid var(--bd);
                clip-path: polygon(12px 0, calc(100% - 12px) 0, 100% 12px, 100% 100%, 0 100%, 0 12px);
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                padding: 8px;
                text-align: center;
            }

            .kpi-p2 .kl {
                font-size: 11px;
                color: #444;
                font-weight: 600;
                margin-bottom: 4px;
            }

            .kpi-p2 .kv {
                font-size: 30px;
                font-weight: 700;
                color: #000;
                line-height: 1;
            }

            .p2-dual-charts {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 8px;
                flex: 0 0 200px;
            }

            .p2-unit-chart {
                flex: 0 0 200px;
                /* fixed height — never grows */
                min-height: 0;
                overflow: hidden;
            }

            /* Group filter buttons (bottom of P2) */
            .grp-btn-area {
                padding: 6px 14px 8px;
                border-top: 1.5px solid var(--bd);
                display: flex;
                flex-wrap: wrap;
                gap: 6px;
                background: var(--bg);
            }

            .grp-btn {
                background: var(--pp);
                color: #fff;
                font-size: 11px;
                font-weight: 600;
                padding: 5px 12px;
                border: none;
                cursor: pointer;
                transition: background .2s;
            }

            .grp-btn:hover,
            .grp-btn.active {
                background: var(--pp-dk);
            }

            /* ============================================================
                       PAGE 3 LAYOUT (In-Progress SLAs)
                    ============================================================ */
            .p3-grid {
                display: grid;
                grid-template-columns: 220px 1fr;
                gap: 12px;
                padding: 10px 14px 6px;
                height: calc(100vh - 165px);
                min-height: 550px;
            }

            .p3-left {
                display: flex;
                flex-direction: column;
                gap: 8px;
                overflow-y: auto;
                padding-right: 4px;
            }

            .p3-grp-btn {
                background: var(--pp);
                color: #fff;
                font-size: 11px;
                font-weight: 600;
                padding: 10px 12px;
                border: none;
                cursor: pointer;
                transition: background .2s;
                text-align: center;
                border-radius: 4px;
                line-height: 1.3;
            }

            .p3-grp-btn:hover,
            .p3-grp-btn.active {
                background: var(--pp-dk);
            }

            .p3-right {
                display: flex;
                flex-direction: column;
                gap: 10px;
                min-width: 0;
            }

            .p3-kpi-row {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 10px;
                flex-shrink: 0;
            }

            .kpi-p3 {
                background: var(--pp-lt);
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                padding: 12px;
                text-align: center;
                clip-path: polygon(15px 0, 100% 0, 100% calc(100% - 15px), calc(100% - 15px) 100%, 0 100%, 0 15px);
            }

            .kpi-p3 .kl {
                font-size: 13px;
                font-weight: 700;
                color: #333;
                margin-bottom: 6px;
            }

            .kpi-p3 .kv {
                font-size: 34px;
                font-weight: 700;
                color: #000;
                line-height: 1;
            }

            /* ---- LOADING SPINNER ---- */
            .sp {
                display: inline-block;
                width: 14px;
                height: 14px;
                border: 2px solid var(--pp-lt);
                border-top-color: var(--pp);
                border-radius: 50%;
                animation: spin .6s linear infinite;
                vertical-align: middle;
            }

            @keyframes spin {
                to {
                    transform: rotate(360deg);
                }
            }

            /* Scrollbar thin */
            ::-webkit-scrollbar {
                width: 4px;
                height: 4px;
            }

            ::-webkit-scrollbar-track {
                background: transparent;
            }

            ::-webkit-scrollbar-thumb {
                background: var(--pp-lt);
                border-radius: 2px;
            }
        </style>
    @endpush

    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <div class="d-flex flex-column-fluid">
            <div class="container-fluid p-0">
                <div class="tms-board">

                    {{-- ===== HEADER ===== --}}
                    <div class="tb-header">
                        <div style="display:flex;align-items:center;gap:12px;">
                            <div
                                style="width:36px;height:36px;background:var(--pp);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:13px;">
                                WE</div>
                            <div class="tb-header-title">Ticketing Management System <span>"TMS"</span> — <span
                                    id="pageTitle">General Data</span></div>
                        </div>
                        <div class="tb-page-nav">
                            <button class="tb-nav-btn" id="btnPage1" onclick="switchPage(1)"
                                style="background:#5A3E8A;">Page 1: General</button>
                            <button class="tb-nav-btn" id="btnPage2" onclick="switchPage(2)">Page 2: Detailed</button>
                            <button class="tb-nav-btn" id="btnPage3" onclick="switchPage(3)">Page 3: SLAs</button>
                        </div>
                    </div>

                    {{-- ===== PAGE 1: GENERAL DATA ===== --}}
                    <div class="tb-page active" id="page1">
                        <div class="p1-grid">

                            {{-- LEFT: Status Charts --}}
                            <div class="p1-left">
                                <div class="p1-status-box">
                                    <div class="p1-status-title">No. Of CRs Per Status<br>"In-House"</div>
                                    <div class="p1-chart-area">
                                        <div class="p1-chart-scroll">
                                            <div id="w_In-House-statuses" style="position:relative; width:100%;"><canvas
                                                    id="In-House-statuses"></canvas></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="p1-status-box">
                                    <div class="p1-status-title">No. Of CRs Per Status<br>"Vendor"</div>
                                    <div class="p1-chart-area">
                                        <div class="p1-chart-scroll">
                                            <div id="w_Vendor-statuses" style="position:relative; width:100%;"><canvas
                                                    id="Vendor-statuses"></canvas></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="p1-status-box">
                                    <div class="p1-status-title">No. Of CRs Per Status<br>"Promo"</div>
                                    <div class="p1-chart-area">
                                        <div class="p1-chart-scroll">
                                            <div id="w_Promo-statuses" style="position:relative; width:100%;"><canvas
                                                    id="Promo-statuses"></canvas></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- MIDDLE: Small KPIs (Delivered / InProgress / Rejected only) --}}
                            <div class="p1-mid">
                                <div class="kpi-sm">
                                    <div class="kl">Delivered CRs</div>
                                    <div class="kv" id="kDelivered"><span class="sp"></span></div>
                                </div>
                                <div class="kpi-sm">
                                    <div class="kl">In-Progress CRs</div>
                                    <div class="kv" id="kProgress"><span class="sp"></span></div>
                                </div>
                                <div class="kpi-sm">
                                    <div class="kl">Rejected CRs</div>
                                    <div class="kv" id="kRejected"><span class="sp"></span></div>
                                </div>
                            </div>

                            {{-- RIGHT: Main Content --}}
                            <div class="p1-right">

                                {{-- 4-KPI top row: Total + In-House-statuses + Vendor + Promo --}}
                                <div class="kpi-lg-row">
                                    <div class="kpi-total-box">
                                        <div class="kl">Total CRs</div>
                                        <div class="kv" id="kTotal"><span class="sp"></span></div>
                                    </div>
                                    <div class="kpi-lg">
                                        <div class="kl">In-House CRs</div>
                                        <div class="kv" id="bInHouse">--</div>
                                    </div>
                                    <div class="kpi-lg">
                                        <div class="kl">Vendor CRs</div>
                                        <div class="kv" id="bVendor">--</div>
                                    </div>
                                    <div class="kpi-lg">
                                        <div class="kl">Promo Requests</div>
                                        <div class="kv" id="bPromo">--</div>
                                    </div>
                                </div>

                                {{-- Targeted System --}}
                                <div class="cf" style="flex:0 0 170px;">
                                    <div class="cf-t">No. of CRs Per Targeted System</div>
                                    <div class="cf-body">
                                        <div class="hscroll" id="wrapTargeted">
                                            <div class="hscroll-inner" id="wrapTargetedInner">
                                                <canvas id="cTargeted"></canvas>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Bottom 3 --}}
                                <div class="p1-bot-row">
                                    <div class="cf">
                                        <div class="cf-t">No. of CRs by Category</div>
                                        <div class="cf-body">
                                            <div class="hscroll" id="wrapCategory">
                                                <div class="hscroll-inner" id="wrapCategoryInner">
                                                    <canvas id="cCategory"></canvas>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="cf" style="align-items:center;justify-content:center;">
                                        <div style="position:relative;width:140px;height:140px;margin:auto;">
                                            <canvas id="cDonut"></canvas>
                                        </div>
                                        <div id="donutLegend" style="font-size:10px;text-align:center;margin-top:2px;">
                                        </div>
                                    </div>
                                    <div class="cf">
                                        <div class="cf-t">No. of CRs Per Requesting Department</div>
                                        <div class="cf-body">
                                            <div class="hscroll" id="wrapDept">
                                                <div class="hscroll-inner" id="wrapDeptInner">
                                                    <canvas id="cDepartment"></canvas>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- BOTTOM BUTTONS (Moved under the right charts) --}}
                                <div class="bbtn-row">
                                    <div class="bbtn" id="bbInHouse"
                                        data-wf="{{ \App\Http\Controllers\PowerBIDashboardController::INHOUSE_WORKFLOW }}">
                                        In-House</div>
                                    <div class="bbtn" id="bbPromo"
                                        data-wf="{{ \App\Http\Controllers\PowerBIDashboardController::PROMO_WORKFLOW }}">
                                        Promo</div>
                                    <div class="bbtn" id="bbVendor"
                                        data-wf="{{ \App\Http\Controllers\PowerBIDashboardController::VENDOR_WORKFLOW }}">
                                        Vendor</div>
                                    <button class="bbtn-e" id="btnClear" title="Show All / Clear Filter">&#x25C8;</button>
                                </div>
                            </div>
                        </div>
                    </div>{{-- /page1 --}}

                    {{-- ===== PAGE 2: DETAILED DATA ===== --}}
                    <div class="tb-page" id="page2">
                        <div class="p2-grid">

                            {{-- LEFT: Per-unit breakdowns --}}
                            <div class="p2-left">
                                <div class="p1-status-box">
                                    <div class="p1-status-title">No. Of Assigned In-House<br>CRs Per Unit</div>
                                    <div class="p1-chart-area">
                                        <div class="p1-chart-scroll">
                                            <div id="w_cP2_InHouse" style="position:relative; width:100%;"><canvas
                                                    id="cP2_InHouse"></canvas></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="p1-status-box">
                                    <div class="p1-status-title">No. Of Assigned Vendor<br>CRs Per Unit</div>
                                    <div class="p1-chart-area">
                                        <div class="p1-chart-scroll">
                                            <div id="w_cP2_Vendor" style="position:relative; width:100%;"><canvas
                                                    id="cP2_Vendor"></canvas></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="p1-status-box">
                                    <div class="p1-status-title">No. Of Assigned Promos<br>Per Unit</div>
                                    <div class="p1-chart-area">
                                        <div class="p1-chart-scroll">
                                            <div id="w_cP2_Promo" style="position:relative; width:100%;"><canvas
                                                    id="cP2_Promo"></canvas></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- CENTER --}}
                            <div class="p2-center">
                                {{-- KPIs --}}
                                <div class="p2-kpi-row">
                                    <div class="kpi-p2" style="clip-path:none;background:#6B46AB;color:#fff;">
                                        <div class="kl" style="color:#ddd;">Total CRs</div>
                                        <div class="kv" style="color:#fff;" id="p2kTotal"><span class="sp"></span></div>
                                    </div>
                                    <div class="kpi-p2">
                                        <div class="kl">Delivered CRs</div>
                                        <div class="kv" id="p2kDelivered"><span class="sp"></span></div>
                                    </div>
                                    <div class="kpi-p2">
                                        <div class="kl">Rejected CRs</div>
                                        <div class="kv" id="p2kRejected"><span class="sp"></span></div>
                                    </div>
                                    <div class="kpi-p2">
                                        <div class="kl">In-Progress CRs</div>
                                        <div class="kv" id="p2kProgress"><span class="sp"></span></div>
                                    </div>
                                </div>

                                {{-- Dual line charts --}}
                                <div class="p2-dual-charts">
                                    <div class="cf">
                                        <div class="cf-t">No. of Created CRs Per month</div>
                                        <div class="cf-body" style="min-height:140px;">
                                            <div style="position:absolute; inset:0;">
                                                <canvas id="cCreated"></canvas>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="cf">
                                        <div class="cf-t">No. of Delivered CRs Per month</div>
                                        <div class="cf-body" style="min-height:140px;">
                                            <div style="position:absolute; inset:0;">
                                                <canvas id="cDelivered"></canvas>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Per Unit bar — fixed height container so it never shifts --}}
                                <div class="cf p2-unit-chart">
                                    <div class="cf-t">No. Of Assigned CRs Per Unit</div>
                                    <div class="cf-body" style="height:160px;flex:none;">
                                        <div class="hscroll" id="wrapPerUnit">
                                            <div class="hscroll-inner" id="wrapPerUnitInner" style="height:160px;">
                                                <canvas id="cPerUnit" style="height:160px;"></canvas>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- RIGHT: Status filter buttons --}}
                            <div class="p2-sf-col">
                                <button class="p2-sf-btn" id="sfDelivered" data-sf="delivered">Delivered</button>
                                <button class="p2-sf-btn" id="sfProgress" data-sf="in_progress">In-Progress</button>
                                <button class="p2-sf-btn" id="sfRejected" data-sf="rejected">Reject</button>
                            </div>
                        </div>

                        {{-- GROUP FILTER BUTTONS --}}
                        <div class="grp-btn-area" id="grpBtnArea">
                            <span style="font-size:11px;color:#888;">Loading groups...</span>
                        </div>
                    </div>{{-- /page2 --}}

                    {{-- ===== PAGE 3: SLA DATA ===== --}}
                    <div class="tb-page" id="page3">
                        <div class="p3-grid">
                            {{-- LEFT: Groups --}}
                            <div class="p3-left" id="p3GrpCol">
                                <span style="font-size:11px;color:#888;">Loading groups...</span>
                            </div>

                            {{-- RIGHT: KPIs & Charts --}}
                            <div class="p3-right">
                                <div class="p3-kpi-row">
                                    <div class="kpi-p3">
                                        <div class="kl">Total In Progress CRs</div>
                                        <div class="kv" id="p3kTotal"><span class="sp"></span></div>
                                    </div>
                                    <div class="kpi-p3">
                                        <div class="kl">In-Progress In-House</div>
                                        <div class="kv" id="p3kInHouse"><span class="sp"></span></div>
                                    </div>
                                    <div class="kpi-p3">
                                        <div class="kl">In-Progress Vendor CRs</div>
                                        <div class="kv" id="p3kVendor"><span class="sp"></span></div>
                                    </div>
                                    <div class="kpi-p3">
                                        <div class="kl">In-Progress Promos</div>
                                        <div class="kv" id="p3kPromo"><span class="sp"></span></div>
                                    </div>
                                </div>

                                <div class="cf" style="flex:1;">
                                    <div class="cf-t">In-Progress CRs By Status</div>
                                    <div class="cf-body">
                                        <div class="hscroll" id="wrapP3Status">
                                            <div class="hscroll-inner" id="wrapP3StatusInner">
                                                <canvas id="cP3Status"></canvas>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="cf" style="flex:1;">
                                    <div class="cf-t">In-Progress SLA Aging</div>
                                    <div class="cf-body">
                                        <div class="hscroll" id="wrapP3Aging">
                                            <div class="hscroll-inner" id="wrapP3AgingInner">
                                                <canvas id="cP3Aging"></canvas>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- BOTTOM BUTTONS --}}
                        <div class="bbtn-row" style="padding: 0 14px 10px;">
                            <div class="bbtn bbtn-p3"
                                data-wf="{{ \App\Http\Controllers\PowerBIDashboardController::INHOUSE_WORKFLOW }}">In-House
                            </div>
                            <div class="bbtn bbtn-p3"
                                data-wf="{{ \App\Http\Controllers\PowerBIDashboardController::PROMO_WORKFLOW }}">Promo</div>
                            <div class="bbtn bbtn-p3"
                                data-wf="{{ \App\Http\Controllers\PowerBIDashboardController::VENDOR_WORKFLOW }}">Vendor
                            </div>
                            <button class="bbtn-e bbtn-p3-e" id="btnP3Clear"
                                title="Show All / Clear Filter">&#x25C8;</button>
                        </div>
                    </div>{{-- /page3 --}}

                </div>{{-- /tms-board --}}
            </div>
        </div>
    </div>
@endsection

@push('script')

    <script src="{{asset('public/powerbi_charts/chart.umd.min.js')}}"></script>
    <script src="{{asset('public/powerbi_charts/chartjs-plugin-datalabels.min.js')}}"></script>

    <script>
        $(document).ready(function () {

            /* =========================================================
               GLOBAL STATE
            ========================================================= */
            Chart.register(ChartDataLabels);
            Chart.defaults.font.family = "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif";
            Chart.defaults.font.size = 10;
            Chart.defaults.color = '#555';

            const PP = '#7A53A9';
            const PP_DK = '#5A3E8A';
            const PP_COLS = ['#7A53A9', '#5A3E8A', '#A08CC8', '#CFC8E3', '#9B73C8', '#4A2E7A', '#B89ECC', '#6B46AB'];
            const BASE = '{{ url("powerbi-dashboard") }}';
            const WF_IH = '{{ \App\Http\Controllers\PowerBIDashboardController::INHOUSE_WORKFLOW }}';
            const WF_VD = '{{ \App\Http\Controllers\PowerBIDashboardController::VENDOR_WORKFLOW }}';
            const WF_PR = '{{ \App\Http\Controllers\PowerBIDashboardController::PROMO_WORKFLOW }}';

            let currentPage = 1;
            let currentWf = '';      // '' = all
            let currentGroup = null;
            let currentSF = null;    // status filter for p2 per-unit chart
            let activeSelection = null; // chart click info used for cross-highlighting
            /** Snapshot of last unfiltered Page 1 payloads (compared in JS to current response when a chart is selected) */
            let page1Baseline = null;
            /** When set via Page 1 bottom bbtn-row only: show that workflow’s left status chart; others cleared */
            let page1LeftStatusFocus = '';
            let C = {};      // chart instances

            /* =========================================================
               PAGE SWITCHING
            ========================================================= */
            /** Clear cross-filter + filters when changing tabs so charts are not muted from a prior page’s selection */
            function resetStateOnPageNav() {
                clearSelection();
                page1Baseline = null;
                page1LeftStatusFocus = '';
                currentWf = '';
                currentGroup = null;
                currentSF = null;
                $('.bbtn').removeClass('active');
                $('.grp-btn').removeClass('active');
                $('.p3-grp-btn').removeClass('active');
                $('.p2-sf-btn').removeClass('active');
            }

            function switchPage(pg) {
                resetStateOnPageNav();
                currentPage = pg;
                $('.tb-page').removeClass('active');
                $('#page' + pg).addClass('active');
                $('#pageTitle').text(pg === 1 ? 'General Data' : (pg === 2 ? 'Detailed Data' : 'In-Progress SLAs'));

                // Update nav buttons highlight
                $('.tb-nav-btn').css('background', 'var(--pp)');
                $('#btnPage' + pg).css('background', '#5A3E8A');

                if (pg === 1) loadPage1();
                if (pg === 2) loadPage2();
                if (pg === 3) loadPage3();
            }
            window.switchPage = switchPage;   // expose for inline onclick

            $('.bbtn').on('click', function () {
                const wf = $(this).data('wf');
                const fromPage1StatusRow = $(this).closest('#page1').length > 0
                    && $(this).closest('.bbtn-row').length > 0
                    && !$(this).hasClass('bbtn-p3');

                if (currentWf === String(wf)) {
                    currentWf = '';
                    $('.bbtn').removeClass('active');
                } else {
                    currentWf = String(wf);
                    $('.bbtn').removeClass('active');
                    $('.bbtn[data-wf="' + wf + '"]').addClass('active');
                }

                if (fromPage1StatusRow) {
                    page1LeftStatusFocus = currentWf || '';
                } else if ($(this).hasClass('bbtn-p3')) {
                    page1LeftStatusFocus = '';
                }

                page1Baseline = null;
                if (currentPage === 1) loadPage1();
                if (currentPage === 2) loadPage2();
                if (currentPage === 3) loadPage3();
            });

            $('#btnClear, #btnP3Clear').on('click', function () {
                currentWf = '';
                currentGroup = null;
                currentSF = null;
                clearSelection();
                page1Baseline = null;
                if (this.id === 'btnClear') {
                    page1LeftStatusFocus = '';
                }
                $('.bbtn').removeClass('active');
                $('.grp-btn').removeClass('active');
                $('.p3-grp-btn').removeClass('active');
                $('.p2-sf-btn').removeClass('active');

                if (currentPage === 1) loadPage1();
                if (currentPage === 2) loadPage2();
                if (currentPage === 3) loadPage3();
            });

            // P2 Status filter buttons
            $(document).on('click', '.p2-sf-btn', function () {
                const sf = $(this).data('sf');
                if (currentSF === sf) {
                    currentSF = null;
                    $(this).removeClass('active');
                } else {
                    currentSF = sf;
                    $('.p2-sf-btn').removeClass('active');
                    $(this).addClass('active');
                }
                loadP2PerUnit();
            });

            // Group filter buttons (P2 and P3)
            $(document).on('click', '.grp-btn, .p3-grp-btn', function () {
                const gid = $(this).data('gid');
                if (currentGroup === gid) {
                    currentGroup = null;
                    $('.grp-btn, .p3-grp-btn').removeClass('active');
                } else {
                    currentGroup = gid;
                    $('.grp-btn, .p3-grp-btn').removeClass('active');
                    $(this).addClass('active');
                }
                if (currentPage === 2) loadPage2();
                if (currentPage === 3) loadPage3();
            });

            /* =========================================================
               HELPERS
            ========================================================= */
            function params(extra) {
                let p = {};
                if (currentWf) p.workflow_type_id = currentWf;
                if (currentGroup) p.group_id = currentGroup;
                if (currentSF) p.status_filter = currentSF;
                if (activeSelection) {
                    p.chart_key = activeSelection.chart_key;
                    p.label = activeSelection.label;
                    p.value = activeSelection.value;
                    p.data_index = activeSelection.data_index;
                    p.dataset_index = activeSelection.dataset_index;
                }
                return Object.assign(p, extra || {});
            }

            function clonePayload(obj) {
                try {
                    return JSON.parse(JSON.stringify(obj));
                } catch (e) {
                    return null;
                }
            }

            function alignStatusItems(baseItems, filtItems) {
                const b = baseItems || [];
                const f = filtItems || [];
                const key = (x) => String(x.status || x.group || '');
                const fMap = new Map(f.map(x => [key(x), x.count]));
                if (!b.length && f.length) {
                    const labels = f.map(x => key(x));
                    const baseData = labels.map(() => 0);
                    const filtData = f.map(x => x.count);
                    return {
                        labels,
                        baseData,
                        filtData,
                        hasDiff: filtData.some(v => v > 0)
                    };
                }
                const labels = b.map(x => key(x));
                const baseData = b.map(x => x.count);
                const filtData = b.map(x => fMap.get(key(x)) ?? 0);
                const hasDiff = baseData.some((v, i) => v !== filtData[i]);
                return { labels, baseData, filtData, hasDiff };
            }

            /** Keep x-axis order by filtered ranking; baseline = same categories’ unfiltered counts */
            function alignToFilteredOrder(baseList, filtListSorted, field, countField) {
                const filt = filtListSorted || [];
                const base = baseList || [];
                const bMap = new Map(base.map(x => [String(x[field]), x[countField]]));
                if (!filt.length) {
                    const labels = base.map(x => String(x[field]));
                    const baseData = base.map(x => x[countField]);
                    return { labels, baseData, filtData: baseData.slice(), hasDiff: false };
                }
                const labels = filt.map(x => String(x[field]));
                const baseData = labels.map(l => bMap.get(l) ?? 0);
                const filtData = filt.map(x => x[countField]);
                const hasDiff = baseData.some((v, i) => v !== filtData[i]);
                return { labels, baseData, filtData, hasDiff };
            }

            function clearSelection() {
                activeSelection = null;
            }

            function isSameSelection(a, b) {
                return !!a && !!b
                    && a.chart_key === b.chart_key
                    && String(a.label) === String(b.label)
                    && a.data_index === b.data_index
                    && a.dataset_index === b.dataset_index;
            }

            function isChartSelection(chartKey) {
                return !!activeSelection && activeSelection.chart_key === chartKey;
            }

            function barColorBySelection(chartKey, labels, baseColor, datasetIndex = 0) {
                const neutral = hexAlpha(baseColor, 0.35);
                const muted = hexAlpha(baseColor, 0.25);
                if (!activeSelection) return labels.map(() => baseColor);
                /* Stacked “baseline vs filtered” uses renderVBarDual; if we fall back to single series, keep full color */
                const mainBarCharts = ['cTargeted', 'cCategory', 'cDepartment'];
                if (mainBarCharts.includes(chartKey) && !isChartSelection(chartKey)) {
                    return labels.map(() => baseColor);
                }
                if (!isChartSelection(chartKey)) return labels.map(() => neutral);
                return labels.map((lbl, idx) => (
                    idx === activeSelection.data_index && String(lbl) === String(activeSelection.label) &&
                        datasetIndex === activeSelection.dataset_index ? baseColor : muted
                ));
            }

            function donutColorsBySelection(chartKey, labels, colors) {
                if (!activeSelection) return colors;
                if (!isChartSelection(chartKey)) return colors.map(c => hexAlpha(c, 0.35));
                return colors.map((c, idx) => (
                    idx === activeSelection.data_index && String(labels[idx]) === String(activeSelection.label)
                        ? c
                        : hexAlpha(c, 0.25)
                ));
            }

            function handleChartClick(chartKey, chart, elements) {
                if (!chart || !elements || !elements.length) return;

                const point = elements[0];
                const dataIndex = point.index;
                const datasetIndex = point.datasetIndex;
                const label = chart.data?.labels?.[dataIndex];
                const value = chart.data?.datasets?.[datasetIndex]?.data?.[dataIndex];

                const clickedInfo = {
                    chart_key: chartKey,
                    label: label,
                    value: value,
                    data_index: dataIndex,
                    dataset_index: datasetIndex
                };

                if (isSameSelection(activeSelection, clickedInfo)) {
                    clearSelection();
                } else {
                    activeSelection = clickedInfo;
                }

                if (currentPage === 1) loadPage1();
                if (currentPage === 2) loadPage2();
                if (currentPage === 3) loadPage3();

                // Example:
                // $.get(BASE + '/your-endpoint', requestParams, function (resp) {
                //     console.log(resp);
                // });
            }

            function destroyC(key) {
                if (C[key]) { try { C[key].destroy(); } catch (e) { } delete C[key]; }
            }

            function clearLeftStatusChart(canvasId) {
                destroyC(canvasId);
                const el = document.getElementById(canvasId);
                const w_el = document.getElementById('w_' + canvasId);
                if (w_el) w_el.style.height = '40px';
                if (el) {
                    el.style.height = '100%';
                    el.style.width = '100%';
                }
            }

            function setLoading(ids) {
                ids.forEach(id => { const el = document.getElementById(id); if (el) el.innerHTML = '<span class="sp"></span>'; });
            }
            function setVal(id, v) {
                const el = document.getElementById(id);
                if (el) el.textContent = (v === null || v === undefined) ? '--' : v.toLocaleString();
            }

            function fmtMonth(s) {
                if (!s) return '';
                const [y, m] = s.split('-');
                return ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'][parseInt(m) - 1] + ' ' + y;
            }

            // Resize a scrollable-x canvas wrapper
            function setHWidth(wrapperId, innerId, count) {
                const w = Math.max(count * 52, 300);
                $('#' + innerId).css({ 'width': w + 'px', 'height': '100%' });
            }

            /* =========================================================
               CHART BUILDERS
            ========================================================= */

            // Horizontal bar (left status panels) — auto-size canvas to fit all items
            function renderHBar(canvasId, items) {
                destroyC(canvasId);
                const el = document.getElementById(canvasId);
                const w_el = document.getElementById('w_' + canvasId);
                if (!el || !w_el) return;
                if (!items || !items.length) {
                    w_el.style.height = '40px';
                    el.style.height = '100%';
                    el.style.width = '100%';
                    return;
                }

                const ROW_H = 24; // px per bar row
                const h = Math.max(items.length * ROW_H, 60);
                // Set height on the WRAPPER to force scroll, canvas fills wrapper
                w_el.style.height = h + 'px';
                el.style.height = '100%';
                el.style.width = '100%';

                const max = Math.max(...items.map(i => i.count), 1);
                // Compute label width to set x-axis max generously
                const maxDigits = String(max).length;
                const labelW = maxDigits * 8 + 6; // px estimate per digit

                C[canvasId] = new Chart(el, {
                    type: 'bar',
                    data: {
                        labels: items.map(i => i.status || i.group || ''),
                        datasets: [{
                            data: items.map(i => i.count),
                            backgroundColor: barColorBySelection(
                                canvasId,
                                items.map(i => i.status || i.group || ''),
                                PP
                            ),
                            barThickness: 14
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        animation: { duration: 400 },
                        plugins: {
                            legend: { display: false },
                            datalabels: {
                                anchor: 'end',
                                align: 'right',
                                color: '#333',
                                font: { weight: '700', size: 10 },
                                offset: 2,
                                clamp: true,
                                formatter: v => v.toLocaleString()
                            }
                        },
                        scales: {
                            x: {
                                display: false,
                                beginAtZero: true,
                                // Add extra headroom so the label fits inside the canvas right edge
                                max: max + (max * 0.45)
                            },
                            y: {
                                grid: { display: false },
                                border: { display: false },
                                ticks: {
                                    color: '#444',
                                    font: { size: 10 },
                                    crossAlign: 'far'
                                }
                            }
                        },
                        layout: { padding: { right: labelW } },
                        onClick: (event, elements, chart) => {
                            handleChartClick(canvasId, chart, elements);
                        }
                    }
                });
            }

            /** Stacked horizontal bars: dark = filtered (from axis), light = rest of context (Power BI style) */
            function renderHBarDual(canvasId, labels, baseData, filtData, color) {
                destroyC(canvasId);
                const el = document.getElementById(canvasId);
                const w_el = document.getElementById('w_' + canvasId);
                if (!el || !w_el) return;
                if (!labels || !labels.length) {
                    w_el.style.height = '40px';
                    el.style.height = '100%';
                    el.style.width = '100%';
                    return;
                }
                const ROW_H = 24;
                const h = Math.max(labels.length * ROW_H, 60);
                w_el.style.height = h + 'px';
                el.style.height = '100%';
                el.style.width = '100%';

                const c = color || PP;
                const fSeg = [];
                const rSeg = [];
                const bases = baseData.map(Number);
                const filts = filtData.map(Number);
                for (let i = 0; i < labels.length; i++) {
                    const b = bases[i] || 0;
                    const f = Math.min(filts[i] || 0, b);
                    fSeg.push(f);
                    rSeg.push(Math.max(0, b - f));
                }
                const max = Math.max(...bases, 1);
                const maxDigits = String(max).length;
                const labelW = maxDigits * 8 + 6;

                C[canvasId] = new Chart(el, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [
                            {
                                label: 'Filtered',
                                data: fSeg,
                                backgroundColor: c,
                                barThickness: 14,
                                stack: 'x',
                                borderRadius: { topLeft: 0, bottomLeft: 0, topRight: 0, bottomRight: 0 }
                            },
                            {
                                label: 'Context',
                                data: rSeg,
                                backgroundColor: hexAlpha(c, 0.28),
                                barThickness: 14,
                                stack: 'x',
                                borderRadius: { topRight: 3, bottomRight: 3, topLeft: 0, bottomLeft: 0 }
                            }
                        ]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        animation: { duration: 400 },
                        plugins: {
                            legend: { display: false },
                            datalabels: {
                                anchor: 'end',
                                align: 'right',
                                color: (ctx) => (ctx.datasetIndex === 0 && fSeg[ctx.dataIndex] > 0 ? '#fff' : '#333'),
                                font: { weight: '700', size: 10 },
                                offset: 2,
                                clamp: true,
                                formatter: (v, ctx) => {
                                    const i = ctx.dataIndex;
                                    if (ctx.datasetIndex === 0 && fSeg[i] > 0) return fSeg[i].toLocaleString();
                                    return '';
                                }
                            }
                        },
                        scales: {
                            x: {
                                display: false,
                                stacked: true,
                                beginAtZero: true,
                                max: max + (max * 0.45)
                            },
                            y: {
                                stacked: true,
                                grid: { display: false },
                                border: { display: false },
                                ticks: {
                                    color: '#444',
                                    font: { size: 10 },
                                    crossAlign: 'far'
                                }
                            }
                        },
                        layout: { padding: { right: labelW } },
                        onClick: (event, elements, chart) => {
                            handleChartClick(canvasId, chart, elements);
                        }
                    }
                });
            }

            // Vertical bar (targeted system, category, department)
            function renderVBar(canvasId, wrapperId, innerId, labels, data, color) {
                destroyC(canvasId);
                const el = document.getElementById(canvasId);
                if (!el || !labels.length) return;

                setHWidth(wrapperId, innerId, labels.length);
                el.style.width = '100%';
                el.style.height = '100%';
                const max = Math.max(...data, 1);

                C[canvasId] = new Chart(el, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            data: data,
                            backgroundColor: barColorBySelection(canvasId, labels, color || PP),
                            borderRadius: 2,
                            barPercentage: 0.65
                        }]
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        animation: { duration: 500 },
                        plugins: {
                            legend: { display: false },
                            datalabels: {
                                anchor: 'end', align: 'top', color: '#333',
                                font: { weight: '700', size: 9 }, offset: 2,
                                formatter: v => v.toLocaleString()
                            }
                        },
                        scales: {
                            x: { grid: { display: false }, ticks: { maxRotation: 90, minRotation: 90, font: { size: 9 } } },
                            y: { display: false, max: max * 1.3, beginAtZero: true }
                        },
                        onClick: (event, elements, chart) => {
                            handleChartClick(canvasId, chart, elements);
                        }
                    }
                });
            }

            function renderVBarDual(canvasId, wrapperId, innerId, labels, baseData, filtData, color) {
                destroyC(canvasId);
                const el = document.getElementById(canvasId);
                if (!el || !labels.length) return;
                const c = color || PP;
                const bases = baseData.map(Number);
                const filts = filtData.map(Number);
                const fSeg = [];
                const rSeg = [];
                for (let i = 0; i < labels.length; i++) {
                    const b = bases[i] || 0;
                    const f = Math.min(filts[i] || 0, b);
                    fSeg.push(f);
                    rSeg.push(Math.max(0, b - f));
                }
                const max = Math.max(...bases, 1);
                setHWidth(wrapperId, innerId, labels.length);
                el.style.width = '100%';
                el.style.height = '100%';

                C[canvasId] = new Chart(el, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [
                            {
                                label: 'Filtered',
                                data: fSeg,
                                backgroundColor: c,
                                borderRadius: { topLeft: 0, topRight: 0, bottomLeft: 0, bottomRight: 0 },
                                barPercentage: 0.72,
                                categoryPercentage: 0.72,
                                stack: 'z'
                            },
                            {
                                label: 'Context',
                                data: rSeg,
                                backgroundColor: hexAlpha(c, 0.28),
                                borderRadius: { topLeft: 3, topRight: 3, bottomLeft: 0, bottomRight: 0 },
                                barPercentage: 0.72,
                                categoryPercentage: 0.72,
                                stack: 'z'
                            }
                        ]
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        animation: { duration: 500 },
                        plugins: {
                            legend: { display: false },
                            datalabels: {
                                anchor: (ctx) => (ctx.datasetIndex === 0 && fSeg[ctx.dataIndex] > 0 ? 'center' : 'end'),
                                align: (ctx) => (ctx.datasetIndex === 0 && fSeg[ctx.dataIndex] > 0 ? 'center' : 'end'),
                                color: (ctx) => (ctx.datasetIndex === 0 && fSeg[ctx.dataIndex] > 0 ? '#fff' : '#333'),
                                font: { weight: '700', size: 9 }, offset: 2,
                                formatter: (v, ctx) => {
                                    const i = ctx.dataIndex;
                                    if (ctx.datasetIndex === 0 && fSeg[i] > 0) return fSeg[i].toLocaleString();
                                    return '';
                                }
                            }
                        },
                        scales: {
                            x: { grid: { display: false }, ticks: { maxRotation: 90, minRotation: 90, font: { size: 9 } } },
                            y: {
                                stacked: true,
                                display: false,
                                max: max * 1.2,
                                beginAtZero: true
                            }
                        },
                        onClick: (event, elements, chart) => {
                            handleChartClick(canvasId, chart, elements);
                        }
                    }
                });
            }

            // Donut
            function renderDonut(labels, data, colors) {
                destroyC('cDonut');
                const el = document.getElementById('cDonut');
                if (!el || !data.length) return;

                C['cDonut'] = new Chart(el, {
                    type: 'doughnut',
                    data: {
                        labels: labels,
                        datasets: [{
                            data: data,
                            backgroundColor: donutColorsBySelection('cDonut', labels, colors),
                            borderWidth: 2,
                            borderColor: '#fff'
                        }]
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        cutout: '62%',
                        plugins: {
                            legend: { display: false },
                            datalabels: {
                                display: (ctx) => Number(ctx.dataset.data[ctx.dataIndex]) > 0,
                                anchor: 'center', align: 'center',
                                color: '#fff', font: { weight: '700', size: 9 },
                                formatter: (v) => (Number(v) > 0 ? Number(v).toLocaleString() : '')
                            }
                        },
                        onClick: (event, elements, chart) => {
                            handleChartClick('cDonut', chart, elements);
                        }
                    }
                });

                const legendHtml = labels.map((l, i) =>
                    `<span style="display:inline-flex;align-items:center;gap:3px;margin:1px 4px;">
                        <span style="width:8px;height:8px;border-radius:50%;background:${colors[i]};display:inline-block;"></span>${l}
                    </span>`).join('');
                $('#donutLegend').html(legendHtml);
            }

            // Line / area chart
            function renderLine(canvasId, labels, data, color) {
                destroyC(canvasId);
                const el = document.getElementById(canvasId);
                if (!el) return;

                // Reset intrinsic sizes to prevent chart drift upon repetitive redraws
                el.style.width = '100%';
                el.style.height = '100%';
                el.removeAttribute('width');
                el.removeAttribute('height');

                C[canvasId] = new Chart(el, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                            data: data,
                            borderColor: activeSelection ? hexAlpha(color || PP, 0.45) : (color || PP),
                            backgroundColor: activeSelection ? hexAlpha(color || PP, 0.08) : hexAlpha(color || PP, 0.18),
                            borderWidth: 2, fill: true, tension: 0.35,
                            pointBackgroundColor: activeSelection ? hexAlpha(color || PP, 0.45) : (color || PP),
                            pointRadius: 4, pointHoverRadius: 6
                        }]
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        animation: { duration: 500 },
                        plugins: {
                            legend: { display: false },
                            datalabels: {
                                anchor: 'top', align: 'top', color: '#333',
                                font: { weight: '700', size: 9 }, offset: 3,
                                formatter: v => v ? v.toLocaleString() : ''
                            }
                        },
                        scales: {
                            x: { grid: { color: '#eee' }, ticks: { font: { size: 9 } } },
                            y: { display: false, beginAtZero: true }
                        },
                        onClick: (event, elements, chart) => {
                            handleChartClick(canvasId, chart, elements);
                        }
                    }
                });
            }

            function hexAlpha(hex, a) {
                const r = parseInt(hex.slice(1, 3), 16), g = parseInt(hex.slice(3, 5), 16), b = parseInt(hex.slice(5, 7), 16);
                return `rgba(${r},${g},${b},${a})`;
            }

            /* =========================================================
               PAGE 1 LOAD
            ========================================================= */
            function loadPage1(chart_data = {}) {
                setLoading(['kTotal', 'kDelivered', 'kProgress', 'kRejected']);
                $('#bInHouse,#bVendor,#bPromo').text('--');

                const p = params(chart_data);

                $.when(
                    $.get(BASE + '/all-workflow-stats', p),
                    $.get(BASE + '/general-data', p)
                ).done(function (wfAjax, genAjax) {
                    const wfF = wfAjax[0];
                    const dF = genAjax[0];

                    if (!activeSelection) {
                        page1Baseline = { wf: clonePayload(wfF), gen: clonePayload(dF) };
                    }

                    const dB = activeSelection && page1Baseline ? page1Baseline.gen : null;
                    const wfB = activeSelection && page1Baseline ? page1Baseline.wf : null;
                    const useDual = !!(activeSelection && dB && wfB);

                    setVal('kTotal', dF.kpis.total);
                    setVal('kDelivered', dF.kpis.completed);
                    setVal('kProgress', dF.kpis.in_progress);
                    setVal('kRejected', dF.kpis.rejected);

                    const allColors = { 'In-House-statuses': '#5A3E8A', 'Vendor': '#7A53A9', 'Promo': '#CDB5DA' };
                    const donutLabels = [], donutFilt = [], donutFill = [];

                    const lf = page1LeftStatusFocus;
                    const showLeftIH = !lf || lf === String(WF_IH);
                    const showLeftVD = !lf || lf === String(WF_VD);
                    const showLeftPR = !lf || lf === String(WF_PR);

                    wfF.forEach(function (w) {
                        const ln = w.name.toLowerCase();
                        const show = !currentWf ||
                            (currentWf === WF_IH && ln.includes('house')) ||
                            (currentWf === WF_VD && ln.includes('vendor')) ||
                            (currentWf === WF_PR && ln.includes('promo'));

                        const wBase = useDual ? wfB.find(x => x.name === w.name) : null;

                        if (ln.includes('house')) {
                            if (!showLeftIH) {
                                clearLeftStatusChart('In-House-statuses');
                            } else if (useDual && wBase) {
                                const al = alignStatusItems(wBase.items || [], w.items || []);
                                if (al.hasDiff) {
                                    renderHBarDual('In-House-statuses', al.labels, al.baseData, al.filtData, PP);
                                } else {
                                    renderHBar('In-House-statuses', w.items);
                                }
                            } else {
                                renderHBar('In-House-statuses', w.items);
                            }
                            if (show) {
                                donutLabels.push('In-House-statuses');
                                donutFilt.push(w.total);
                                donutFill.push(allColors['In-House-statuses']);
                            }
                        }
                        if (ln.includes('vendor')) {
                            if (!showLeftVD) {
                                clearLeftStatusChart('Vendor-statuses');
                            } else if (useDual && wBase) {
                                const al = alignStatusItems(wBase.items || [], w.items || []);
                                if (al.hasDiff) {
                                    renderHBarDual('Vendor-statuses', al.labels, al.baseData, al.filtData, PP);
                                } else {
                                    renderHBar('Vendor-statuses', w.items);
                                }
                            } else {
                                renderHBar('Vendor-statuses', w.items);
                            }
                            if (show) {
                                donutLabels.push('Vendor');
                                donutFilt.push(w.total);
                                donutFill.push(allColors['Vendor']);
                            }
                        }
                        if (ln.includes('promo')) {
                            if (!showLeftPR) {
                                clearLeftStatusChart('Promo-statuses');
                            } else if (useDual && wBase) {
                                const al = alignStatusItems(wBase.items || [], w.items || []);
                                if (al.hasDiff) {
                                    renderHBarDual('Promo-statuses', al.labels, al.baseData, al.filtData, PP);
                                } else {
                                    renderHBar('Promo-statuses', w.items);
                                }
                            } else {
                                renderHBar('Promo-statuses', w.items);
                            }
                            if (show) {
                                donutLabels.push('Promo');
                                donutFilt.push(w.total);
                                donutFill.push(allColors['Promo']);
                            }
                        }
                    });

                    if (dF.workflow_totals) {
                        const wt = dF.workflow_totals;
                        $('#bInHouse').text((!currentWf || currentWf === WF_IH) ? wt.in_house.toLocaleString() : '--');
                        $('#bVendor').text((!currentWf || currentWf === WF_VD) ? wt.vendor.toLocaleString() : '--');
                        $('#bPromo').text((!currentWf || currentWf === WF_PR) ? wt.promo.toLocaleString() : '--');
                    }

                    renderDonut(donutLabels, donutFilt, donutFill);

                    const appsF = [...(dF.crs_per_app || [])].sort((a, b) => b.count - a.count);
                    if (useDual && dB) {
                        const alApp = alignToFilteredOrder(dB.crs_per_app || [], appsF, 'application', 'count');
                        if (alApp.hasDiff) {
                            renderVBarDual('cTargeted', 'wrapTargeted', 'wrapTargetedInner',
                                alApp.labels, alApp.baseData, alApp.filtData, PP);
                        } else {
                            renderVBar('cTargeted', 'wrapTargeted', 'wrapTargetedInner',
                                appsF.map(i => i.application), appsF.map(i => i.count), PP);
                        }
                        const catsF = [...(dF.crs_per_category || [])].sort((a, b) => b.count - a.count);
                        const alCat = alignToFilteredOrder(dB.crs_per_category || [], catsF, 'category', 'count');
                        if (alCat.hasDiff) {
                            renderVBarDual('cCategory', 'wrapCategory', 'wrapCategoryInner',
                                alCat.labels, alCat.baseData, alCat.filtData, PP_DK);
                        } else {
                            renderVBar('cCategory', 'wrapCategory', 'wrapCategoryInner',
                                catsF.map(i => i.category), catsF.map(i => i.count), PP_DK);
                        }
                        const deptsF = [...(dF.crs_per_department || [])].sort((a, b) => b.count - a.count);
                        const alDep = alignToFilteredOrder(dB.crs_per_department || [], deptsF, 'department', 'count');
                        if (alDep.hasDiff) {
                            renderVBarDual('cDepartment', 'wrapDept', 'wrapDeptInner',
                                alDep.labels, alDep.baseData, alDep.filtData, '#6B46AB');
                        } else {
                            renderVBar('cDepartment', 'wrapDept', 'wrapDeptInner',
                                deptsF.map(i => i.department), deptsF.map(i => i.count), '#6B46AB');
                        }
                    } else {
                        renderVBar('cTargeted', 'wrapTargeted', 'wrapTargetedInner',
                            appsF.map(i => i.application), appsF.map(i => i.count), PP);
                        const cats = dF.crs_per_category || [];
                        renderVBar('cCategory', 'wrapCategory', 'wrapCategoryInner',
                            cats.map(i => i.category), cats.map(i => i.count), PP_DK);
                        const depts = dF.crs_per_department || [];
                        renderVBar('cDepartment', 'wrapDept', 'wrapDeptInner',
                            depts.map(i => i.department), depts.map(i => i.count), '#6B46AB');
                    }
                });
            }

            /* =========================================================
               PAGE 2 LOAD
            ========================================================= */
            function loadPage2() {
                setLoading(['p2kTotal', 'p2kDelivered', 'p2kRejected', 'p2kProgress']);

                $.get(BASE + '/detailed-data', params(), function (d) {
                    setVal('p2kTotal', d.kpis.total);
                    setVal('p2kDelivered', d.kpis.completed);
                    setVal('p2kRejected', d.kpis.rejected);
                    setVal('p2kProgress', d.kpis.in_progress);

                    // LEFT: per-unit by workflow
                    renderHBar('cP2_InHouse', d.unit_breakdown ? d.unit_breakdown.in_house : []);
                    renderHBar('cP2_Vendor', d.unit_breakdown ? d.unit_breakdown.vendor : []);
                    renderHBar('cP2_Promo', d.unit_breakdown ? d.unit_breakdown.promo : []);

                    // Line charts
                    renderLine('cCreated',
                        d.created_per_month.map(i => fmtMonth(i.month)),
                        d.created_per_month.map(i => i.total), PP);
                    renderLine('cDelivered',
                        d.delivered_per_month.map(i => fmtMonth(i.month)),
                        d.delivered_per_month.map(i => i.total), PP_DK);

                    // Per-unit vertical bar
                    loadP2PerUnit(d.crs_per_unit);

                    // Group buttons
                    if (d.all_groups && d.all_groups.length) {
                        const btns = d.all_groups.map(g =>
                            `<button class="grp-btn${currentGroup == g.id ? ' active' : ''}" data-gid="${g.id}">${g.name}</button>`
                        ).join('');
                        $('#grpBtnArea').html(btns);
                    }
                });
            }

            function loadP2PerUnit(preloaded) {
                if (preloaded !== undefined) {
                    renderPerUnit(preloaded);
                    return;
                }
                // Reload with status filter applied
                $.get(BASE + '/detailed-data', params(), function (d) {
                    renderPerUnit(d.crs_per_unit);
                });
            }

            function renderPerUnit(unitData) {
                destroyC('cPerUnit');
                const el = document.getElementById('cPerUnit');
                if (!el) return;
                // Enforce fixed height to match the locked container — prevents chart shifting
                el.style.height = '160px';
                el.style.width = '100%';
                el.setAttribute('height', 160);
                el.removeAttribute('width');
                if (!unitData || !unitData.length) return;
                renderVBar('cPerUnit', 'wrapPerUnit', 'wrapPerUnitInner',
                    unitData.map(i => i.group), unitData.map(i => i.count), PP);
            }

            /* =========================================================
               PAGE 3 LOAD (In-Progress SLAs)
            ========================================================= */
            function loadPage3() {
                setLoading(['p3kTotal', 'p3kInHouse', 'p3kVendor', 'p3kPromo']);

                $.get(BASE + '/page3-data', params(), function (d) {
                    setVal('p3kTotal', d.kpis.total);
                    setVal('p3kInHouse', d.kpis.in_house);
                    setVal('p3kVendor', d.kpis.vendor);
                    setVal('p3kPromo', d.kpis.promo);

                    // Chart 1: In-Progress CRs By Status
                    renderVBar('cP3Status', 'wrapP3Status', 'wrapP3StatusInner',
                        d.crs_per_status.map(i => i.status_name),
                        d.crs_per_status.map(i => i.count), PP);

                    // Chart 2: In-Progress SLA Aging
                    renderVBar('cP3Aging', 'wrapP3Aging', 'wrapP3AgingInner',
                        d.crs_aging.map(i => i.bucket),
                        d.crs_aging.map(i => parseInt(i.count)), PP_DK);

                    // Group buttons (Left Sidebar)
                    if (d.all_groups && d.all_groups.length) {
                        const btns = d.all_groups.map(g =>
                            `<button class="p3-grp-btn${currentGroup == g.id ? ' active' : ''}" data-gid="${g.id}">${g.name}</button>`
                        ).join('');
                        $('#p3GrpCol').html(btns);
                    } else {
                        $('#p3GrpCol').html('<span style="font-size:11px;color:#888;">No active groups</span>');
                    }
                });
            }

            /* =========================================================
               INITIAL LOAD
            ========================================================= */
            loadPage1();
        });
    </script>
@endpush
