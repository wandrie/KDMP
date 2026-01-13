const chartElement = document.getElementById('stockChart');

if (chartElement) {
    // Mengambil semua labels dan data secara otomatis dari atribut data
    const labels = ['Sembako', 'Sayuran', 'Pupuk', 'Bibit', 'Gas', 'Daging'];
    const dataValues = labels.map(label =>
        Number(chartElement.getAttribute(`data-${label.toLowerCase()}`)) || 0
    );

    const ctx = chartElement.getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                data: dataValues,
                backgroundColor: ['#3498db', '#2ecc71', '#e74c3c','#56023aff', '#f39c12', '#9b59b6'],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
}
