(function () {
    'use strict';

    function initCalculator() {
        var calc = document.getElementById('calculator');
        if (!calc) return;

        var weightInput = document.getElementById('calc-weight');
        var unitSelect = document.getElementById('calc-unit');
        var karatSelect = document.getElementById('calc-karat');
        var output = document.getElementById('calc-output');
        if (!weightInput || !unitSelect || !karatSelect || !output) return;

        var gramsPerUnit = { gram: 1, '8g': 8, sovereign: 8, ounce: 31.1034768 };

        function format(n) {
            return n.toLocaleString('en-LK', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        function recalc() {
            var karat = karatSelect.value;
            var pricePerGram = parseFloat(calc.getAttribute('data-price-' + karat + 'k')) || 0;
            var weight = parseFloat(weightInput.value) || 0;
            var grams = weight * (gramsPerUnit[unitSelect.value] || 1);
            output.textContent = format(grams * pricePerGram);
            output.classList.remove('pulse');
            void output.offsetWidth;
            output.classList.add('pulse');
        }

        weightInput.addEventListener('input', recalc);
        unitSelect.addEventListener('change', recalc);
        karatSelect.addEventListener('change', recalc);
        recalc();
    }

    function initChart() {
        var canvas = document.getElementById('price-chart');
        if (!canvas || !canvas.getContext) return;

        var dataScript = document.getElementById('chart-data');
        var series = [];
        try {
            series = JSON.parse((dataScript && dataScript.textContent) || '[]');
        } catch (e) {
            series = [];
        }

        // One distinct hue per karat (CSS --series-*, stepped separately for the dark and light
        // themes and validated for colour-blind separation). Fallbacks are the dark-theme values.
        var lines = [
            { key: '24k', cssVar: '--series-24k', fallback: '#338ced', label: '24K', width: 2 },
            { key: '22k', cssVar: '--series-22k', fallback: '#d28e05', label: '22K', width: 2.5 },
            { key: '21k', cssVar: '--series-21k', fallback: '#00a888', label: '21K', width: 2 },
            { key: '18k', cssVar: '--series-18k', fallback: '#e76624', label: '18K', width: 2 }
        ];

        var ctx = canvas.getContext('2d');
        var allSeries = series;
        var hoverIdx = -1;
        var geo = null;
        var cssVar = function (n, f) {
            return (getComputedStyle(document.documentElement).getPropertyValue(n) || '').trim() || f;
        };

        function draw() {
            var parent = canvas.parentElement;
            var parentContentWidth = canvas.width;
            if (parent) {
                var parentStyle = window.getComputedStyle(parent);
                var horizontalPadding = (parseFloat(parentStyle.paddingLeft) || 0) + (parseFloat(parentStyle.paddingRight) || 0);
                parentContentWidth = parent.clientWidth - horizontalPadding;
            }
            var cssWidth = Math.max(280, parentContentWidth);
            var aspect = cssWidth < 480 ? 0.62 : (320 / 900);
            var cssHeight = Math.max(200, Math.min(420, Math.round(cssWidth * aspect)));
            var dpr = window.devicePixelRatio || 1;

            canvas.style.width = cssWidth + 'px';
            canvas.style.height = cssHeight + 'px';
            canvas.width = Math.round(cssWidth * dpr);
            canvas.height = Math.round(cssHeight * dpr);
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
            ctx.clearRect(0, 0, cssWidth, cssHeight);

            if (!series.length) {
                ctx.fillStyle = '#857a6c';
                ctx.font = '14px system-ui, -apple-system, sans-serif';
                ctx.fillText('No price history yet.', 16, cssHeight / 2);
                return;
            }

            lines.forEach(function (line) { line.color = cssVar(line.cssVar, line.fallback); });
            var ink = cssVar('--text', '#f5efe0');
            var inkDim = cssVar('--text-faint', '#8c8072');
            // Right padding leaves room for a direct label at the end of each line.
            var padding = { top: 34, right: 44, bottom: 28, left: 60 };
            var plotW = cssWidth - padding.left - padding.right;
            var plotH = cssHeight - padding.top - padding.bottom;

            var values = [];
            series.forEach(function (row) {
                lines.forEach(function (line) {
                    if (typeof row[line.key] === 'number') values.push(row[line.key]);
                });
            });
            if (!values.length) return;

            var min = Math.min.apply(null, values);
            var max = Math.max.apply(null, values);
            if (min === max) { min -= 1; max += 1; }
            var pad = (max - min) * 0.08;
            min -= pad;
            max += pad;

            function x(i) {
                return padding.left + (series.length === 1 ? plotW / 2 : (i / (series.length - 1)) * plotW);
            }
            function y(v) {
                return padding.top + plotH - ((v - min) / (max - min)) * plotH;
            }

            ctx.strokeStyle = cssVar('--chart-grid', 'rgba(212, 175, 55, 0.12)');
            ctx.lineWidth = 1;
            ctx.fillStyle = inkDim;
            ctx.font = '11px system-ui, -apple-system, sans-serif';
            ctx.textAlign = 'right';
            ctx.textBaseline = 'middle';

            var gridLines = 4;
            for (var g = 0; g <= gridLines; g++) {
                var gv = min + ((max - min) * g) / gridLines;
                var gy = y(gv);
                ctx.beginPath();
                ctx.moveTo(padding.left, gy);
                ctx.lineTo(cssWidth - padding.right, gy);
                ctx.stroke();
                ctx.fillText(Math.round(gv).toLocaleString('en-LK'), padding.left - 8, gy);
            }

            ctx.textAlign = 'center';
            ctx.textBaseline = 'top';
            [0, Math.floor((series.length - 1) / 2), series.length - 1].forEach(function (i) {
                if (i < 0 || i >= series.length || !series[i].date) return;
                ctx.fillText(String(series[i].date).slice(5), x(i), cssHeight - padding.bottom + 8);
            });

            geo = { x: x };

            var grad = ctx.createLinearGradient(0, padding.top, 0, padding.top + plotH);
            var areaHex = lines[1].color.replace('#', '');
            var areaRgb = [0, 2, 4].map(function (o) { return parseInt(areaHex.substr(o, 2), 16); }).join(', ');
            grad.addColorStop(0, 'rgba(' + areaRgb + ', 0.16)');
            grad.addColorStop(1, 'rgba(' + areaRgb + ', 0)');
            ctx.beginPath();
            series.forEach(function (row, i) {
                if (i === 0) ctx.moveTo(x(i), y(row['22k'])); else ctx.lineTo(x(i), y(row['22k']));
            });
            ctx.lineTo(x(series.length - 1), padding.top + plotH);
            ctx.lineTo(x(0), padding.top + plotH);
            ctx.closePath();
            ctx.fillStyle = grad;
            ctx.fill();

            lines.forEach(function (line) {
                ctx.beginPath();
                var started = false;
                series.forEach(function (row, i) {
                    if (typeof row[line.key] !== 'number') return;
                    var px = x(i), py = y(row[line.key]);
                    if (!started) { ctx.moveTo(px, py); started = true; } else { ctx.lineTo(px, py); }
                });
                ctx.strokeStyle = line.color;
                ctx.lineWidth = line.width;
                ctx.lineJoin = 'round';
                ctx.stroke();
            });

            // Direct labels at each line's last point: text ink beside a coloured dot, nudged apart
            // so they never overlap (identity is never carried by colour alone).
            var ends = [];
            lines.forEach(function (line) {
                for (var i = series.length - 1; i >= 0; i--) {
                    if (typeof series[i][line.key] === 'number') { ends.push({ line: line, y: y(series[i][line.key]) }); break; }
                }
            });
            ends.sort(function (a, b) { return a.y - b.y; });
            for (var e = 1; e < ends.length; e++) {
                if (ends[e].y - ends[e - 1].y < 13) ends[e].y = ends[e - 1].y + 13;
            }
            ctx.font = '11px system-ui, -apple-system, sans-serif';
            ctx.textAlign = 'left';
            ctx.textBaseline = 'middle';
            ends.forEach(function (end) {
                var ex = cssWidth - padding.right + 6;
                ctx.fillStyle = end.line.color;
                ctx.beginPath();
                ctx.arc(ex + 3, end.y, 3, 0, Math.PI * 2);
                ctx.fill();
                ctx.fillStyle = ink;
                ctx.fillText(end.line.label, ex + 9, end.y);
            });

            if (hoverIdx >= 0 && hoverIdx < series.length) {
                var hx = x(hoverIdx), row = series[hoverIdx];
                ctx.strokeStyle = inkDim;
                ctx.lineWidth = 1;
                ctx.setLineDash([4, 4]);
                ctx.beginPath();
                ctx.moveTo(hx, padding.top);
                ctx.lineTo(hx, padding.top + plotH);
                ctx.stroke();
                ctx.setLineDash([]);
                lines.forEach(function (line) {
                    if (typeof row[line.key] !== 'number') return;
                    ctx.beginPath();
                    ctx.arc(hx, y(row[line.key]), 4, 0, Math.PI * 2);
                    ctx.fillStyle = line.color;
                    ctx.fill();
                    ctx.lineWidth = 2;
                    ctx.strokeStyle = cssVar('--surface', '#161310');
                    ctx.stroke();
                });
                var text = [String(row.date)].concat(lines.map(function (l) {
                    return l.label + '  ' + Math.round(row[l.key]).toLocaleString('en-LK');
                }));
                ctx.font = '12px system-ui, -apple-system, sans-serif';
                var bw = 0;
                text.forEach(function (t) { bw = Math.max(bw, ctx.measureText(t).width); });
                bw += 34;
                var bh = text.length * 17 + 10;
                var bx = hx + 12 + bw > cssWidth - 4 ? hx - 12 - bw : hx + 12;
                var by = padding.top + 4;
                ctx.fillStyle = cssVar('--chart-tip', 'rgba(16, 13, 10, 0.94)');
                ctx.strokeStyle = cssVar('--border', '#2b2419');
                ctx.lineWidth = 1;
                ctx.beginPath();
                if (ctx.roundRect) ctx.roundRect(bx, by, bw, bh, 8); else ctx.rect(bx, by, bw, bh);
                ctx.fill();
                ctx.stroke();
                ctx.textAlign = 'left';
                ctx.textBaseline = 'middle';
                text.forEach(function (t, i) {
                    var ty = by + 14 + i * 17;
                    if (i > 0) {
                        ctx.fillStyle = lines[i - 1].color;
                        ctx.beginPath();
                        ctx.arc(bx + 14, ty, 4, 0, Math.PI * 2);
                        ctx.fill();
                    }
                    ctx.fillStyle = i === 0 ? cssVar('--text-dim', '#bfb3a0') : ink;
                    ctx.fillText(t, i === 0 ? bx + 10 : bx + 24, ty);
                });
            }

            ctx.textAlign = 'left';
            ctx.textBaseline = 'alphabetic';
            var lx = padding.left;
            var ly = 16;
            lines.forEach(function (line) {
                ctx.fillStyle = line.color;
                ctx.fillRect(lx, ly - 8, 10, 10);
                ctx.fillStyle = cssVar('--text', '#f5efe0');
                ctx.font = '11px system-ui, -apple-system, sans-serif';
                ctx.fillText(line.label, lx + 14, ly);
                lx += ctx.measureText(line.label).width + 30;
            });
        }

        function pointer(e) {
            if (!geo) return;
            var rect = canvas.getBoundingClientRect();
            var px = (e.touches ? e.touches[0].clientX : e.clientX) - rect.left;
            var best = -1, bd = Infinity;
            series.forEach(function (r, i) {
                var d = Math.abs(geo.x(i) - px);
                if (d < bd) { bd = d; best = i; }
            });
            if (best !== hoverIdx) { hoverIdx = best; draw(); }
        }
        function leave() { if (hoverIdx !== -1) { hoverIdx = -1; draw(); } }
        canvas.style.touchAction = 'pan-y';
        canvas.addEventListener('mousemove', pointer);
        canvas.addEventListener('mouseleave', leave);
        canvas.addEventListener('touchstart', pointer, { passive: true });
        canvas.addEventListener('touchmove', pointer, { passive: true });
        canvas.addEventListener('touchend', leave);

        document.querySelectorAll('.seg-btn[data-range]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var n = parseInt(btn.getAttribute('data-range'), 10) || 90;
                series = allSeries.slice(-n);
                hoverIdx = -1;
                document.querySelectorAll('.seg-btn[data-range]').forEach(function (b) {
                    b.classList.toggle('is-active', b === btn);
                });
                draw();
            });
        });
        document.addEventListener('themechange', draw);

        draw();
        var resizeTimer;
        window.addEventListener('resize', function () {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(draw, 150);
        });
    }

    function initTheme() {
        var btn = document.getElementById('theme-toggle');
        if (!btn) return;
        btn.addEventListener('click', function () {
            var root = document.documentElement;
            var cur = root.getAttribute('data-theme') || 'dark';
            var next = cur === 'light' ? 'dark' : 'light';
            root.setAttribute('data-theme', next);
            try { localStorage.setItem('theme', next); } catch (e) {}
            document.dispatchEvent(new Event('themechange'));
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            initTheme();
            initCalculator();
            initChart();
        });
    } else {
        initTheme();
        initCalculator();
        initChart();
    }
})();
