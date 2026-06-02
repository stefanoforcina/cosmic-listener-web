const means = window.cosmicData.means;
const scores = window.cosmicData.scores;
const stds = window.cosmicData.stds;
const maxs = window.cosmicData.maxs;
const channels = window.cosmicData.channels;

const datasets = {
    means: {
        label: "Mean Spectrum",
        data: means,
        borderColor: "#58a6ff",
        backgroundColor: "rgba(88,166,255,0.2)"
    },

    scores: {
        label: "SNR Score",
        data: scores,
        borderColor: "#dc3545",
        backgroundColor: "rgba(220,53,69,0.2)"
    },

    stds: {
        label: "Standard Deviation",
        data: stds,
        borderColor: "#ff9f40",
        backgroundColor: "rgba(255,159,64,0.2)"
    },

    maxs: {
        label: "Peak Intensity",
        data: maxs,
        borderColor: "#20c997",
        backgroundColor: "rgba(32,201,151,0.2)"
    }
};

const ctx = document.getElementById("mainChart");
Chart.defaults.font.family = "JetBrains Mono";
Chart.defaults.font.size = 13;
const chart = new Chart(ctx, {
    type: "line",
    data: {
        labels: channels,
        datasets: [
            {
                ...datasets.means,
                borderWidth: 2,
                pointRadius: 0,
                tension: 0.1,
                fill: true
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            x: {
                title: {
                    display: true,
                    text: "Channel",
                    color: "#e6edf3"
                },
                ticks: {
                    color: "#e6edf3"
                },
                grid: {
                    color: "#30363d"
                }
            },
            y: {
                ticks: {
                    color: "#e6edf3"
                },
                grid: {
                    color: "#30363d"
                }
            }
        },
        plugins: {
            legend: {
                labels: {
                    color: "#e6edf3"
                }
            }
        }
    }
});

document.getElementById("chartSelector").addEventListener("change", function () {
    const selected = datasets[this.value];
    chart.data.datasets[0].label = selected.label;
    chart.data.datasets[0].data = selected.data;
    chart.data.datasets[0].borderColor = selected.borderColor;
    chart.data.datasets[0].backgroundColor = selected.backgroundColor;
    chart.update();
});
