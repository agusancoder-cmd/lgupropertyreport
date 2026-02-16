<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Inventory Custodian Slip — Editable</title>
<style>
  :root{
    --paper-w: 900px;
    --muted:#6b7280;
    --border:#222;
    --card:#fff;
    --accent:#222;
    font-family: "Consolas", monospace;
    color: #111;
  }
  body{
    background:#f4f6fb;
    display:flex;
    gap:20px;
    justify-content:center;
    padding:24px;
    box-sizing:border-box;
  }

  .paper{
    width: var(--paper-w);
    background:var(--card);
    padding:18px;
    box-shadow: 0 6px 22px rgba(10,20,40,0.08);
    border:1px solid #d8dce6;
  }

  header{
    text-align:center;
    margin-bottom:6px;
  }
  header h2{
    margin:0;
    letter-spacing:2px;
    font-size:20px;
    font-weight:700;
  }

  .top-row{
    display:flex;
    justify-content:space-between;
    gap:12px;
    margin:12px 0;
  }
  .top-left, .top-right{
    font-size:14px;
  }
  .top-left label, .top-right label{
    display:block;
    font-weight:600;
    margin-bottom:4px;
  }

  table.form-table{
    width:100%;
    border-collapse:collapse;
    margin-top:6px;
  }
  table.form-table th, table.form-table td{
    border:1px solid var(--border);
    padding:6px 6px;
    text-align:left;
    vertical-align:top;
    font-size:12px;
    white-space:nowrap;
  }
  table.form-table th{
    background:#e7c786;
    color:#000;
    font-weight:700;
    text-align:center;
  }

  td.center { text-align:center; width:60px; }
  td.price { text-align:right; min-width:80px; }
  .desc{ min-height:36px; white-space:normal; }

  .sign-row{
    display:flex;
    gap:14px;
    margin-top:16px;
  }
  .sign-box{
    flex:1;
    border:1px solid var(--border);
    padding:12px;
    min-height:120px;
    box-sizing:border-box;
  }
  .sign-box .title{ font-weight:700; margin-bottom:4px; }
  .muted{ color:var(--muted); font-size:13px; }

  .controls{
    display:flex;
    gap:8px;
    justify-content:flex-end;
    margin-top:12px;
  }
  button{
    padding:8px 12px;
    background:#fff;
    border:1px solid #999;
    border-radius:6px;
    cursor:pointer;
    font-weight:600;
  }
  button.primary{
    background:#1f2937;
    color:#fff;
    border-color:transparent;
  }

  [contenteditable="true"]{
    outline: none;
    width:100%;
    border:0;
    background:transparent;
    font:inherit;
    padding:0;
    margin:0;
  }

  @media print {
    body{ background:white; }
    .controls, .no-print{ display:none; }
    table.form-table th {
      background:#e7c786 !important;
      color:#000 !important;
      -webkit-print-color-adjust: exact;
      print-color-adjust: exact;
    }
  }
</style>
</head>

<body>
<div class="paper" id="paper">
  <header><h2>INVENTORY CUSTODIAN SLIP</h2></header>

  <div class="top-row">
    <div class="top-left">
      <label>LGU / Office</label>
      <div contenteditable="true" id="lgu">Bunawan, ADS</div>
      <label style="margin-top:8px;">Fund</label>
      <div contenteditable="true" id="fund">GF</div>
    </div>
    <div class="top-right">
      <label>ICS #</label>
      <div contenteditable="true" id="ics">MSWDO-2023-08-01</div>
      <label style="margin-top:8px;">Appendix</label>
      <div contenteditable="true" id="appendix">52</div>
    </div>
  </div>

  <table class="form-table" id="itemsTable" role="grid">
    <thead>
      <tr>
        <th>Quantity</th>
        <th>Unit</th>
        <th>Unit Cost</th>
        <th>Total Cost</th>
        <th>Description</th>
        <th>Inventory Item No.</th>
        <th>Estimated Useful Life</th>
      </tr>
    </thead>

    <tbody id="itemsBody">
      <tr>
        <td class="center"><div contenteditable="true">1</div></td>
        <td class="center"><div contenteditable="true">unit</div></td>
        <td class="price"><div contenteditable="true">₱13,000.00</div></td>
        <td class="price"><div contenteditable="true">₱13,000.00</div></td>
        <td class="desc"><div contenteditable="true">EPSON L3250 Printer<br>Print Copy/Scan Wifi<br>SN: X8JZ043553</div></td>
        <td><div contenteditable="true">GF-012-2023</div></td>
        <td><div contenteditable="true">5 Years</div></td>
      </tr>
    </tbody>
  </table>

  <div class="controls no-print">
    <button onclick="addRow()">+ Add Row</button>
    <button onclick="removeRow()">− Remove Row</button>
    <button onclick="exportJSON()">Export JSON</button>
    <button onclick="importJSONPrompt()">Import JSON</button>
    <button onclick="clearAll()">Clear</button>
    <button class="primary" onclick="window.print()">Print / Save as PDF</button>
  </div>

  <div class="sign-row">
    <div class="sign-box">
      <div class="title" style="margin-bottom:50px;">Received from:&nbsp;&nbsp;</div>
      <div contenteditable="true" id="receivedFromName" style="font-weight:700; text-align:center;">DEAN GERALD G. LUNA</div>
      <div class="muted" style="text-align:center;">Signature Over Printed Name</div>
      <div contenteditable="true" class="muted" style="text-align:center;">Gen. Services Officer-Designate / Position/Office</div>
      <div style="margin-top:8px; text-align:center;">Date: <span contenteditable="true" id="receivedFromDate">August 4, 2023</span></div>
    </div>

    <div class="sign-box">
      <div class="title" style="margin-bottom:50px;">Received by:&nbsp;&nbsp;</div>
      <div contenteditable="true" id="receivedByName" style="font-weight:700; text-align:center;">SUSAN S. MORALA, RSW</div>
      <div class="muted" style="text-align:center;">Signature Over Printed Name</div>
      <div contenteditable="true" class="muted" style="text-align:center;">MSWD-Officer / Position/Office</div>
      <div style="margin-top:8px; text-align:center;">Date: <span contenteditable="true" id="receivedByDate">August 4, 2023</span></div>
    </div>
  </div>

  <div style="margin-top:10px; font-size:12px; color:var(--muted)">
    For Use of Supply and/or Property Division/Unit
  </div>
</div>

<script>
function addRow() {
  const tbody = document.getElementById('itemsBody');
  const tr = document.createElement('tr');
  tr.innerHTML = `
    <td class="center"><div contenteditable="true"></div></td>
    <td class="center"><div contenteditable="true"></div></td>
    <td class="price"><div contenteditable="true"></div></td>
    <td class="price"><div contenteditable="true"></div></td>
    <td class="desc"><div contenteditable="true"></div></td>
    <td><div contenteditable="true"></div></td>
    <td><div contenteditable="true"></div></td>
  `;
  tbody.appendChild(tr);
  tr.querySelector('[contenteditable]').focus();
}

function removeRow() {
  const tbody = document.getElementById('itemsBody');
  if (tbody.rows.length > 0) tbody.removeChild(tbody.lastElementChild);
}

function exportJSON() {
  const obj = {
    lgu: lgu.innerHTML,
    fund: fund.innerText,
    ics: ics.innerText,
    appendix: appendix.innerText,
    items: [],
    receivedFrom: {
      name: receivedFromName.innerText,
      date: receivedFromDate.innerText,
    },
    receivedBy: {
      name: receivedByName.innerText,
      date: receivedByDate.innerText,
    }
  };
  for (const row of itemsBody.rows) {
    const tds = row.querySelectorAll('td');
    obj.items.push({
      qty: tds[0].innerText.trim(),
      unit: tds[1].innerText.trim(),
      unitCost: tds[2].innerText.trim(),
      totalCost: tds[3].innerText.trim(),
      description: tds[4].innerHTML.trim(),
      invNo: tds[5].innerText.trim(),
      usefulLife: tds[6].innerText.trim()
    });
  }
  const dataStr = "data:text/json;charset=utf-8," +
    encodeURIComponent(JSON.stringify(obj, null, 2));
  const dl = document.createElement('a');
  dl.href = dataStr;
  dl.download = 'inventory-slip.json';
  document.body.appendChild(dl);
  dl.click();
  dl.remove();
}

function importJSONPrompt() {
  const txt = prompt("Paste previously exported JSON here:");
  if (!txt) return;
  try { loadFromObject(JSON.parse(txt)); }
  catch (e) { alert("Invalid JSON: " + e.message); }
}

function loadFromObject(obj) {
  lgu.innerHTML = obj.lgu || '';
  fund.innerText = obj.fund || '';
  ics.innerText = obj.ics || '';
  appendix.innerText = obj.appendix || '';
  receivedFromName.innerText = obj.receivedFrom?.name || '';
  receivedFromDate.innerText = obj.receivedFrom?.date || '';
  receivedByName.innerText = obj.receivedBy?.name || '';
  receivedByDate.innerText = obj.receivedBy?.date || '';

  itemsBody.innerHTML = '';
  (obj.items || []).forEach(it => {
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td class="center"><div contenteditable="true">${it.qty || ''}</div></td>
      <td class="center"><div contenteditable="true">${it.unit || ''}</div></td>
      <td class="price"><div contenteditable="true">${it.unitCost || ''}</div></td>
      <td class="price"><div contenteditable="true">${it.totalCost || ''}</div></td>
      <td class="desc"><div contenteditable="true">${it.description || ''}</div></td>
      <td><div contenteditable="true">${it.invNo || ''}</div></td>
      <td><div contenteditable="true">${it.usefulLife || ''}</div></td>
    `;
    itemsBody.appendChild(tr);
  });
  if (itemsBody.rows.length === 0) addRow();
}

function clearAll(){
  if (!confirm("Clear the whole form? This cannot be undone.")) return;
  lgu.innerText = '';
  fund.innerText = '';
  ics.innerText = '';
  appendix.innerText = '';
  itemsBody.innerHTML = '';
  addRow();
  receivedFromName.innerText = '';
  receivedFromDate.innerText = '';
  receivedByName.innerText = '';
  receivedByDate.innerText = '';
}
</script>

</body>
</html>
