'use strict';

class AnalysisPlotter {
    constructor(containerId) {
        this.canvas = document.getElementById(containerId);
        this.ctx = this.canvas.getContext('2d');
        this.canvas.width = 800;
        this.canvas.height = 250;
    }

    plot(data) {
        const { ctx, canvas } = this;
        const { beam, equation } = data;

        const L = beam.primarySpan + (beam.secondarySpan || 0);

        const padding = 50;
        const width = canvas.width;
        const height = canvas.height;

        const points = [];
        for (let x = 0; x <= L; x += L / 100) {
            points.push(equation(x));
        }

        const yValues = points
            .map(p => p.y)
            .filter(y => Number.isFinite(y));

        if (!yValues.length) return;

        let yMin = Math.min(...yValues);
        let yMax = Math.max(...yValues);

        if (yMin === yMax) {
            yMin -= 1;
            yMax += 1;
        }

        const margin = (yMax - yMin) * 0.15;
        yMin -= margin;
        yMax += margin;

        yMin = Math.min(yMin, 0);
        yMax = Math.max(yMax, 0);

        const scaleX = (width - padding * 2) / L;
        const scaleY = (height - padding * 2) / (yMax - yMin);

        ctx.clearRect(0, 0, width, height);

        const toCanvasY = (yVal) => {
            return height - padding - ((yVal - yMin) * scaleY);
        };

        const axisY = toCanvasY(0);

        ctx.strokeStyle = "#000";
        ctx.lineWidth = 1;

        ctx.beginPath();
        ctx.moveTo(padding, axisY);
        ctx.lineTo(width - padding, axisY);
        ctx.stroke();

        ctx.beginPath();
        ctx.moveTo(padding, padding);
        ctx.lineTo(padding, height - padding);
        ctx.stroke();

        ctx.fillStyle = "#000";
        ctx.font = "12px Arial";

        for (let i = 0; i <= 10; i++) {
            const xVal = (L / 10) * i;
            const xPos = padding + xVal * scaleX;
            ctx.fillText(xVal.toFixed(1), xPos - 10, axisY + 15);
        }

        const step = (yMax - yMin) / 5;

        for (let i = 0; i <= 5; i++) {
            const yVal = yMin + i * step;
            const yPos = toCanvasY(yVal);
            ctx.fillText(yVal.toFixed(0), 5, yPos + 3);
        }

        ctx.beginPath();
        ctx.lineWidth = 2;

        if (canvas.id.includes('moment')) {
            ctx.strokeStyle = 'blue';
        } else if (canvas.id.includes('shear')) {
            ctx.strokeStyle = 'red';
        } else {
            ctx.strokeStyle = 'green';
        }

        points.forEach((p, i) => {
            const x = padding + p.x * scaleX;
            const y = toCanvasY(p.y);

            if (i === 0) ctx.moveTo(x, y);
            else ctx.lineTo(x, y);
        });

        ctx.stroke();

        let title = "";

        if (canvas.id.includes('shear')) {
            title = "SHEAR FORCE DIAGRAM (V)";
        } else if (canvas.id.includes('moment')) {
            title = "BENDING MOMENT DIAGRAM (M)";
        } else {
            title = "DEFLECTION DIAGRAM";
        }

        ctx.fillText(title, width / 2 - 80, 20);
    }
}