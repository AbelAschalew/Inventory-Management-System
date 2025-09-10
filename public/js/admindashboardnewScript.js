document.querySelector('.alert .close').addEventListener('click', function() {
            this.parentElement.style.display = 'none';
        });
        
        // Make navigation items clickable
        document.querySelectorAll('.nav-item').forEach(item => {
            item.addEventListener('click', function() {
                document.querySelector('.nav-item.active').classList.remove('active');
                this.classList.add('active');
            });
        });


        // Initialize chart
        const ctx = document.getElementById('inventoryChart').getContext('2d');
        const inventoryChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug'],
                datasets: [
                    {
                        label: 'Items In Stock',
                        data: [850, 920, 1020, 980, 1100, 1150, 1200, 1248],
                        backgroundColor: 'rgba(52, 152, 219, 0.7)',
                        borderColor: 'rgba(52, 152, 219, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Items Below Reorder',
                        data: [45, 32, 28, 40, 35, 25, 18, 12],
                        backgroundColor: 'rgba(231, 76, 60, 0.7)',
                        borderColor: 'rgba(231, 76, 60, 1)',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                    },
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                },
                onClick: (e, elements) => {
                    if (elements.length > 0) {
                        const month = inventoryChart.data.labels[elements[0].index];
                        alert(`You clicked on data for ${month}`);
                    }
                }
            }
        });

        // Simulate dynamic data updates
        setInterval(() => {
            // Update chart data
            const newData = inventoryChart.data.datasets[0].data.map(value => {
                return value + Math.floor(Math.random() * 20 - 10);
            });
            inventoryChart.data.datasets[0].data = newData;
            inventoryChart.update();
        }, 5000);
        