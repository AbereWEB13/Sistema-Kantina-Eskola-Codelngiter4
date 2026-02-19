<?= $this->extend("layout\main") ?>
<?= $this->section("content") ?>

<div class="row">

    <!-- Card Produtu -->
    <div class="col-xl-3 col-lg-4 col-sm-6">
        <div class="icon-card mb-30">
            <div class="icon purple">
                <i class="lni lni-package"></i>
            </div>
            <div class="content">
                <h6 class="mb-10">Produtu</h6>
                <h3 class="text-bold mb-10"><?= $total_produto ?></h3>
                <p class="text-sm text-success">
                    <i class="lni"></i>
                    <span class="text-gray"></span>
                </p>
            </div>
        </div>
    </div>

    <!-- Card Order -->
    <div class="col-xl-3 col-lg-4 col-sm-6">
        <div class="icon-card mb-30">
            <div class="icon success">
                <i class="lni lni-cart-full"></i>
            </div>
            <div class="content">
                <h6 class="mb-10">Order</h6>
                <h3 class="text-bold mb-10"><?= $total_order ?></h3>
                <p class="text-sm text-success">
                    <i class="lni"></i>
                    <span class="text-gray"></span>
                </p>
            </div>
        </div>
    </div>

    <!-- Card Kontraktu -->
    <div class="col-xl-3 col-lg-4 col-sm-6">
        <div class="icon-card mb-30">
            <div class="icon warning">
                <i class="lni lni-briefcase"></i>
            </div>
            <div class="content">
                <h6 class="mb-10">Kontraktu</h6>
                <h3 class="text-bold mb-10"><?= $total_kontraktu ?></h3>
                <p class="text-sm text-success">
                    <i class="lni"></i>
                    <span class="text-gray"></span>
                </p>
            </div>
        </div>
    </div>

    <!-- Card Pagamentu -->
    <div class="col-xl-3 col-lg-4 col-sm-6">
        <div class="icon-card mb-30">
            <div class="icon danger">
                <i class="lni lni-coin"></i>
            </div>
            <div class="content">
                <h6 class="mb-10">Pagamentu</h6>
                <h3 class="text-bold mb-10"><?= $total_pagamentu ?></h3>
                <p class="text-sm text-success">
                    <i class="lni"></i>
                    <span class="text-gray"></span>
                </p>
            </div>
        </div>
    </div>

    <!-- Dashboard calendariu -->
    <div class="col-lg-5">
        <div class="card-style calendar-card mb-30">
            <div id="calendar-mini"></div>
        </div>
    </div>

    <!-- Dashboard Chart -->
    <div class="col-lg-7">
        <div class="card-style mb-30">
            <div class="title d-flex flex-wrap align-items-center justify-content-between">
                <div class="left">
                    <h6 class="text-medium mb-2">Dashboard Statistik</h6>
                </div>
            </div>
            <div class="chart" style="height:420px;">
                <canvas id="Chart4"></canvas>
            </div>

        </div>
    </div>
</div>

<script>
    // Grafiku Chart activation
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('Chart4').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Kostumer', 'Kategoria', 'Fatin', 'Produtu', 'Order', 'Kontraktu', 'Pagamentu'],
                datasets: [{
                    label: 'Total Data',
                    data: [
                        <?= (int)$total_customer ?>,
                        <?= (int)$total_kategoria ?>,
                        <?= (int)$total_fatin ?>,
                        <?= (int)$total_produto ?>,
                        <?= (int)$total_order ?>,
                        <?= (int)$total_kontraktu ?>,
                        <?= (int)$total_pagamentu ?>
                    ],
                    backgroundColor: [
                        '#6f42c1',
                        '#198754',
                        '#ffc107',
                        '#dc3545',
                        '#0d6efd',
                        '#fd7e14',
                        '#20c997'
                    ],
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

    });
</script>

<?= $this->endSection() ?>