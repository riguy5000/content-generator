/**
 * Bulk Publish Dynamic Pages — Admin JavaScript
 *
 * Handles CSV upload, preview, column mapping, and publish actions.
 *
 * @package SEOGenerator
 */

(function ($) {
  'use strict';

  if (typeof bulkPublishData === 'undefined') return;

  const { ajaxUrl, nonce, pageTemplates, siteUrl } = bulkPublishData;

  // Populate template dropdown from DB data.
  const $templateSelect = $('#page-template-select');
  if ($templateSelect.length && pageTemplates) {
    $templateSelect.empty();
    Object.keys(pageTemplates).forEach(function (slug) {
      $templateSelect.append(
        '<option value="' + escapeHtml(slug) + '">' +
        escapeHtml(pageTemplates[slug].label) + '</option>'
      );
    });
  }

  // ── Template Preview ───────────────────────────────────────

  let currentDevice = 'desktop';

  function updateTemplatePreview() {
    var slug = $templateSelect.val();
    if (!slug || !pageTemplates[slug] || !siteUrl) return;

    var blocks = pageTemplates[slug].defaultOrder;
    if (!blocks || !blocks.length) return;

    var url = siteUrl + '/preview?blocks=' + blocks.join(',');
    $('#bulk-preview-iframe').attr('src', url);
  }

  function setDevice(device) {
    currentDevice = device;
    var $frame = $('#bulk-device-frame');
    $frame.removeClass('desktop-frame mobile-frame').addClass(device + '-frame');

    $('#bulk-device-toggle .device-toggle-btn').removeClass('active');
    $('#bulk-device-toggle .device-toggle-btn[data-device="' + device + '"]').addClass('active');
  }

  // Device toggle click handler.
  $(document).on('click', '#bulk-device-toggle .device-toggle-btn', function () {
    setDevice($(this).data('device'));
  });

  // Update preview when template changes.
  $templateSelect.on('change', updateTemplatePreview);

  // Load initial preview on page load.
  updateTemplatePreview();

  let uploadedRows = [];
  let uploadedHeaders = [];

  // ── Step 1: CSV Upload ───────────────────────────────────────

  $('#bulk-publish-upload-form').on('submit', function (e) {
    e.preventDefault();

    const fileInput = document.getElementById('csv-file-input');
    if (!fileInput.files.length) {
      showStatus('#upload-status', 'Please select a CSV file.', 'error');
      return;
    }

    const formData = new FormData();
    formData.append('action', 'bulk_publish_upload');
    formData.append('nonce', nonce);
    formData.append('csv_file', fileInput.files[0]);

    showStatus('#upload-status', 'Uploading and parsing CSV...', 'info');

    $.ajax({
      url: ajaxUrl,
      type: 'POST',
      data: formData,
      processData: false,
      contentType: false,
      success: function (response) {
        if (response.success) {
          uploadedHeaders = response.data.headers;
          uploadedRows = response.data.rows;

          showStatus('#upload-status',
            response.data.metadata.total_rows + ' rows found (' +
            response.data.metadata.valid_rows + ' valid).', 'success');

          renderPreview();
          $('#step-configure').slideDown();
          $('#step-publish').slideDown();
        } else {
          showStatus('#upload-status', response.data.message, 'error');
        }
      },
      error: function () {
        showStatus('#upload-status', 'Upload failed. Please try again.', 'error');
      },
    });
  });

  // ── Step 2: Preview ──────────────────────────────────────────

  function renderPreview() {
    const $thead = $('#csv-preview-thead').empty();
    const $tbody = $('#csv-preview-tbody').empty();

    // Headers.
    let headerRow = '<tr>';
    headerRow += '<th>#</th>';
    uploadedHeaders.forEach(function (h) {
      headerRow += '<th>' + escapeHtml(h) + '</th>';
    });
    headerRow += '</tr>';
    $thead.html(headerRow);

    // Rows.
    const maxPreview = Math.min(uploadedRows.length, 50);
    for (let i = 0; i < maxPreview; i++) {
      let row = '<tr><td>' + (i + 1) + '</td>';
      const cells = uploadedRows[i];
      for (let j = 0; j < uploadedHeaders.length; j++) {
        row += '<td>' + escapeHtml(cells[j] || '') + '</td>';
      }
      row += '</tr>';
      $tbody.append(row);
    }

    // Summary.
    const total = uploadedRows.length;
    const template = $('#page-template-select').val();
    const templateLabel = pageTemplates[template]
      ? pageTemplates[template].label
      : template;

    $('#csv-summary').html(
      '<strong>' + total + '</strong> pages will be published using the <strong>' +
      escapeHtml(templateLabel) + '</strong> template. ' +
      'AI will generate unique content for each page\'s content slots.'
    );
  }

  $('#page-template-select').on('change', renderPreview);

  // ── Step 3: Publish ──────────────────────────────────────────

  $('#btn-publish-immediate').on('click', function () {
    processPublish('immediate');
  });

  $('#btn-publish-queued').on('click', function () {
    processPublish('queued');
  });

  function processPublish(mode) {
    const template = $('#page-template-select').val();

    $('#btn-publish-immediate, #btn-publish-queued').prop('disabled', true);
    $('#publish-progress').show();
    updateProgress(0, 'Starting...');

    if (mode === 'immediate') {
      updateProgress(10, 'Generating AI content and publishing pages...');
    } else {
      updateProgress(10, 'Queuing pages for background processing...');
    }

    $.ajax({
      url: ajaxUrl,
      type: 'POST',
      data: {
        action: 'bulk_publish_process',
        nonce: nonce,
        mode: mode,
        page_template: template,
        column_mapping: JSON.stringify({}), // Auto-detect
      },
      timeout: 300000, // 5 minute timeout for immediate mode.
      success: function (response) {
        if (response.success) {
          updateProgress(100, 'Complete!');

          if (response.data.results) {
            renderResults(response.data);
          } else {
            // Queued mode.
            $('#step-results').slideDown();
            $('#results-summary')
              .css('background', '#d1e7dd')
              .html('<strong>' + response.data.message + '</strong>');
          }
        } else {
          updateProgress(0, 'Error: ' + response.data.message);
        }

        $('#btn-publish-immediate, #btn-publish-queued').prop('disabled', false);
      },
      error: function (xhr) {
        let msg = 'Request failed.';
        if (xhr.status === 0) msg = 'Request timed out. Try using "Queue" mode for large batches.';
        updateProgress(0, msg);
        $('#btn-publish-immediate, #btn-publish-queued').prop('disabled', false);
      },
    });
  }

  function renderResults(data) {
    $('#step-results').slideDown();

    let bgColor = '#d1e7dd';
    if (data.failed > 0) bgColor = '#fff3cd';
    if (data.flagged > 0 && data.failed === 0) bgColor = '#fff3cd';

    let summaryHtml = '<strong>' + data.succeeded + '</strong> pages published successfully.';
    if (data.failed > 0) summaryHtml += ' <strong>' + data.failed + '</strong> failed.';
    if (data.flagged > 0) summaryHtml += ' <strong style="color:#856404">' + data.flagged + '</strong> with validation warnings.';

    $('#results-summary').css('background', bgColor).html(summaryHtml);

    const $tbody = $('#results-tbody').empty();
    if (!data.results) return;

    data.results.forEach(function (r) {
      const hasWarnings = r.validation_issues && r.validation_issues.length > 0;
      let statusClass, statusIcon;
      if (!r.success) {
        statusClass = 'color: #d63638';
        statusIcon = '&#10007;';
      } else if (hasWarnings) {
        statusClass = 'color: #856404';
        statusIcon = '&#9888;';
      } else {
        statusClass = 'color: #0a7c3e';
        statusIcon = '&#10003;';
      }

      let messageHtml = escapeHtml(r.message);
      if (hasWarnings) {
        messageHtml += '<div style="margin-top:4px;font-size:12px;color:#856404">';
        r.validation_issues.forEach(function (issue) {
          messageHtml += '<div>&#9888; <strong>' + escapeHtml(issue.block_id) + '.' + escapeHtml(issue.slot_name) +
            '</strong>: ' + escapeHtml(issue.message) + ' <em>(' + escapeHtml(issue.rule) + ')</em></div>';
        });
        messageHtml += '</div>';
      }

      $tbody.append(
        '<tr>' +
        '<td>' + escapeHtml(r.keyword) + '</td>' +
        '<td>' + (r.success && siteUrl
          ? '<a href="' + siteUrl + '/' + encodeURI(r.slug) + '" target="_blank" rel="noopener"><code>/' + escapeHtml(r.slug) + '</code></a>'
          : '<code>/' + escapeHtml(r.slug) + '</code>') + '</td>' +
        '<td style="' + statusClass + '">' + statusIcon + '</td>' +
        '<td>' + messageHtml + '</td>' +
        '</tr>'
      );
    });
  }

  // ── Helpers ──────────────────────────────────────────────────

  function updateProgress(percent, text) {
    $('#progress-bar').css('width', percent + '%');
    $('#progress-text').text(text);
  }

  function showStatus(selector, message, type) {
    const colors = {
      success: '#d1e7dd',
      error: '#f8d7da',
      info: '#cfe2ff',
    };

    $(selector)
      .show()
      .html('<p style="margin: 0; padding: 8px 12px; background: ' +
        (colors[type] || colors.info) +
        '; border-radius: 4px;">' + escapeHtml(message) + '</p>');
  }

  function escapeHtml(text) {
    const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
    return String(text).replace(/[&<>"']/g, function (m) { return map[m]; });
  }

})(jQuery);
