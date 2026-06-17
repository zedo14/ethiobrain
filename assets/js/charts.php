<?php
header('Content-Type: application/javascript');
?>
function renderMiniBars(target, data) {
    const el = document.querySelector(target);
    if (!el) return;
    const max = Math.max(...data.map(item => item.value), 1);
    el.innerHTML = data.map(item => `
        <div class="card">
            <strong>${item.label}</strong>
            <div style="height:8px;background:#e4e7ec;border-radius:999px;margin-top:8px">
                <span style="display:block;height:8px;width:${(item.value / max) * 100}%;background:#1570ef;border-radius:999px"></span>
            </div>
            <span class="muted">${item.value}</span>
        </div>
    `).join('');
}
