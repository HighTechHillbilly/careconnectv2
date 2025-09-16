<?php
// PATH: /public_html/idahosky.us/careconnect/admin/sms/sms_bulk.php
// NOTE: UI-only bulk sender. It calls existing /api/sms/sms_send.php with fields "to" and "body".
// This page DOES NOT modify or require any change to your /api/ backend.

session_start();
require_once __DIR__ . '/../../includes/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Bulk SMS - CareConnect</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="/assets/css/style.css" rel="stylesheet">
  <link rel="icon" href="/assets/img/logo/favicon.ico">
  <style>
    .mono { font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", monospace; }
    .small-muted { font-size:.88rem; color:#64748b; }
    .sticky-actions { position: sticky; top: 0; background: #fff; z-index: 5; padding-top: .5rem; }
  </style>
</head>
<body>
  <?php include __DIR__ . '/../../includes/navigation.php'; ?>

  <div class="container mt-4">
    <h1 class="mb-3"><i class="bi bi-megaphone"></i> Bulk SMS</h1>

    <div class="card shadow-sm">
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Recipient Numbers (one per line, or comma/space-separated)</label>
            <textarea id="numbers" class="form-control mono" rows="8" placeholder="+12085551234
+12085554321, +12085557654
2085559876"></textarea>
            <div class="small-muted mt-1">
              Tips: E.164 (+1...) preferred. We’ll trim spaces and dedupe. The backend endpoint remains <span class="mono">/api/sms/sms_send.php</span> with fields <span class="mono">to</span> and <span class="mono">body</span>.
            </div>
          </div>
          <div class="col-md-6">
            <label class="form-label">Message</label>
            <textarea id="body" class="form-control" rows="8" placeholder="Your message to all selected recipients…" maxlength="1000"></textarea>
            <div class="small-muted mt-1">
              Ensure content complies with your SMS opt-in/opt-out policy. Replies like STOP will be handled by your existing webhook.
            </div>
          </div>
        </div>

        <div class="row align-items-center mt-3 sticky-actions">
          <div class="col-auto">
            <button id="btn-validate" class="btn btn-outline-secondary">
              <i class="bi bi-list-check"></i> Validate & Preview
            </button>
          </div>
          <div class="col-auto">
            <button id="btn-send" class="btn btn-primary" disabled>
              <i class="bi bi-send"></i> Send Bulk SMS
            </button>
          </div>
          <div class="col">
            <div class="progress" role="progressbar" aria-label="Bulk send progress" aria-valuemin="0" aria-valuemax="100">
              <div id="progressBar" class="progress-bar" style="width: 0%">0%</div>
            </div>
          </div>
        </div>

        <div id="summary" class="mt-3 small-muted"></div>

        <div class="table-responsive mt-3">
          <table class="table table-sm table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th style="width: 40%">Number</th>
                <th>Status</th>
                <th>Provider SID</th>
                <th>Message</th>
              </tr>
            </thead>
            <tbody id="resultsBody"></tbody>
          </table>
        </div>

      </div>
    </div>
  </div>

  <!-- JS -->
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
  <script>
    const endpoint = '/api/sms/sms_send.php'; // DO NOT CHANGE; uses existing, working API

    function parseNumbers(raw) {
      // Split by newline, comma, or whitespace; trim; drop empty; dedupe
      const tokens = (raw || '')
        .split(/[\n,\s]+/g)
        .map(t => t.trim())
        .filter(Boolean);

      // Dedupe while preserving order
      const seen = new Set();
      const out = [];
      for (const t of tokens) {
        if (!seen.has(t)) {
          seen.add(t);
          out.push(t);
        }
      }
      return out;
    }

    function setProgress(current, total) {
      const pct = total ? Math.round((current / total) * 100) : 0;
      const bar = document.getElementById('progressBar');
      bar.style.width = pct + '%';
      bar.textContent = pct + '%';
    }

    function addRow(number, status, sid, msg) {
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td class="mono">${number}</td>
        <td>${status}</td>
        <td class="mono">${sid || ''}</td>
        <td>${msg ? String(msg).replace(/</g,'&lt;') : ''}</td>
      `;
      document.getElementById('resultsBody').appendChild(tr);
    }

    let queue = [];
    let sending = false;

    function validatePreview() {
      const numbers = parseNumbers(document.getElementById('numbers').value);
      const body = document.getElementById('body').value.trim();

      $('#resultsBody').empty();
      $('#summary').text('');
      setProgress(0, numbers.length);

      if (!numbers.length) {
        $('#summary').text('Enter at least one phone number.');
        $('#btn-send').prop('disabled', true);
        return;
      }
      if (!body) {
        $('#summary').text('Message body is required.');
        $('#btn-send').prop('disabled', true);
        return;
      }

      // Preview rows
      numbers.forEach(n => addRow(n, '<span class="badge text-bg-secondary">Ready</span>', '', ''));
      $('#summary').text(`Ready to send ${numbers.length} message(s).`);
      $('#btn-send').prop('disabled', false);

      // Prepare queue
      queue = numbers.map(n => ({ to: n, body }));
    }

    async function sendNext(index, total, ok, fail) {
      if (index >= queue.length) {
        $('#summary').html(`Completed. <span class="text-success">${ok}</span> success, <span class="text-danger">${fail}</span> failed.`);
        sending = false;
        return;
      }

      const { to, body } = queue[index];

      try {
        // Use application/x-www-form-urlencoded to match your working API expectations
        const form = new URLSearchParams();
        form.set('to', to);
        form.set('body', body);

        const res = await fetch(endpoint, {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: form.toString()
        });

        const json = await res.json().catch(() => ({}));
        if (res.ok && json && json.success) {
          addRow(to, '<span class="badge text-bg-success">Sent</span>', json.sid || '', '');
          ok += 1;
        } else {
          const msg = (json && json.error) ? json.error : `HTTP ${res.status}`;
          addRow(to, '<span class="badge text-bg-danger">Failed</span>', json.sid || '', msg);
          fail += 1;
        }
      } catch (err) {
        addRow(to, '<span class="badge text-bg-danger">Failed</span>', '', err.message || 'Network error');
        fail += 1;
      }

      setProgress(index + 1, total);
      // Small delay to avoid hammering provider/webhook (adjust as needed)
      setTimeout(() => sendNext(index + 1, total, ok, fail), 150);
    }

    $('#btn-validate').on('click', validatePreview);

    $('#btn-send').on('click', function() {
      if (sending) return;
      if (!queue || !queue.length) { validatePreview(); return; }
      sending = true;
      $('#resultsBody').empty();
      $('#summary').text('Sending…');
      setProgress(0, queue.length);
      sendNext(0, queue.length, 0, 0);
    });
  </script>
</body>
</html>
