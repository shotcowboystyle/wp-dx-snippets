// stats-chart.js - Transpiled version ready for the browser
"use strict";

window.ProxyCheckStatsChart = function({ data }) {
    // Transform data for the chart
    const chartData = Object.entries(data)
        .map(([key, value]) => ({
            date: key,
            proxies: parseInt(value.proxies) || 0,
            vpns: parseInt(value.vpns) || 0,
            clean: parseInt(value.undetected) || 0,
            total: parseInt(value.total_queries) || 0
        }))
        .reverse();

    // Create elements
    const containerDiv = document.createElement('div');
    containerDiv.className = 'proxycheck-stats-chart';
    containerDiv.style.padding = '20px';
    containerDiv.style.backgroundColor = '#fff';
    containerDiv.style.border = '1px solid #ccd0d4';
    containerDiv.style.borderRadius = '4px';
    containerDiv.style.marginTop = '20px';

    // Add title
    const title = document.createElement('h3');
    title.textContent = '30-Day Query History';
    title.style.marginBottom = '20px';
    containerDiv.appendChild(title);

    // Create canvas for the chart
    const canvas = document.createElement('canvas');
    canvas.width = 800;
    canvas.height = 400;
    canvas.style.width = '100%';
    canvas.style.height = 'auto';
    containerDiv.appendChild(canvas);

    // Create stats grid
    const statsGrid = document.createElement('div');
    statsGrid.style.display = 'grid';
    statsGrid.style.gridTemplateColumns = 'repeat(auto-fit, minmax(200px, 1fr))';
    statsGrid.style.gap = '20px';
    statsGrid.style.marginTop = '20px';

    // Calculate totals
    const totals = chartData.reduce((acc, day) => {
        acc.proxies += day.proxies;
        acc.vpns += day.vpns;
        acc.clean += day.clean;
        acc.total += day.total;
        return acc;
    }, { proxies: 0, vpns: 0, clean: 0, total: 0 });

    // Add stat boxes
    const statBoxes = [
        { label: 'Total Proxies', value: totals.proxies, color: '#ef4444' },
        { label: 'Total VPNs', value: totals.vpns, color: '#f59e0b' },
        { label: 'Total Clean IPs', value: totals.clean, color: '#22c55e' },
        { label: 'Total Queries', value: totals.total, color: '#3b82f6' }
    ];

    statBoxes.forEach(stat => {
        const box = document.createElement('div');
        box.style.padding = '15px';
        box.style.backgroundColor = '#f8f9fa';
        box.style.borderRadius = '4px';
        box.style.borderLeft = `4px solid ${stat.color}`;

        const label = document.createElement('div');
        label.style.fontSize = '14px';
        label.style.color = '#666';
        label.textContent = stat.label;

        const value = document.createElement('div');
        value.style.fontSize = '24px';
        value.style.fontWeight = 'bold';
        value.style.color = '#333';
        value.textContent = stat.value.toLocaleString();

        box.appendChild(label);
        box.appendChild(value);
        statsGrid.appendChild(box);
    });

    containerDiv.appendChild(statsGrid);

    // Draw chart using canvas
    const ctx = canvas.getContext('2d');

    // Clear canvas
    ctx.clearRect(0, 0, canvas.width, canvas.height);

    // Set chart dimensions
    const padding = 40;
    const chartWidth = canvas.width - (padding * 2);
    const chartHeight = canvas.height - (padding * 2);

    // Find max value for scaling
    const maxValue = Math.max(
        ...chartData.map(d => Math.max(d.proxies, d.vpns, d.clean, d.total))
    );

    // Draw grid lines and labels
    ctx.strokeStyle = '#e5e5e5';
    ctx.fillStyle = '#666';
    ctx.font = '12px Arial';

    // Y-axis grid lines and labels
    for (let i = 0; i <= 5; i++) {
        const y = padding + (chartHeight - (chartHeight * (i / 5)));
        const value = Math.round(maxValue * (i / 5));

        ctx.beginPath();
        ctx.moveTo(padding, y);
        ctx.lineTo(canvas.width - padding, y);
        ctx.stroke();

        ctx.fillText(value, padding - 30, y + 4);
    }

    // Helper function to draw lines
    function drawLine(data, color) {
        ctx.strokeStyle = color;
        ctx.lineWidth = 2;
        ctx.beginPath();

        chartData.forEach((d, i) => {
            const x = padding + ((chartWidth / (chartData.length - 1)) * i);
            const y = padding + (chartHeight - ((data(d) / maxValue) * chartHeight));

            if (i === 0) {
                ctx.moveTo(x, y);
            } else {
                ctx.lineTo(x, y);
            }
        });

        ctx.stroke();
    }

    // Draw data lines
    drawLine(d => d.proxies, '#ef4444');
    drawLine(d => d.vpns, '#f59e0b');
    drawLine(d => d.clean, '#22c55e');
    drawLine(d => d.total, '#3b82f6');

    return containerDiv;
};