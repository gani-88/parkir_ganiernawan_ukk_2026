</div> </div> </div> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Inisialisasi Chart jika elemennya ada
    const ctx = document.getElementById('parkingChart');
    if (ctx) {
        new Chart(ctx.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['Mobil', 'Motor', 'Tersedia'],
                datasets: [{
                    data: [25, 45, 30],
                    backgroundColor: ['#4361ee', '#4cc9f0', '#e2e8f0'],
                    borderWidth: 0,
                    hoverOffset: 10
                }]
            },
            options: {
                plugins: { 
                    legend: { 
                        position: 'bottom', 
                        labels: { usePointStyle: true, padding: 20 } 
                    } 
                },
                cutout: '80%',
                responsive: true,
                maintainAspectRatio: false
            }
        });
    }
</script>

</body>
</html>