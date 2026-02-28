import { createChart, CandlestickSeries, LineSeries } from 'lightweight-charts';

const terminal = document.getElementById('sim-terminal');

function initTerminal(root) {
    const state = {
        symbol: 'EURUSD',
        accountId: root.dataset.accountId,
        polling: null,
        candlesLoaded: false,
        liveStream: null,
        liveCandle: null,
        liveRetryMs: 1000,
        lastLiveTickAt: Date.now(),
        liveEverConnected: false,
        interval: '1min',
    };

    if (!state.accountId) {
        root.querySelector('[data-terminal-empty]')?.classList.remove('hidden');
        root.querySelector('[data-terminal-body]')?.classList.add('hidden');
        return;
    }

    const chartContainer = root.querySelector('[data-chart]');
    const priceEl = root.querySelector('[data-price]');
    const equityEl = root.querySelector('[data-equity]');
    const balanceEl = root.querySelector('[data-balance]');
    const statusEl = root.querySelector('[data-status]');
    const feedStatusEl = root.querySelector('[data-feed-status]');
    const feedDebugEl = root.querySelector('[data-feed-debug]');
    const tradesBody = root.querySelector('[data-trades]');
    const ordersBody = root.querySelector('[data-orders]');
    const recentTradesBody = document.querySelector('[data-recent-trades]');
    const historyIntervalSelect = root.querySelector('[data-history-interval]');
    const drawToggleBtn = root.querySelector('[data-draw-toggle]');
    const drawClearBtn = root.querySelector('[data-draw-clear]');
    const drawEditBtn = root.querySelector('[data-draw-edit]');
    const panToggleBtn = root.querySelector('[data-pan-toggle]');
    const drawSelect = root.querySelector('[data-draw-select]');
    const drawStatusEl = root.querySelector('[data-draw-status]');
    const drawColorInput = root.querySelector('[data-draw-color]');
    const symbolSelect = root.querySelector('[data-symbol]');
    const typeSelect = root.querySelector('[data-order-type]');
    const sideSelect = root.querySelector('[data-side]');
    const qtyInput = root.querySelector('[data-qty]');
    const limitInput = root.querySelector('[data-limit]');
    const limitWrap = root.querySelector('[data-limit-wrap]');
    const tpInput = root.querySelector('[data-tp]');
    const slInput = root.querySelector('[data-sl]');
    const closeAllBtn = root.querySelector('[data-close-all]');

    chartContainer.style.height = '320px';
    chartContainer.style.width = '100%';

    const chart = createChart(chartContainer, {
        height: 320,
        layout: { background: { color: '#0f172a' }, textColor: '#cbd5f5' },
        grid: { vertLines: { color: '#1e293b' }, horzLines: { color: '#1e293b' } },
        rightPriceScale: { borderColor: '#1e293b' },
        timeScale: { borderColor: '#1e293b' },
    });

    const candleSeriesOptions = {
        upColor: '#22c55e',
        downColor: '#ef4444',
        wickUpColor: '#22c55e',
        wickDownColor: '#ef4444',
        borderVisible: false,
    };

    const candleSeries = typeof chart.addCandlestickSeries === 'function'
        ? chart.addCandlestickSeries(candleSeriesOptions)
        : chart.addSeries(CandlestickSeries, candleSeriesOptions);

    function setChartInteraction(enabled) {
        chart.applyOptions({
            handleScroll: enabled,
            handleScale: enabled,
        });
    }

    const drawState = {
        enabled: false,
        start: null,
        lines: [],
        lineData: [],
        preview: null,
        dragging: false,
        color: drawColorInput?.value || '#60a5fa',
        editingIndex: null,
        editStart: null,
        lastPoint: null,
        panEnabled: true,
    };

    const resizeChart = () => {
        const width = chartContainer.clientWidth || chartContainer.parentElement?.clientWidth || 0;
        if (width > 0) {
            chart.resize(width, 320);
        }
    };
    window.addEventListener('resize', resizeChart);
    setTimeout(resizeChart, 50);

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');


    function intervalSeconds() {
        switch (state.interval) {
            case '5min':
                return 300;
            case '15min':
                return 900;
            case '30min':
                return 1800;
            case '1h':
                return 3600;
            case '4h':
                return 14400;
            case '1day':
                return 86400;
            default:
                return 60;
        }
    }

    function updateFromLiveTick(price) {
        priceEl.textContent = Number(price).toFixed(5);

        const bucket = intervalSeconds();
        const now = Math.floor(Date.now() / 1000 / bucket) * bucket;
        if (!state.liveCandle || state.liveCandle.time !== now) {
            state.liveCandle = {
                time: now,
                open: price,
                high: price,
                low: price,
                close: price,
                volume: 1,
            };
        } else {
            state.liveCandle.high = Math.max(state.liveCandle.high, price);
            state.liveCandle.low = Math.min(state.liveCandle.low, price);
            state.liveCandle.close = price;
            state.liveCandle.volume += 1;
        }

        candleSeries.update(state.liveCandle);
    }

    function setFeedStatus(isDown) {
        if (!feedStatusEl) return;
        feedStatusEl.classList.toggle('hidden', !isDown);
    }

    function setFeedDebug(message) {
        if (!feedDebugEl) return;
        feedDebugEl.textContent = message;
    }

    function updateDrawStatus() {
        if (!drawStatusEl) return;
        if (drawState.editingIndex !== null) {
            drawStatusEl.textContent = 'Editing: drag to reposition';
            return;
        }
        drawStatusEl.textContent = drawState.enabled ? 'Drawing: click two points' : 'Drawing off';
    }

    function refreshLineSelector() {
        if (!drawSelect) return;
        drawSelect.innerHTML = '<option value="">Select line</option>';
        drawState.lineData.forEach((segment, index) => {
            const label = `Line ${index + 1}`;
            const opt = document.createElement('option');
            opt.value = String(index);
            opt.textContent = label;
            drawSelect.appendChild(opt);
        });
    }


    function toggleDrawing() {
        drawState.enabled = !drawState.enabled;
        drawState.start = null;
        drawState.dragging = false;
        drawState.editingIndex = null;
        drawState.lastPoint = null;
        setChartInteraction(!drawState.enabled);
        if (drawState.preview) {
            chart.removeSeries(drawState.preview);
            drawState.preview = null;
        }
        updateDrawStatus();
        if (drawToggleBtn) {
            drawToggleBtn.classList.toggle('bg-slate-800', drawState.enabled);
            drawToggleBtn.classList.toggle('text-white', drawState.enabled);
        }
    }

    function clearDrawings() {
        drawState.lines.forEach((line) => chart.removeSeries(line));
        drawState.lines = [];
        drawState.start = null;
        drawState.lineData = [];
        drawState.editingIndex = null;
        drawState.lastPoint = null;
        if (drawState.preview) {
            chart.removeSeries(drawState.preview);
            drawState.preview = null;
        }
        refreshLineSelector();
        saveDrawings();
    }

    async function fetchPrice() {
        const params = new URLSearchParams({
            symbol: state.symbol,
            account_id: state.accountId,
        });

        const response = await fetch(`/sim/price?${params.toString()}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
        });

        if (!response.ok) {
            const stale = state.liveEverConnected && (Date.now() - state.lastLiveTickAt > 12000);
            setFeedStatus(stale);
            setFeedDebug(`Polling error ${response.status}. Live tick age: ${Math.round((Date.now() - state.lastLiveTickAt) / 1000)}s`);
            return;
        }

        const data = await response.json();
        if (!data || typeof data.price !== 'number') {
            const stale = state.liveEverConnected && (Date.now() - state.lastLiveTickAt > 12000);
            setFeedStatus(stale);
            setFeedDebug(`Polling invalid data. Live tick age: ${Math.round((Date.now() - state.lastLiveTickAt) / 1000)}s`);
            return;
        }
        const stale = state.liveEverConnected && (Date.now() - state.lastLiveTickAt > 12000);
        setFeedStatus(stale);
        setFeedDebug(`Polling ok. Live tick age: ${Math.round((Date.now() - state.lastLiveTickAt) / 1000)}s`);

        if (!state.liveStream) {
            priceEl.textContent = data.price.toFixed(5);
        }
        equityEl.textContent = Number(data.account.equity).toFixed(2);
        balanceEl.textContent = Number(data.account.balance).toFixed(2);
        statusEl.textContent = data.account.status;
        const isBlocked = ['breached', 'disabled'].includes(data.account.status);
        terminal.classList.toggle('opacity-70', isBlocked);
        terminal.querySelectorAll('[data-order-form] button, [data-order-form] input, [data-order-form] select')
            .forEach((el) => {
                el.disabled = isBlocked;
                if (isBlocked) {
                    el.classList.add('opacity-50', 'cursor-not-allowed');
                } else {
                    el.classList.remove('opacity-50', 'cursor-not-allowed');
                }
            });

        if (state.interval === '1min') {
            if (!state.candlesLoaded && data.candles.length > 0) {
                if (data.candles.length > 0) {
                    candleSeries.setData(data.candles);
                    state.candlesLoaded = true;
                    chart.timeScale().fitContent();
                }
            } else {
                const last = data.candles[data.candles.length - 1];
                candleSeries.update(last);
            }
        }


        const openTrades = Array.isArray(data.openTrades) ? data.openTrades : [];
        tradesBody.innerHTML = openTrades.map((trade) => `
                <tr>
                    <td class="px-3 py-2">${trade.symbol}</td>
                    <td class="px-3 py-2">${trade.side}</td>
                    <td class="px-3 py-2">${Number(trade.entry_price).toFixed(5)}</td>
                    <td class="px-3 py-2">${trade.take_profit ? Number(trade.take_profit).toFixed(5) : '-'}</td>
                    <td class="px-3 py-2">${trade.stop_loss ? Number(trade.stop_loss).toFixed(5) : '-'}</td>
                    <td class="px-3 py-2">${Number(trade.lot_size).toFixed(2)}</td>
                    <td class="px-3 py-2">
                        <button class="text-xs px-2 py-1 rounded bg-red-500 text-white" data-close="${trade.id}">Close</button>
                    </td>
                </tr>
            `).join('');

        ordersBody.innerHTML = '';
        data.pendingOrders.forEach((order) => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td class="px-3 py-2">${order.symbol}</td>
                <td class="px-3 py-2">${order.side}</td>
                <td class="px-3 py-2">${Number(order.limit_price).toFixed(5)}</td>
                <td class="px-3 py-2">${order.take_profit ? Number(order.take_profit).toFixed(5) : '-'}</td>
                <td class="px-3 py-2">${order.stop_loss ? Number(order.stop_loss).toFixed(5) : '-'}</td>
                <td class="px-3 py-2">${Number(order.quantity).toFixed(2)}</td>
            `;
            ordersBody.appendChild(row);
        });

        if (recentTradesBody) {
            recentTradesBody.innerHTML = '';
            data.recentTrades.forEach((trade) => {
                const row = document.createElement('tr');
                const created = trade.created_at ? trade.created_at.split('T')[0] : '';
                row.innerHTML = `
                    <td class="px-3 py-2">${trade.trading_account_id}</td>
                    <td class="px-3 py-2">${trade.symbol}</td>
                    <td class="px-3 py-2">${trade.side}</td>
                    <td class="px-3 py-2">${Number(trade.profit).toFixed(2)}</td>
                    <td class="px-3 py-2">${trade.closed ? 'Yes' : 'No'}</td>
                    <td class="px-3 py-2">${created}</td>
                `;
                recentTradesBody.appendChild(row);
            });
        }
    }

    function pointFromEvent(event) {
        const rect = chartContainer.getBoundingClientRect();
        const x = event.clientX - rect.left;
        const y = event.clientY - rect.top;
        const time = chart.timeScale().coordinateToTime(x);
        const price = candleSeries.coordinateToPrice(y);
        if (time === null || time === undefined || price === null || price === undefined) {
            return null;
        }
        return { time, value: price };
    }

    function createLineSeries(options) {
        if (typeof chart.addLineSeries === 'function') {
            return chart.addLineSeries(options);
        }
        return chart.addSeries(LineSeries, options);
    }

    function ensurePreview() {
        if (!drawState.preview) {
            drawState.preview = createLineSeries({
                color: drawState.color,
                lineWidth: 2,
                priceLineVisible: false,
                lastValueVisible: false,
                crosshairMarkerVisible: false,
            });
        }
    }

    function finalizeLine(start, end) {
        if (end.time === start.time) {
            end.time = start.time + intervalSeconds();
        }
        const ordered = start.time <= end.time ? [start, end] : [end, start];
        const line = createLineSeries({
            color: drawState.color,
            lineWidth: 3,
            priceLineVisible: false,
            lastValueVisible: false,
            crosshairMarkerVisible: false,
        });
        line.setData(ordered);
        drawState.lines.push(line);
        drawState.lineData.push({ start: ordered[0], end: ordered[1], color: drawState.color });
        drawState.start = null;
        updateDrawStatus();
        refreshLineSelector();
        saveDrawings();
    }

    function toggleEditLast() {
        if (drawState.lines.length === 0) {
            drawState.editingIndex = null;
            updateDrawStatus();
            return;
        }
        drawState.enabled = false;
        drawState.editingIndex = drawState.lines.length - 1;
        if (drawSelect) {
            drawSelect.value = String(drawState.editingIndex);
        }
        setChartInteraction(false);
        updateDrawStatus();
    }

    function togglePan() {
        drawState.panEnabled = !drawState.panEnabled;
        setChartInteraction(drawState.panEnabled);
        if (panToggleBtn) {
            panToggleBtn.classList.toggle('bg-slate-800', drawState.panEnabled);
            panToggleBtn.classList.toggle('text-white', drawState.panEnabled);
        }
    }

    chartContainer.addEventListener('pointerdown', (event) => {
        const point = pointFromEvent(event);
        if (!point) return;

        if (drawState.editingIndex !== null) {
            drawState.dragging = true;
            drawState.editStart = point;
            drawState.lastPoint = point;
            chartContainer.setPointerCapture?.(event.pointerId);
            event.preventDefault();
            return;
        }

        if (!drawState.enabled) return;
        if (!drawState.start) {
            drawState.start = point;
            drawState.lastPoint = point;
            ensurePreview();
            drawState.preview.setData([point, point]);
            updateDrawStatus();
            event.preventDefault();
            return;
        }
        const end = point;
        if (drawState.preview) {
            chart.removeSeries(drawState.preview);
            drawState.preview = null;
        }
        finalizeLine(drawState.start, end);
        drawState.lastPoint = null;
        event.preventDefault();
    });

    chartContainer.addEventListener('pointermove', (event) => {
        const point = pointFromEvent(event);
        if (!point) return;
        drawState.lastPoint = point;

        if (drawState.editingIndex !== null && drawState.dragging && drawState.editStart) {
            const line = drawState.lines[drawState.editingIndex];
            const segment = drawState.lineData[drawState.editingIndex];
            if (!line || !segment) return;
            const dx = point.time - drawState.editStart.time;
            const dy = point.value - drawState.editStart.value;
            const moved = {
                start: { time: segment.start.time + dx, value: segment.start.value + dy },
                end: { time: segment.end.time + dx, value: segment.end.value + dy },
                color: segment.color,
            };
            line.setData([moved.start, moved.end]);
            return;
        }

        if (!drawState.enabled || !drawState.start || !drawState.preview) return;
        drawState.preview.setData([drawState.start, point]);
    });


    chartContainer.addEventListener('pointerup', (event) => {
        const point = pointFromEvent(event) || drawState.lastPoint;
        if (!point) {
            drawState.editStart = null;
            chartContainer.releasePointerCapture?.(event.pointerId);
            return;
        }

        if (drawState.editingIndex !== null && drawState.dragging && drawState.editStart) {
            const segment = drawState.lineData[drawState.editingIndex];
            if (segment) {
                const dx = point.time - drawState.editStart.time;
                const dy = point.value - drawState.editStart.value;
                drawState.lineData[drawState.editingIndex] = {
                    start: { time: segment.start.time + dx, value: segment.start.value + dy },
                    end: { time: segment.end.time + dx, value: segment.end.value + dy },
                    color: segment.color,
                };
                saveDrawings();
            }
            drawState.editStart = null;
            chartContainer.releasePointerCapture?.(event.pointerId);
            return;
        }
    });

    function startLiveStream() {
        if (state.liveStream) {
            state.liveStream.close();
        }
        state.liveCandle = null;
        state.liveRetryMs = 1000;
        state.lastLiveTickAt = Date.now();
        const streamUrl = `/market/stream?symbol=${encodeURIComponent(state.symbol)}`;
        state.liveStream = new EventSource(streamUrl);
        state.liveStream.onmessage = (event) => {
            try {
                const data = JSON.parse(event.data);
                if (data.price) {
                    updateFromLiveTick(Number(data.price));
                    state.lastLiveTickAt = Date.now();
                    setFeedStatus(false);
                    setFeedDebug(`Live tick ok. Symbol ${data.symbol}.`);
                }
            } catch (e) {
                // ignore bad payloads
            }
        };
        state.liveStream.onopen = () => {
            state.liveRetryMs = 1000;
            state.liveEverConnected = true;
            state.lastLiveTickAt = Date.now();
            setFeedDebug('Live stream connected.');
        };
        state.liveStream.onerror = () => {
            state.liveStream.close();
            state.liveStream = null;
            const stale = Date.now() - state.lastLiveTickAt > 12000;
            setFeedStatus(stale);
            setFeedDebug(`Live stream error. Retrying in ${Math.round(state.liveRetryMs / 1000)}s.`);
            const retryIn = state.liveRetryMs;
            state.liveRetryMs = Math.min(state.liveRetryMs * 2, 15000);
            setTimeout(startLiveStream, retryIn);
        };
    }

    async function loadHistory() {
        const interval = historyIntervalSelect?.value || '1min';
        state.interval = interval;
        state.liveCandle = null;
        const outputsizeMap = {
            '1min': 500,
            '5min': 400,
            '15min': 300,
            '30min': 240,
            '1h': 200,
            '4h': 180,
            '1day': 365,
        };
        const defaultSize = root.dataset.lowUsage === '1' ? 200 : 500;
        const outputsize = String(outputsizeMap[interval] || defaultSize);
        const params = new URLSearchParams({
            symbol: state.symbol,
            interval,
            outputsize,
        });

        const response = await fetch(`/market/history?${params.toString()}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
        });

        let candles = [];
        if (response.ok) {
            const data = await response.json();
            if (data && Array.isArray(data.candles)) {
                candles = data.candles;
            }
        }

        if (!candles || candles.length === 0) {
            return;
        }

        candleSeries.setData([]);
        candleSeries.setData(candles);
        state.candlesLoaded = true;
        chart.timeScale().fitContent();

        await loadDrawings();
    }

    async function loadDrawings() {
        const interval = state.interval;
        const params = new URLSearchParams({
            symbol: state.symbol,
            interval,
        });
        const response = await fetch(`/chart-drawings?${params.toString()}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
        });
        if (!response.ok) {
            return;
        }
        const data = await response.json();
        drawState.lines.forEach((line) => chart.removeSeries(line));
        drawState.lines = [];
        drawState.lineData = Array.isArray(data.lines) ? data.lines : [];
        drawState.lineData.forEach((segment) => {
            if (!segment?.start || !segment?.end) return;
            const line = createLineSeries({
                color: segment.color || '#60a5fa',
                lineWidth: 2,
                priceLineVisible: false,
                lastValueVisible: false,
                crosshairMarkerVisible: false,
            });
            line.setData([segment.start, segment.end]);
            drawState.lines.push(line);
        });
        refreshLineSelector();
    }

    async function saveDrawings() {
        const payload = {
            symbol: state.symbol,
            interval: state.interval,
            lines: drawState.lineData,
        };
        await fetch('/chart-drawings', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken || '',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify(payload),
        });
    }

    async function submitOrder(event) {
        if (event && typeof event.preventDefault === 'function') {
            event.preventDefault();
        }

        const side = sideSelect.value;
        const orderType = typeSelect.value;
        const limitPrice = limitInput.value ? Number(limitInput.value) : null;
        const refPrice = orderType === 'limit'
            ? limitPrice
            : Number(priceEl.textContent || 0);

        const tpVal = tpInput?.value ? Number(tpInput.value) : null;
        const slVal = slInput?.value ? Number(slInput.value) : null;

        if (!refPrice || Number.isNaN(refPrice)) {
            alert('Price not available yet. Please wait for a tick and try again.');
            return;
        }
        if (orderType === 'limit' && (!limitPrice || Number.isNaN(limitPrice))) {
            alert('Limit price is required for limit orders.');
            return;
        }

        const invalidTp = tpVal !== null && (
            side === 'buy' ? tpVal <= refPrice : tpVal >= refPrice
        );
        const invalidSl = slVal !== null && (
            side === 'buy' ? slVal >= refPrice : slVal <= refPrice
        );
        if (invalidTp || invalidSl) {
            alert('TP/SL must be on the correct side of the entry price. Buy: TP above / SL below. Sell: TP below / SL above.');
            return;
        }

        const payload = {
            account_id: state.accountId,
            symbol: state.symbol,
            side,
            type: orderType,
            quantity: qtyInput.value,
            limit_price: limitPrice ?? null,
            take_profit: tpVal ?? null,
            stop_loss: slVal ?? null,
        };

        const response = await fetch('/sim/order', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken || '',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify(payload),
        });

        if (!response.ok) {
            const data = await response.json().catch(() => ({}));
            const message = data.message || 'Order failed. Check account status or order values.';
            alert(message);
            return;
        }
        const data = await response.json().catch(() => ({}));
        if (data?.trade && tradesBody) {
            const trade = data.trade;
            const row = document.createElement('tr');
            row.innerHTML = `
                <td class="px-3 py-2">${trade.symbol}</td>
                <td class="px-3 py-2">${trade.side}</td>
                <td class="px-3 py-2">${Number(trade.entry_price).toFixed(5)}</td>
                <td class="px-3 py-2">${trade.take_profit ? Number(trade.take_profit).toFixed(5) : '-'}</td>
                <td class="px-3 py-2">${trade.stop_loss ? Number(trade.stop_loss).toFixed(5) : '-'}</td>
                <td class="px-3 py-2">${Number(trade.lot_size).toFixed(2)}</td>
                <td class="px-3 py-2">
                    <button class="text-xs px-2 py-1 rounded bg-red-500 text-white" data-close="${trade.id}">Close</button>
                </td>
            `;
            tradesBody.prepend(row);
        }

        fetchPrice();
    }

    async function closeTrade(tradeId) {
        await fetch('/sim/close', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken || '',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify({ trade_id: tradeId, symbol: state.symbol }),
        });
    }

    async function closeAll() {
        await fetch('/sim/close-all', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken || '',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify({ account_id: state.accountId, symbol: state.symbol }),
        });
    }

    const orderForm = root.querySelector('[data-order-form]');
    if (orderForm) {
        orderForm.addEventListener('submit', submitOrder);
        const orderBtn = orderForm.querySelector('[data-order-submit]');
        orderBtn?.addEventListener('click', submitOrder);
    }
    tradesBody.addEventListener('click', (event) => {
        const button = event.target.closest('[data-close]');
        if (button) {
            closeTrade(button.dataset.close);
        }
    });
    closeAllBtn.addEventListener('click', closeAll);

    symbolSelect.addEventListener('change', (event) => {
        state.symbol = event.target.value;
        state.candlesLoaded = false;
        loadHistory();
        fetchPrice();
        startLiveStream();
    });

    historyIntervalSelect?.addEventListener('change', () => {
        state.candlesLoaded = false;
        loadHistory();
    });

    drawToggleBtn?.addEventListener('click', toggleDrawing);
    drawClearBtn?.addEventListener('click', clearDrawings);
    drawEditBtn?.addEventListener('click', toggleEditLast);
    panToggleBtn?.addEventListener('click', togglePan);
    drawSelect?.addEventListener('change', (event) => {
        const value = event.target.value;
        if (value === '') {
            drawState.editingIndex = null;
            setChartInteraction(!drawState.enabled);
            updateDrawStatus();
            return;
        }
        drawState.enabled = false;
        drawState.editingIndex = Number(value);
        setChartInteraction(false);
        updateDrawStatus();
    });
    drawColorInput?.addEventListener('change', (event) => {
        drawState.color = event.target.value || '#60a5fa';
    });
    updateDrawStatus();
    setChartInteraction(drawState.panEnabled);

    typeSelect.addEventListener('change', (event) => {
        limitWrap.classList.toggle('hidden', event.target.value !== 'limit');
    });


    const pollingInterval = root.dataset.lowUsage === '1' ? 15000 : 5000;
    state.polling = setInterval(fetchPrice, pollingInterval);
    loadHistory();
    fetchPrice();
    startLiveStream();

    document.addEventListener('visibilitychange', () => {
        if (!document.hidden) {
            resizeChart();
            fetchPrice();
            setTimeout(() => chart.timeScale().fitContent(), 100);
            startLiveStream();
        } else if (state.liveStream) {
            state.liveStream.close();
            state.liveStream = null;
        }
    });
}

if (terminal) {
    initTerminal(terminal);
}
