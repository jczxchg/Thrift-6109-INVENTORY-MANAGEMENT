document.addEventListener("DOMContentLoaded", function () {
    const d = window.dashboardData || {};
    if (typeof Chart === "undefined") {
        document.getElementById("movementMessage").style.display = "block";
        document.getElementById("categoryMessage").style.display = "block";
        return;
    }
    new Chart(document.getElementById("movementChart"), {
        type: "line",
        data: { labels: d.months, datasets: [
            {label:"Stock In",data:d.stockIn,borderColor:"#315ee8",backgroundColor:"rgba(49,94,232,.10)",tension:.35,fill:true},
            {label:"Stock Out",data:d.stockOut,borderColor:"#f0a04b",backgroundColor:"rgba(240,160,75,.08)",tension:.35,fill:true}
        ]},
        options: {responsive:true,maintainAspectRatio:false,plugins:{legend:{position:"bottom",labels:{usePointStyle:true,boxWidth:7}}},scales:{y:{beginAtZero:true,grid:{color:"#eef1f6"}},x:{grid:{display:false}}}}
    });
    new Chart(document.getElementById("categoryChart"), {
        type:"doughnut",
        data:{labels:d.categoryLabels,datasets:[{data:d.categoryValues,backgroundColor:["#315ee8","#8b65d8","#f0a04b","#22a879","#65a6d9"],borderWidth:0}]},
        options:{responsive:true,maintainAspectRatio:false,cutout:"68%",plugins:{legend:{position:"bottom",labels:{usePointStyle:true,boxWidth:7}}}}
    });
});
