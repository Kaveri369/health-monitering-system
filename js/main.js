document.addEventListener("DOMContentLoaded", () => {
    
    // Simulate initial sensor values
    let currentBpm = 72;
    let currentSpo2 = 98;
    let currentTemp = 36.5;
    let currentBpSys = 120;
    let currentBpDia = 80;
    let currentResp = 16;
    let currentGl = 100.0;

    // Elements
    const bpmEl = document.getElementById('bpm-val');
    const spo2El = document.getElementById('spo2-val');
    const tempEl = document.getElementById('temp-val');
    const bpsysEl = document.getElementById('bpsys-val');
    const bpdiaEl = document.getElementById('bpdia-val');
    const respEl = document.getElementById('resp-val');
    const glEl = document.getElementById('gl-val');

    // Simulate sensor data fluctuations
    setInterval(() => {
        // BPM fluctuation +/- 2
        let bpmChange = Math.floor(Math.random() * 5) - 2;
        currentBpm = Math.max(60, Math.min(100, currentBpm + bpmChange));
        if(bpmEl) bpmEl.textContent = currentBpm;

        // SpO2 fluctuation
        if (Math.random() > 0.9) {
            let spo2Change = Math.floor(Math.random() * 3) - 1;
            currentSpo2 = Math.max(90, Math.min(100, currentSpo2 + spo2Change));
            if(spo2El) spo2El.textContent = currentSpo2;
        }

        // Temp fluctuation +/- 0.1
        if (Math.random() > 0.7) {
            let tempChange = (Math.random() * 0.2) - 0.1;
            currentTemp = Math.max(36.0, Math.min(38.0, currentTemp + tempChange));
            if(tempEl) tempEl.textContent = currentTemp.toFixed(1);
        }
        
        // New Vitals Simulation
        if (Math.random() > 0.7) {
            currentBpSys = Math.max(100, Math.min(140, currentBpSys + (Math.floor(Math.random() * 3) - 1)));
            if(bpsysEl) bpsysEl.textContent = currentBpSys;
        }
        if (Math.random() > 0.7) {
            currentBpDia = Math.max(60, Math.min(90, currentBpDia + (Math.floor(Math.random() * 3) - 1)));
            if(bpdiaEl) bpdiaEl.textContent = currentBpDia;
        }
        if (Math.random() > 0.8) {
            currentResp = Math.max(12, Math.min(22, currentResp + (Math.floor(Math.random() * 3) - 1)));
            if(respEl) respEl.textContent = currentResp;
        }
        if (Math.random() > 0.9) {
            currentGl = Math.max(80.0, Math.min(130.0, currentGl + (Math.random() * 1.5 - 0.5)));
            if(glEl) glEl.textContent = currentGl.toFixed(1);
        }
    }, 2000);

    // Initialize Chart.js for ECG simulation
    const ctx = document.getElementById('ecgChart').getContext('2d');
    
    // Create gradient for chart fill
    let gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(6, 182, 212, 0.5)'); // Cyan
    gradient.addColorStop(1, 'rgba(6, 182, 212, 0.0)');

    const maxDataPoints = 50;
    const initialData = Array.from({length: maxDataPoints}, () => 0);

    const ecgChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: Array.from({length: maxDataPoints}, (_, i) => i),
            datasets: [{
                label: 'Real-time Signal (mV)',
                data: initialData,
                borderColor: '#06b6d4',
                backgroundColor: gradient,
                borderWidth: 2,
                pointRadius: 0, // hide points for a cleaner wave look
                tension: 0.4, // smooth curve
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: {
                duration: 0 // turn off animation for real-time scrolling effect
            },
            scales: {
                x: {
                    display: false // hide x axis completely for continuous scroll
                },
                y: {
                    min: -2,
                    max: 5,
                    grid: {
                        color: 'rgba(255, 255, 255, 0.05)'
                    },
                    ticks: {
                        color: '#94a3b8'
                    }
                }
            },
            plugins: {
                legend: {
                    display: false // hide legend
                },
                tooltip: {
                    enabled: false // disable tooltips for performance on live chart
                }
            }
        }
    });

    // Simulate ECG wave generation
    let tick = 0;
    setInterval(() => {
        tick += 0.5;
        
        // Complex wave simulation (baseline + small noise + PQRST complex occasionally)
        let newPoint = Math.sin(tick) * 0.2; // Baseline noise
        
        // Simulate a heartbeat peak (QRS complex) every ~10 ticks
        if (tick % 10 < 0.5) {
            newPoint = 4.0; // R peak
        } else if (tick % 10 >= 0.5 && tick % 10 < 1.0) {
            newPoint = -1.5; // S dip
        } else if (tick % 10 > 2.0 && tick % 10 < 3.0) {
            newPoint = Math.sin((tick % 10) * Math.PI) * 1.2; // T wave
        } else if (tick % 10 > 8.5 && tick % 10 < 9.5) {
            newPoint = Math.sin((tick % 10) * Math.PI) * 0.8; // P wave
        }

        // Add small random noise
        newPoint += (Math.random() * 0.4) - 0.2;

        // Shift data correctly
        const data = ecgChart.data.datasets[0].data;
        data.push(newPoint);
        data.shift(); // remove oldest

        // Update chart
        ecgChart.update();
    }, 100); // Fast update for smooth scroll, adjust based on desired speed
    
    // UI Interaction - Sidebar nav
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            // Only prevent default if the href is exactly "#"
            if (link.getAttribute('href') === '#') {
                e.preventDefault();
                navLinks.forEach(l => l.classList.remove('active'));
                link.classList.add('active');
            }
        });
    });
});
