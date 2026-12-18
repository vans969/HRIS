<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<?php
$months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
$departmentColors = ['#9AFF86', '#BF90EF', '#F58000', '#86CFF6'];
$distributionColors = ['#2C65EB', '#713EB9', '#0D7768', '#FF5700', '#D80E56'];
$timelineColors = ['#2C65EB', '#00BA8C', '#FFC858', '#FF5700', '#D80E56'];
?>

<style>
    .main.hris-dashboard-page,
    .hris-dashboard-page>main {
        background: #18191B !important;
    }

    .hris-dashboard {
        --panel: #161717;
        --muted: #A9ADB7;
        color: #EDEEF0;
        padding: 0 5px 28px;
    }

    .hris-dashboard h1,
    .hris-dashboard h2,
    .hris-dashboard p {
        margin: 0;
    }

    .hris-dashboard h1 {
        font-size: 23px;
        font-weight: 600;
    }

    .hris-dashboard h2 {
        font-size: 15px;
        font-weight: 400;
    }

    .hris-dashboard p {
        color: var(--muted);
        font-size: 12px;
    }

    .hris-year {
        border: 1px solid var(--Border, #292B30);
        border-radius: 4px;
        padding: 7px 13px;
        font-size: 13px;
        background: var(--panel);
    }

    .hris-card {
        background: var(--panel);
        color: inherit;
        border: 1px solid var(--Border, #292B30);
        border-radius: 9px;
        padding: 16px;
        min-width: 0;
    }

    .hris-total {
        background: linear-gradient(110deg, #181C20, #18191B);
        padding: 13px;
    }

    .hris-total h2 {
        font-size: 13px;
    }

    .hris-total strong {
        display: block;
        font-size: 30px;
        line-height: 1.2;
        margin: 9px 0 5px;
    }

    .hris-total img {
        width: 18px;
        height: 18px;
    }

    .hris-total-icon {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-right: 10px;
        vertical-align: middle;
        border-radius: 8px;
        background: #2C65EB1A;
    }

    .hris-total-manpower .hris-total-icon {
        background: #00BA8C1A;
    }

    .hris-unit {
        margin-top: 18px !important;
        font-size: 10px !important;
    }

    .hris-chart {
        position: relative;
        height: 245px;
        margin-top: 4px;
    }

    .hris-timeline-chart {
        height: 255px;
        margin-top: 6px;
    }

    .hris-distribution {
        display: grid;
        grid-template-columns: 94px minmax(0, 1fr);
        gap: 12px;
        align-items: center;
        min-height: 110px;
        margin-top: 9px;
    }

    .hris-donut {
        position: relative;
        width: 92px;
        height: 92px;
    }

    .hris-distribution ul {
        display: grid;
        gap: 6px;
        margin: 0;
        padding: 0;
    }

    .hris-distribution button {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 5px;
        width: 100%;
        padding: 0;
        color: inherit;
        font: inherit;
        background: transparent;
        border: 0;
        text-align: left;
    }

    .hris-distribution button[aria-pressed="false"] {
        opacity: .6;
        text-decoration: line-through;
    }

    .hris-swatch {
        display: inline-block;
        width: 9px;
        height: 9px;
        border-radius: 50%;
        margin-right: 4px;
    }

    .hris-distribution li {
        display: flex;
        justify-content: space-between;
        gap: 5px;
        color: var(--muted);
        font-size: 11px;
    }

    .hris-distribution li b {
        color: #EDEEF0;
        font-weight: 400;
    }
</style>

<section class="hris-dashboard" aria-label="HR Dashboard">
    <header class="d-flex justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1>Dashboard</h1>
            <p>Track HR activity and requests in one place.</p>
        </div>
        <span class="hris-year"><?= esc($dashboardYear) ?></span>
    </header>

    <div class="row gx-3 gy-4">
        <div class="col-12 col-md-6">
            <article class="card hris-card hris-total h-100 hris-total-manpower">

                <h2 class="d-flex align-items-center gap-2">
                    <img src="<?= base_url('public/assets/icon/dashboard/icon-manpower-request.svg') ?>"
                        style="width:32px; height:32px; object-fit:contain; flex-shrink:0;"
                        alt="">

                    Total Manpower Request
                </h2>

                <strong><?= esc(sprintf('%02d', $totals['manpower'])) ?></strong>
                <p>Completed request</p>

            </article>
        </div>

        <div class="col-12 col-md-6">
            <article class="card hris-card hris-total h-100">

                <h2 class="d-flex align-items-center gap-2">
                    <img src="<?= base_url('public/assets/icon/dashboard/icon-assignment-letter.svg') ?>"
                        style="width:32px; height:32px; object-fit:contain; flex-shrink:0;"
                        alt="">

                    Total Assignment Letters
                </h2>

                <strong><?= esc(sprintf('%02d', $totals['assignment'])) ?></strong>
                <p>Completed request</p>

            </article>
        </div>

        <div class="col-12 col-xl-8">
            <article class="card hris-card h-100">
                <h2>Manpower Request</h2>
                <p class="hris-unit">Total</p>
                <div class="hris-chart">
                    <canvas data-monthly-chart="manpower" role="img" aria-label="Manpower Request"></canvas>
                </div>
            </article>
        </div>

        <div class="col-12 col-xl-4">
            <article class="card hris-card h-100">
                <h2>Timeline hiring</h2>
                <div class="hris-chart hris-timeline-chart">
                    <canvas id="hris-hiring-chart" role="img" aria-label="Timeline hiring"></canvas>
                </div>
            </article>
        </div>

        <div class="col-12 col-xl-6">
            <article class="card hris-card h-100">
                <h2>Assignment Letter Requests</h2>
                <p class="hris-unit">Total</p>
                <div class="hris-chart">
                    <canvas data-monthly-chart="assignment" role="img" aria-label="Assignment Letter Requests"></canvas>
                </div>
            </article>
        </div>

        <div class="col-12 col-xl-6">
            <article class="card hris-card h-100">
                <h2>Assignment Duration</h2>
                <p class="hris-unit">Days</p>
                <div class="hris-chart">
                    <canvas data-monthly-chart="duration" role="img" aria-label="Assignment Duration"></canvas>
                </div>
            </article>
        </div>

        <div class="col-12 col-md-6 col-xl-4">
            <article class="card hris-card h-100">
                <h2>Employee Job Levels</h2>
                <div class="hris-distribution">
                    <div class="hris-donut">
                        <canvas data-employee-chart="job_levels" role="img" aria-label="Employee Job Levels"></canvas>
                    </div>
                    <ul class="list-unstyled mb-0"></ul>
                </div>
            </article>
        </div>

        <div class="col-12 col-md-6 col-xl-4">
            <article class="card hris-card h-100">
                <h2>Employee Tenure</h2>
                <div class="hris-distribution">
                    <div class="hris-donut">
                        <canvas data-employee-chart="tenure" role="img" aria-label="Employee Tenure"></canvas>
                    </div>
                    <ul class="list-unstyled mb-0"></ul>
                </div>
            </article>
        </div>

        <div class="col-12 col-md-6 col-xl-4">
            <article class="card hris-card h-100">
                <h2>Employee Age</h2>
                <div class="hris-distribution">
                    <div class="hris-donut">
                        <canvas data-employee-chart="age" role="img" aria-label="Employee Age"></canvas>
                    </div>
                    <ul class="list-unstyled mb-0"></ul>
                </div>
            </article>
        </div>

        <div class="col-12 col-md-6 col-xl-4">
            <article class="card hris-card h-100">
                <h2>Employee Gender</h2>
                <div class="hris-distribution">
                    <div class="hris-donut">
                        <canvas data-employee-chart="gender" role="img" aria-label="Employee Gender"></canvas>
                    </div>
                    <ul class="list-unstyled mb-0"></ul>
                </div>
            </article>
        </div>

        <div class="col-12 col-md-6 col-xl-4">
            <article class="card hris-card h-100">
                <h2>Employment Status</h2>
                <div class="hris-distribution">
                    <div class="hris-donut">
                        <canvas data-employee-chart="status" role="img" aria-label="Employment Status"></canvas>
                    </div>
                    <ul class="list-unstyled mb-0"></ul>
                </div>
            </article>
        </div>

        <div class="col-12 col-md-6 col-xl-4">
            <article class="card hris-card h-100">
                <h2>Candidate Sources</h2>
                <div class="hris-distribution">
                    <div class="hris-donut">
                        <canvas data-employee-chart="candidate_sources" role="img" aria-label="Candidate Sources"></canvas>
                    </div>
                    <ul class="list-unstyled mb-0"></ul>
                </div>
            </article>
        </div>
    </div>

</section>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.9/dist/chart.umd.min.js"></script>
<script>
    (() => {
        const data = <?= json_encode(compact('months', 'monthlyCharts', 'departments', 'departmentColors', 'hiringTimeline', 'timelineColors', 'employeeCharts', 'distributionColors'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        const monthNames = data.months.map((_, index) =>
            new Intl.DateTimeFormat('en', {
                month: 'long'
            }).format(new Date(2026, index, 1))
        );
        const textColor = '#A9ADB7';
        const tooltip = {
            backgroundColor: '#161717',
            borderColor: '#292B30',
            borderWidth: 1,
            cornerRadius: 5,
            padding: 12,
            boxPadding: 4,
            titleColor: '#EDEEF0',
            bodyColor: '#EDEEF0',
            bodySpacing: 6,
        };
        Chart.defaults.font.family = 'Poppins, sans-serif';

        document.querySelectorAll('[data-monthly-chart]').forEach(canvas => {
            const key = canvas.dataset.monthlyChart;
            const title = canvas.closest('.card').querySelector('h2').textContent;
            new Chart(canvas, {
                type: 'bar',
                data: {
                    labels: data.months,
                    datasets: data.departments.map((label, index) => ({
                        label,
                        data: data.monthlyCharts[key].map(month => month[index]),
                        backgroundColor: data.departmentColors[index],
                        borderColor: '#161717',
                        borderWidth: 1,
                        categoryPercentage: 0.68,
                        barPercentage: 1,
                    })),
                },
                options: {
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false
                    },
                    scales: {
                        x: {
                            stacked: true,
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: textColor,
                                font: {
                                    size: 10
                                }
                            }
                        },
                        y: {
                            stacked: true,
                            min: 0,
                            suggestedMax: key === 'manpower' ? 100 : undefined,
                            grid: {
                                color: '#292B30'
                            },
                            border: {
                                dash: [4, 4]
                            },
                            ticks: {
                                color: textColor,
                                stepSize: key === 'manpower' ? 20 : undefined,
                                precision: 0,
                                font: {
                                    size: 10
                                }
                            },
                        },
                    },
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: textColor,
                                boxWidth: 9,
                                boxHeight: 9,
                                font: {
                                    size: 10
                                }
                            }
                        },
                        tooltip: {
                            ...tooltip,
                            callbacks: {
                                title: () => title,
                                beforeBody: items => 'Total ' + monthNames[items[0].dataIndex] + '   ' +
                                    items.reduce((total, item) => total + item.parsed.y, 0),
                                label: item => item.dataset.label + '   ' + item.formattedValue,
                                labelTextColor: () => '#EDEEF0',
                            },
                        },
                    },
                },
            });
        });

        new Chart(document.getElementById('hris-hiring-chart'), {
            type: 'bar',
            data: {
                labels: Object.keys(data.hiringTimeline),
                datasets: [{
                    data: Object.values(data.hiringTimeline),
                    backgroundColor: data.timelineColors,
                    barPercentage: 0.72
                }],
            },
            options: {
                indexAxis: 'y',
                maintainAspectRatio: false,
                layout: {
                    padding: {
                        right: 30
                    }
                },
                scales: {
                    x: {
                        display: false,
                        min: 0,
                        max: 100
                    },
                    y: {
                        grid: {
                            display: false
                        },
                        border: {
                            display: false
                        },
                        ticks: {
                            color: textColor
                        }
                    },
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        ...tooltip,
                        displayColors: false,
                        callbacks: {
                            label: item => item.parsed.x + '%'
                        }
                    },
                },
            },
            plugins: [{
                id: 'timelinePercentages',
                afterDatasetsDraw(chart) {
                    const {
                        ctx,
                        chartArea
                    } = chart;
                    ctx.save();
                    ctx.fillStyle = textColor;
                    ctx.font = '11px Poppins, sans-serif';
                    ctx.textAlign = 'right';
                    ctx.textBaseline = 'middle';
                    chart.getDatasetMeta(0).data.forEach((bar, index) => {
                        ctx.fillText(chart.data.datasets[0].data[index] + '%', chartArea.right + 28, bar.y);
                    });
                    ctx.restore();
                },
            }],
        });

        document.querySelectorAll('[data-employee-chart]').forEach(canvas => {
            const key = canvas.dataset.employeeChart;
            const distribution = data.employeeCharts[key];
            const labels = Object.keys(distribution);
            const values = Object.values(distribution);
            const colors = key === 'job_levels' ? ['#2C65EB', '#713EB9', '#FF5700', '#D80E56', '#0D7768'] :
                (labels.length <= 3 ? ['#2C65EB', '#0D7768', '#713EB9'] : data.distributionColors);
            const chart = new Chart(canvas, {
                type: 'doughnut',
                data: {
                    labels,
                    datasets: [{
                        data: values,
                        backgroundColor: colors,
                        borderColor: '#161717',
                        borderWidth: 2
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    cutout: '54%',
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            ...tooltip,
                            callbacks: {
                                label: item => item.label + ': ' + item.raw + '%'
                            }
                        },
                    },
                },
            });
            const legend = canvas.closest('.hris-distribution').querySelector('ul');
            labels.forEach((label, index) => {
                const item = document.createElement('li');
                const button = document.createElement('button');
                const caption = document.createElement('span');
                const swatch = document.createElement('i');
                const percent = document.createElement('b');
                swatch.className = 'hris-swatch';
                swatch.style.backgroundColor = colors[index];
                caption.append(swatch, label);
                percent.textContent = values[index] + '%';
                button.type = 'button';
                button.setAttribute('aria-pressed', 'true');
                button.append(caption, percent);
                button.addEventListener('click', () => {
                    chart.toggleDataVisibility(index);
                    button.setAttribute('aria-pressed', String(chart.getDataVisibility(index)));
                    chart.update();
                });
                item.append(button);
                legend.append(item);
            });
        });
    })();
</script>

<?= $this->endSection() ?>