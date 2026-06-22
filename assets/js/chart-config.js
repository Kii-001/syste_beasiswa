// Chart.js configuration for dashboard

// Default chart options
const defaultChartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            position: 'bottom',
            labels: {
                usePointStyle: true,
                padding: 20
            }
        }
    }
};

// Color palettes
const chartColors = {
    blue: '#0d6efd',
    green: '#198754',
    red: '#dc3545',
    yellow: '#ffc107',
    purple: '#6f42c1',
    orange: '#fd7e14',
    teal: '#20c997',
    pink: '#d63384'
};

// Create doughnut chart
function createDoughnutChart(ctx, data, labels, colors) {
    return new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                data: data,
                backgroundColor: colors || [chartColors.green, chartColors.red],
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            ...defaultChartOptions,
            cutout: '70%',
            plugins: {
                ...defaultChartOptions.plugins,
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        padding: 20
                    }
                }
            }
        }
    });
}

// Create bar chart
function createBarChart(ctx, data, labels, label, colors) {
    return new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: label || 'Data',
                data: data,
                backgroundColor: colors || chartColors.blue,
                borderColor: colors || chartColors.blue,
                borderWidth: 1
            }]
        },
        options: {
            ...defaultChartOptions,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
}

// Create line chart
function createLineChart(ctx, data, labels, label, colors) {
    return new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: label || 'Data',
                data: data,
                borderColor: colors || chartColors.blue,
                backgroundColor: colors ? colors + '33' : chartColors.blue + '33',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            ...defaultChartOptions,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
}

// Create pie chart
function createPieChart(ctx, data, labels, colors) {
    return new Chart(ctx, {
        type: 'pie',
        data: {
            labels: labels,
            datasets: [{
                data: data,
                backgroundColor: colors || [
                    chartColors.blue,
                    chartColors.green,
                    chartColors.yellow,
                    chartColors.red,
                    chartColors.purple
                ],
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            ...defaultChartOptions,
            plugins: {
                ...defaultChartOptions.plugins,
                legend: {
                    position: 'right',
                    labels: {
                        usePointStyle: true,
                        padding: 20
                    }
                }
            }
        }
    });
}

// Update chart data
function updateChart(chart, newData, newLabels) {
    chart.data.datasets[0].data = newData;
    if (newLabels) {
        chart.data.labels = newLabels;
    }
    chart.update();
}

// Chart animation options
const chartAnimations = {
    duration: 1000,
    easing: 'easeInOutQuart'
};

// Function to fetch chart data from API
async function fetchChartData(url) {
    try {
        const response = await fetch(url);
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return await response.json();
    } catch (error) {
        console.error('Error fetching chart data:', error);
        return null;
    }
}

// Auto resize charts on window resize
function setupChartResize(chart) {
    window.addEventListener('resize', function() {
        chart.resize();
    });
}