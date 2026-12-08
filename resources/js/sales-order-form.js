const round2 = (value) => Math.round((value + Number.EPSILON) * 100) / 100;

const formatIdr = (value) =>
    new Intl.NumberFormat('id-ID', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    }).format(value);

const formatDecimal = (value) =>
    new Intl.NumberFormat('id-ID', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    }).format(value);

function initSalesOrderForm() {
    const container = document.getElementById('sales-order-app');
    if (!container) {
        return;
    }

    const products = JSON.parse(container.dataset.products || '[]');
    const expeditions = JSON.parse(container.dataset.expeditions || '[]');
    const oldItems = JSON.parse(container.dataset.oldItems || '[]');

    const productMap = new Map(products.map((p) => [String(p.id), p]));
    const expeditionMap = new Map(expeditions.map((e) => [String(e.id), e]));

    const itemsBody = document.getElementById('order-items-body');
    const rowTemplate = document.getElementById('order-item-row-template');
    const addRowButton = document.getElementById('add-item-row-btn');
    const expeditionList = document.getElementById('expedition-options-list');
    const expeditionSimBody = document.getElementById('expedition-simulation-body');

    const summaryTotalDpp = document.getElementById('summary-total-dpp');
    const summaryTotalWeight = document.getElementById('summary-total-weight');
    const summaryTotalVolume = document.getElementById('summary-total-volume');
    const summaryTotalExpedition = document.getElementById('summary-total-expedition');
    const summaryCostRatio = document.getElementById('summary-cost-ratio');

    let rowIndex = 0;

    function updateRowNumbersAndButtons() {
        const rows = Array.from(itemsBody.querySelectorAll('.order-item-row'));
        rows.forEach((row, idx) => {
            const numberCell = row.querySelector('.row-index');
            if (numberCell) {
                numberCell.textContent = String(idx + 1);
            }

            const removeBtn = row.querySelector('.remove-row-btn');
            if (removeBtn) {
                removeBtn.disabled = rows.length <= 1;
            }
        });
    }

    function addRow(initialData = null) {
        const fragment = rowTemplate.content.cloneNode(true);
        const row = fragment.querySelector('.order-item-row');
        const currentIndex = rowIndex++;

        const productSelect = row.querySelector('.item-product-select');
        const qtyInput = row.querySelector('.item-qty-input');

        productSelect.name = `items[${currentIndex}][product_id]`;
        qtyInput.name = `items[${currentIndex}][qty]`;

        if (initialData?.product_id) {
            productSelect.value = String(initialData.product_id);
        }
        if (initialData?.qty) {
            qtyInput.value = String(initialData.qty);
        }

        itemsBody.appendChild(fragment);
        updateRowNumbersAndButtons();
        recalculateAll();
    }

    function calculateExpeditionSimulation(totalWeightKg, totalVolumeM3, totalDpp) {
        const checkboxes = Array.from(expeditionList.querySelectorAll('.expedition-checkbox'));
        const selectedIds = [];

        checkboxes.forEach((checkbox) => {
            const wrapper = checkbox.closest('.expedition-option');
            if (wrapper) {
                wrapper.classList.toggle('is-selected', checkbox.checked);
            }
            if (checkbox.checked) {
                selectedIds.push(checkbox.value);
            }
        });

        expeditionSimBody.innerHTML = '';

        if (selectedIds.length === 0) {
            const emptyRow = document.createElement('tr');
            const emptyCell = document.createElement('td');
            emptyCell.colSpan = 5;
            emptyCell.className = 'text-center text-slate-500 py-4';
            emptyCell.textContent = 'Pilih minimal 1 ekspedisi untuk melihat simulasi biaya.';
            emptyRow.appendChild(emptyCell);
            expeditionSimBody.appendChild(emptyRow);

            summaryTotalExpedition.textContent = `Rp ${formatIdr(0)}`;
            summaryCostRatio.textContent = '0,00%';
            return;
        }

        let totalExpeditionCost = 0;

        selectedIds.forEach((id) => {
            const exp = expeditionMap.get(String(id));
            if (!exp) {
                return;
            }

            const hasKgRate = exp.rate_per_kg !== null;
            const hasM3Rate = exp.rate_per_m3 !== null;

            const costKg = hasKgRate ? round2(totalWeightKg * Number(exp.rate_per_kg)) : 0;
            const costM3 = hasM3Rate ? round2(totalVolumeM3 * Number(exp.rate_per_m3)) : 0;

            let chargeBasis = 'M3';
            let selectedCost = costM3;

            if (hasKgRate && hasM3Rate) {
                chargeBasis = costKg >= costM3 ? 'KG' : 'M3';
                selectedCost = Math.max(costKg, costM3);
            } else if (hasKgRate) {
                chargeBasis = 'KG';
                selectedCost = costKg;
            }

            selectedCost = round2(selectedCost);
            totalExpeditionCost = round2(totalExpeditionCost + selectedCost);

            const tr = document.createElement('tr');

            const nameTd = document.createElement('td');
            nameTd.className = 'font-medium text-slate-800';
            nameTd.textContent = exp.name;

            const kgTd = document.createElement('td');
            kgTd.className = `text-right tabular-nums ${chargeBasis === 'KG' ? 'cost-highlight' : 'text-slate-600'}`;
            kgTd.textContent = hasKgRate ? `Rp ${formatIdr(costKg)}` : '-';

            const m3Td = document.createElement('td');
            m3Td.className = `text-right tabular-nums ${chargeBasis === 'M3' ? 'cost-highlight' : 'text-slate-600'}`;
            m3Td.textContent = hasM3Rate ? `Rp ${formatIdr(costM3)}` : '-';

            const basisTd = document.createElement('td');
            basisTd.className = 'text-center';
            const badge = document.createElement('span');
            badge.className = 'basis-badge';
            badge.textContent = chargeBasis;
            basisTd.appendChild(badge);

            const selectedTd = document.createElement('td');
            selectedTd.className = 'text-right tabular-nums cost-highlight';
            selectedTd.textContent = `Rp ${formatIdr(selectedCost)}`;

            tr.append(nameTd, kgTd, m3Td, basisTd, selectedTd);
            expeditionSimBody.appendChild(tr);
        });

        const costRatio = totalDpp > 0 ? round2((totalExpeditionCost / totalDpp) * 100) : 0;

        summaryTotalExpedition.textContent = `Rp ${formatIdr(totalExpeditionCost)}`;
        summaryCostRatio.textContent = `${formatDecimal(costRatio)}%`;
    }

    function syncProductSelectOptions() {
        const selects = Array.from(itemsBody.querySelectorAll('.item-product-select'));
        const selectedValues = selects.map((select) => select.value).filter((val) => val !== '');

        selects.forEach((select) => {
            const currentValue = select.value;
            Array.from(select.options).forEach((option) => {
                if (option.value === '') {
                    option.disabled = false;
                    return;
                }
                option.disabled = option.value !== currentValue && selectedValues.includes(option.value);
            });
        });
    }

    function recalculateAll() {
        syncProductSelectOptions();
        const rows = Array.from(itemsBody.querySelectorAll('.order-item-row'));
        let totalDpp = 0;
        let totalWeightKg = 0;
        let totalVolumeM3 = 0;

        rows.forEach((row) => {
            const productId = row.querySelector('.item-product-select').value;
            const qty = Math.max(0, Number.parseInt(row.querySelector('.item-qty-input').value || '0', 10) || 0);
            const product = productMap.get(String(productId));

            const unitBadge = row.querySelector('.item-unit-badge');
            const cartonCell = row.querySelector('.item-carton-qty');
            const priceCell = row.querySelector('.item-unit-price');
            const dppCell = row.querySelector('.item-subtotal-dpp');
            const weightCell = row.querySelector('.item-subtotal-weight');
            const volumeCell = row.querySelector('.item-subtotal-volume');

            if (!product || qty <= 0) {
                unitBadge.textContent = product ? product.unit : '-';
                priceCell.textContent = product ? `Rp ${formatIdr(Number(product.unit_price))}` : 'Rp 0,00';
                cartonCell.textContent = '0,00 KRT';
                dppCell.textContent = 'Rp 0,00';
                weightCell.textContent = '0,00';
                volumeCell.textContent = '0,00';
                return;
            }

            const unitPrice = Number(product.unit_price);
            const conversion = Math.max(1, Number(product.conversion));
            const cartonRaw = qty / conversion;

            const cartonQty = round2(cartonRaw);
            const subtotalDpp = round2(qty * unitPrice);
            const subtotalWeight = round2(cartonRaw * Number(product.weight_kg_per_carton));
            const subtotalVolume = round2(cartonRaw * Number(product.volume_m3_per_carton));

            totalDpp = round2(totalDpp + subtotalDpp);
            totalWeightKg = round2(totalWeightKg + subtotalWeight);
            totalVolumeM3 = round2(totalVolumeM3 + subtotalVolume);

            unitBadge.textContent = product.unit;
            priceCell.textContent = `Rp ${formatIdr(unitPrice)}`;
            cartonCell.textContent = `${formatDecimal(cartonQty)} ${product.cubic_unit}`;
            dppCell.textContent = `Rp ${formatIdr(subtotalDpp)}`;
            weightCell.textContent = formatDecimal(subtotalWeight);
            volumeCell.textContent = formatDecimal(subtotalVolume);
        });

        summaryTotalDpp.textContent = `Rp ${formatIdr(totalDpp)}`;
        summaryTotalWeight.textContent = `${formatDecimal(totalWeightKg)} kg`;
        summaryTotalVolume.textContent = `${formatDecimal(totalVolumeM3)} m3`;

        calculateExpeditionSimulation(totalWeightKg, totalVolumeM3, totalDpp);
    }

    addRowButton.addEventListener('click', () => addRow());

    itemsBody.addEventListener('change', (event) => {
        if (event.target.matches('.item-product-select, .item-qty-input')) {
            recalculateAll();
        }
    });

    itemsBody.addEventListener('input', (event) => {
        if (event.target.matches('.item-qty-input')) {
            recalculateAll();
        }
    });

    itemsBody.addEventListener('click', (event) => {
        const removeBtn = event.target.closest('.remove-row-btn');
        if (!removeBtn) {
            return;
        }
        const rows = itemsBody.querySelectorAll('.order-item-row');
        if (rows.length <= 1) {
            return;
        }
        removeBtn.closest('.order-item-row').remove();
        updateRowNumbersAndButtons();
        recalculateAll();
    });

    expeditionList.addEventListener('change', (event) => {
        if (event.target.matches('.expedition-checkbox')) {
            recalculateAll();
        }
    });

    if (oldItems.length > 0) {
        oldItems.forEach((item) => addRow(item));
    } else {
        addRow();
    }
}

document.addEventListener('DOMContentLoaded', initSalesOrderForm);
