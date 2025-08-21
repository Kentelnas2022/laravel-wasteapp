import Chart from 'chart.js/auto';

// Waste Collection Chart
const wasteCtx = document.getElementById("wasteChart");
if (wasteCtx) {
    new Chart(wasteCtx, {
        type: "line",
        data: {
            labels: ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"],
            datasets: [{
                label: "Kg Collected",
                data: [120, 150, 180, 90, 200, 170, 220],
                borderColor: "#3b82f6",
                backgroundColor: "rgba(59, 130, 246, 0.2)",
                fill: true,
                tension: 0.4
            }]
        }
    });
}

// Residents Chart
const residentCtx = document.getElementById("residentsChart");
if (residentCtx) {
    new Chart(residentCtx, {
        type: "doughnut",
        data: {
            labels: ["Active", "Inactive", "Pending"],
            datasets: [{
                data: [320, 80, 40],
                backgroundColor: ["#22c55e", "#ef4444", "#f59e0b"]
            }]
        }
    });
}
