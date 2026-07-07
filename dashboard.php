<?php
session_start();
if (!isset($_SESSION['user'])) {
    $_SESSION['user'] = ['username' => 'demo'];
}
$username = htmlspecialchars($_SESSION['user']['username']);
?>
<!doctype html>
<html lang="el">

<head>
    <meta charset="utf-8">
    <title>Dashboard Μετρήσεων</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
   

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            background: #e5e7eb;
            min-height: 100vh;
            overflow-y: auto;
        }
		

        .top {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 90px;
    background: linear-gradient(135deg, #0c1529, #182b45); 
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 35px;
    box-sizing: border-box;
    z-index: 999;
    box-shadow: 0 3px 8px rgba(0,0,0,0.3);
	
} 
.top-left {
    display: flex;
    flex-direction: column;
    color: #ffffff;
}
.alerts {
    max-width: 650px;   
    width: fit-content;
}
.alerts {
    background: #ffe8a1;      
    color: #664d03;           
    border-left: 6px solid #ffcc00;
}




.top-left .title {
    font-size: 26px;
    font-weight: bold;
}

.top-left .subtitle {
    font-size: 14px;
    opacity: 0.85;
    margin-top: 4px;
}

.top-right {
    display: flex;
    align-items: center;
    gap: 20px;
    color: #ffffff;
    font-size: 15px;
}

        .top-left {
    display: flex;
    flex-direction: column;
    color: #ffffff;
}

        .logout-btn {
    text-decoration: none;
    padding: 8px 18px;
    border-radius: 20px;
    border: 1px solid #ffffff;
    color: white;
    background: transparent;
    cursor: pointer;
    transition: 0.25s ease;
}
.logout-btn:hover {
    background: white;
    color: #0c1529;
}

        .content {
            padding: 110px 60px 40px 60px;
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        canvas {
            background: white;
            border-radius: 12px;
            width: 650px !important;
            height: 320px !important;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.15);
        }

        #latest {
            color: #000000;
            font-weight: bold;
            font-size: 1.05em;
        }

        table {
            width: 750px;
            background: white;
            border-radius: 10px;
            border-collapse: collapse;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0,0,0,0.2);
        }


        table th {
            background: #0c1529;
            color: white;
            padding: 10px;
        }

        table td {
            padding: 8px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        .export-btns {
            margin-top: 10px;
            display: flex;
            gap: 10px;
        }

        .export-btns button {
            padding: 7px 15px;
            background: #0c1529;
            color: white;
            border-radius: 8px;
            border: none;
            cursor: pointer;
        }

        .status-bar {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-top: 5px;
        }

        .status-btn {
            padding: 6px 14px;
            border-radius: 16px;
            border: none;
            font-weight: bold;
            cursor: default;
            color: white;
        }

        .status-online {
            background: #28a745;
        }

        .status-offline {
            background: #dc3545;
        }

        .trend-boxes {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 8px;
        }

        .trend-item {
            background: white;
            border-radius: 8px;
            padding: 6px 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.15);
            font-size: 0.9em;
        }

        .trend-label {
            font-weight: bold;
        }

        .trend-up {
            color:  #000000;
        }
        .trend-down {
            color:  #000000;
        }
        .trend-stable {
            color:  #000000;
        }

        .alerts {
            margin-top: 10px;
            padding: 8px 10px;
            border-radius: 8px;
            background: #fff3cd;
            color: #856404;
            display: none;
            box-shadow: 0 2px 6px rgba(0,0,0,0.15);
        }




        .alerts.danger {
            background: #f8d7da;
            color: #721c24;
        }

        .alerts ul {
            margin: 0;
            padding-left: 20px;
        }
		.table-wrapper {
    width: 750px;          
    margin-top: 30px;      
}
.table-title {
    font-size: 20px;
    font-weight: 600;
    color: #0c1529;
    text-align: center;
    margin: 0 0 8px 0;
    letter-spacing: 0.4px;
}


		
    </style>
</head>

<body>

    <div class="top">
    <div class="top-left">
        <div class="title">Air Quality System</div>
        <div class="subtitle">Παρακολούθηση ποιότητας αέρα εσωτερικού χώρου</div>
    </div>

    <div class="top-right">
        <span>Συνδεδεμένος: <?= $username ?></span>
        <a href="logout.php" class="logout-btn">Αποσύνδεση</a>
    </div>
</div>


    <div class="content">

       

        <div class="status-bar">
            <button id="statusBtn" class="status-btn status-offline">OFFLINE</button>
            <span id="statusInfo" style="font-size:0.9em;color:#003366;">
                Καμία πρόσφατη μέτρηση.
            </span>
        </div>

        <canvas id="chartTemp"></canvas>
        <canvas id="chartHum"></canvas>
        <canvas id="chartGas"></canvas>

        

        <div class="trend-boxes">
            <div class="trend-item">
                <span class="trend-label">Θερμοκρασία:</span>
                <span id="trendTemp" class="trend-stable">–</span>
            </div>
            <div class="trend-item">
                <span class="trend-label">Υγρασία:</span>
                <span id="trendHum" class="trend-stable">–</span>
            </div>
            <div class="trend-item">
                <span class="trend-label">CO:</span>
                <span id="trendGas" class="trend-stable">–</span>
            </div>
        </div>

        <div id="alertsBox" class="alerts">
            <strong>Προειδοποιήσεις:</strong>
            <ul id="alertsList"></ul>
        </div>
        <div class="table-wrapper">
        <h3 class="table-title">Πίνακας πρόσφατων μετρήσεων</h3>

        <table id="measureTable">
            <thead>
                <tr>
                    <th>Ημερομηνία</th>
                    <th>Ώρα</th>
                    <th>Θερμοκρασία</th>
                    <th>Υγρασία</th>
                    <th>CO</th>
                </tr>
            </thead>
            <tbody id="tableBody"></tbody>
        </table>
		</div>

    
	<div class="export-btns">
    <button onclick="window.location.href='export_page.php'">
        Export
    </button>
    </div>



    </div>

    <script>
        /* === CHARTS === */

        const ctxT = document.getElementById('chartTemp').getContext('2d');
        const ctxH = document.getElementById('chartHum').getContext('2d');
        const ctxG = document.getElementById('chartGas').getContext('2d');

        const commonOptions = {
            responsive: false,
            maintainAspectRatio: false,
            scales: {
                x: {
                    offset: true,
                    ticks: {
                        maxTicksLimit: 8,
                        autoSkip: true,
                        maxRotation: 0,
                        minRotation: 0,
                        padding: 10
                    }
                },
                y: {
                    grace: '10%',
                    ticks: { padding: 10 }
                }
            }
        };

        const chartTemp = new Chart(ctxT, {
            type: 'line',
            data: { labels: [], datasets: [{
                label: 'Θερμοκρασία (°C)',
                data: [],
                borderColor: '#0b76ff',
                backgroundColor: 'rgba(11,118,255,0.15)',
                tension: 0.25,
                fill: true,
                pointRadius: 2
            }]},
            options: commonOptions
        });

        const chartHum = new Chart(ctxH, {
            type: 'line',
            data: { labels: [], datasets: [{
                label: 'Υγρασία (%)',
                data: [],
                borderColor: '#8e44ad',
                backgroundColor: 'rgba(142, 68, 173, 0.15)',
                tension: 0.25,
                fill: true,
                pointRadius: 2
            }]},
            options: commonOptions
        });

        const chartGas = new Chart(ctxG, {
            type: 'line',
            data: { labels: [], datasets: [{
                label: 'CO (ppm)',
                data: [],
                borderColor: '#cc0000',
                backgroundColor: 'rgba(255,50,50,0.15)',
                tension: 0.25,
                fill: true,
                pointRadius: 2
            }]},
            options: commonOptions
        });

    

        function setStatus(online, lastTs) {
            const btn = document.getElementById('statusBtn');
            const info = document.getElementById('statusInfo');

            if (!online) {
                btn.classList.remove('status-online');
                btn.classList.add('status-offline');
                btn.textContent = 'OFFLINE';
                info.textContent = 'Καμία πρόσφατη μέτρηση από τον κόμβο.';
                return;
            }

            btn.classList.remove('status-offline');
            btn.classList.add('status-online');
            btn.textContent = 'ONLINE';

            if (lastTs) {
                const d = new Date(lastTs);
                info.textContent = 'Τελευταία επικοινωνία: ' + d.toLocaleTimeString('el-GR');
            } else {
                info.textContent = 'Ο κόμβος είναι online.';
            }
        }

        function getTrend(values, upThreshold, downThreshold) {
            if (!values || values.length < 5) {
                return { text: 'Λίγα δεδομένα', cls: 'trend-stable' };
            }

            const last = values.slice(-5);
            const avg1 = (last[0] + last[1]) / 2;
            const avg2 = (last[3] + last[4]) / 2;
            const diff = avg2 - avg1;

            if (diff > upThreshold) {
                return { text: '↗ Άνοδος', cls: 'trend-up' };
            } else if (diff < -downThreshold) {
                return { text: '↘ Πτώση', cls: 'trend-down' };
            } else {
                return { text: 'Σταθερές μετρήσεις ', cls: 'trend-stable' };
            }
        }

        function updateTrends(data) {
            const temps = data.map(r => r.temperature).filter(v => v !== null);
            const hums  = data.map(r => r.humidity).filter(v => v !== null);
            const gases = data.map(r => r.CO).filter(v => v !== null);

            const tTrend = getTrend(temps, 1.0, 1.0);
            const hTrend = getTrend(hums, 5.0, 5.0);
            const gTrend = getTrend(gases, 50.0, 50.0);

            const tEl = document.getElementById('trendTemp');
            const hEl = document.getElementById('trendHum');
            const gEl = document.getElementById('trendGas');

            [tEl, hEl, gEl].forEach(el => {
                el.classList.remove('trend-up', 'trend-down', 'trend-stable');
            });

            tEl.textContent = tTrend.text;
            tEl.classList.add(tTrend.cls);

            hEl.textContent = hTrend.text;
            hEl.classList.add(hTrend.cls);

            gEl.textContent = gTrend.text;
            gEl.classList.add(gTrend.cls);
        }

        function updateAlerts(last) {
            const box = document.getElementById('alertsBox');
            const list = document.getElementById('alertsList');
            list.innerHTML = '';
            box.classList.remove('danger');

            if (!last) {
                box.style.display = 'none';
                return;
            }

            const alerts = [];

            if (last.temperature !== null) {
    if (last.temperature >= 35) {
        alerts.push('Πολύ υψηλή θερμοκρασία (' + last.temperature + ' °C)');
    } else if (last.temperature >= 30) {
        alerts.push('Αυξημένη θερμοκρασία (' + last.temperature + ' °C)');
    } else if (last.temperature <= 15) {
        alerts.push('Μειωμένη θερμοκρασία (' + last.temperature + ' °C)');
    }
}


          if (last.humidity !== null) {
    if (last.humidity >= 80) {
        alerts.push('Πολύ υψηλή υγρασία (' + last.humidity + ' %)');
    } else if (last.humidity >= 70) {
        alerts.push('Αυξημένη υγρασία (' + last.humidity + ' %)');
    } else if (last.humidity <= 30) {
        alerts.push('Μειωμένη υγρασία (' + last.humidity + ' %)');
    }
}

   if (last.CO !== null) {

    if (last.CO >= 50) {
        alerts.push('Πολύ υψηλά επίπεδα συγκέντρωσης CO (' + last.CO + ' ppm)');
    }
    else if (last.CO >= 20) {
        alerts.push('Αυξημένα επίπεδα συγκέντρωσης CO (' + last.CO + ' ppm)');
    }
    else if (last.CO <= 20) {
        alerts.push('χαμηλά επίπεδα συγκέντρωσης CO (' + last.CO + ' ppm)');
		
		
		
    }
}


            if (alerts.length === 0) {
                box.style.display = 'none';
                return;
            }

            alerts.forEach(a => {
                const li = document.createElement('li');
                li.textContent = a;
                list.appendChild(li);
            });

            if (
                last.temperature >= 35 ||
                last.humidity >= 80 ||
                last.CO >= 40
            ) {
                box.classList.add('danger');
            }

            box.style.display = 'block';
        }

        /* === LOAD DATA === */

        let last20 = [];

        async function loadData() {
            try {
                const res = await fetch('api.php?action=get&limit=20');
                const json = await res.json();
                if (json.status !== 'ok') {
                    setStatus(false);
                    return;
                }

                if (!json.data || json.data.length === 0) {
                    last20 = [];
                    setStatus(false);
                    document.getElementById('latest').textContent = 'Δεν υπάρχουν μετρήσεις.';
                    updateTrends([]);
                    updateAlerts(null);
                    document.getElementById('tableBody').innerHTML = '';
                    return;
                }

                last20 = json.data;

                const labels = json.data.map(d => {
                    return new Date(d.ts).toLocaleTimeString('el-GR');
                });

                chartTemp.data.labels = labels;
                chartHum.data.labels = labels;
                chartGas.data.labels = labels;

                chartTemp.data.datasets[0].data = json.data.map(d => d.temperature);
                chartHum.data.datasets[0].data = json.data.map(d => d.humidity);
                chartGas.data.datasets[0].data = json.data.map(d => d.CO);

                chartTemp.update();
                chartHum.update();
                chartGas.update();

                const tbody = document.getElementById('tableBody');
                tbody.innerHTML = "";

                json.data.forEach(r => {
                    const dateObj = new Date(r.ts);
                    const d = dateObj.toLocaleDateString("el-GR");
                    const t = dateObj.toLocaleTimeString("el-GR");

                    tbody.innerHTML += `
                        <tr>
                            <td>${d}</td>
                            <td>${t}</td>
                            <td>${r.temperature}</td>
                            <td>${r.humidity !== null ? r.humidity : '–'}</td>
                            <td>${r.CO}</td>
                        </tr>`;
                });

                const last = json.data[json.data.length - 1];
                const lastDateObj = new Date(last.ts);

               

                // Υπολογισμός ONLINE/OFFLINE:
                const ageMs = Date.now() - lastDateObj.getTime();
                // Π.χ. αν η τελευταία μέτρηση είναι μέσα στα τελευταία 30 δευτ → ONLINE
                const online = ageMs < 30000;
                setStatus(online, last.ts);

                // Τάσεις
                updateTrends(json.data);

                // Alerts
                updateAlerts(last);

            } catch (e) {
                console.log(e);
                setStatus(false);
            }
        }

        loadData();
        setInterval(loadData, 10000);



    </script>

</body>
</html>
