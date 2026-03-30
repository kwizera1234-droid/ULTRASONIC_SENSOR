<!DOCTYPE html>
<html lang="rw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rwema Ultrasonic Glass Dashboard</title>
    <style>
        :root {
            --primary-color: #28a745; /* Icyatsi kiberanye na Ultrasonic */
            --glass-bg: rgba(255, 255, 255, 0.1);
            --glass-border: rgba(255, 255, 255, 0.2);
        }
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0; padding: 20px;
            min-height: 100vh;
            background: linear-gradient(135deg, #1a1a2e, #16213e, #0f3460);
            background-attachment: fixed;
            color: white;
            text-align: center;
        }
        .settings-panel {
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border: 1px solid var(--glass-border);
            padding: 10px 20px;
            border-radius: 50px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }
        .card-container { display: flex; justify-content: center; gap: 20px; margin-bottom: 30px; }
        .card {
            background: var(--glass-bg);
            backdrop-filter: blur(15px);
            border: 1px solid var(--glass-border);
            padding: 30px;
            border-radius: 25px;
            width: 250px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.5);
            transition: 0.3s;
        }
        .card:hover { transform: scale(1.05); }
        
        table {
            width: 90%; margin: auto;
            border-collapse: collapse;
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            overflow: hidden;
            border: 1px solid var(--glass-border);
        }
        th { background: var(--primary-color); padding: 15px; font-weight: bold; text-transform: uppercase; }
        td { padding: 12px; border-bottom: 1px solid var(--glass-border); }
        
        .btn-delete {
            background: #ff4d4d; color: white; border: none;
            padding: 6px 15px; border-radius: 8px; cursor: pointer;
            transition: 0.3s;
        }
        .btn-delete:hover { background: #cc0000; box-shadow: 0 0 10px #ff4d4d; }
        input[type="color"] { cursor: pointer; border: none; background: none; width: 30px; height: 30px; }
    </style>
</head>
<body>

    <div class="settings-panel">
        <span>🎨 Theme:</span>
        <input type="color" id="colorPicker" value="#28a745">
    </div>

    <h2>🚀 Ultrasonic Real-Time Monitoring</h2>

    <div class="card-container">
        <div class="card">
            <h3 style="margin-top: 0; color: #aaa;">Intera (Distance)</h3>
            <p id="latest-dist" style="font-size: 42px; color: #00d2ff; font-weight: bold; margin: 10px 0;">-- cm</p>
            <div id="status-indicator" style="font-size: 14px; color: #28a745;">Scanning...</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Distance (cm)</th>
                <th>Time Recorded</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody id="data-table"></tbody>
    </table>

    <script>
        // Color Theme logic
        document.getElementById('colorPicker').addEventListener('input', (e) => {
            document.documentElement.style.setProperty('--primary-color', e.target.value);
        });

        // Load Data function
        function loadData() {
            fetch('iot_project/select.php')
                .then(res => res.json())
                .then(data => {
                    let tableBody = document.getElementById('data-table');
                    tableBody.innerHTML = "";
                    
                    if(data && data.length > 0) {
                        // Update the main card with latest distance
                        let latest = data[0].distance;
                        document.getElementById('latest-dist').innerText = latest + " cm";
                        
                        // Simple Status logic
                        let status = document.getElementById('status-indicator');
                        if(latest < 20) {
                            status.innerText = "⚠️ IKINTU KIRI HAFI!";
                            status.style.color = "#ff4d4d";
                        } else {
                            status.innerText = "✅ INTERA NI NZIZA";
                            status.style.color = "#28a745";
                        }

                        // Populate Table
                        data.forEach(row => {
                            tableBody.innerHTML += `<tr>
                                <td>${row.id}</td>
                                <td style="font-weight: bold; color: #00d2ff;">${row.distance} cm</td>
                                <td>${row.created_at}</td>
                                <td><button class="btn-delete" onclick="deleteRow(${row.id})">Delete</button></td>
                            </tr>`;
                        });
                    }
                })
                .catch(err => console.error("Error loading data:", err));
        }

        // Delete function
        function deleteRow(id) {
            if(confirm("Ese koko urashaka gusiba iyi record?")) {
                fetch(`iot_project/delete.php?id=${id}`)
                    .then(() => loadData());
            }
        }

        // Refresh buri masegonda 3 kugira ngo ugaragaze intera vuba
        setInterval(loadData, 3000);
        window.onload = loadData;
    </script>
</body>
</html>