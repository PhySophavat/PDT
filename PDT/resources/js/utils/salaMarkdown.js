export function renderMarkdown(text) {
  if (text == null) return '';
  let html = String(text);

  // Escape all HTML first so only our generated tags are rendered (XSS safe)
  html = escapeHtml(html);

  // Fenced code blocks
  const codeBlockMarkerOpen = '<!--SALA_CB_OPEN-->';
  const codeBlockMarkerClose = '<!--SALA_CB_CLOSE-->';
  html = html.replace(/```([\s\S]*?)```/g, (_, code) =>
    '\n' + codeBlockMarkerOpen + code.trim() + codeBlockMarkerClose + '\n'
  );

  // Inline code
  html = html.replace(/`([^`]+)`/g, '<code>$1</code>');

  const lines = html.split('\n');
  const out = [];
  let inList = false;
  let listType = null;

  for (const raw of lines) {
    const line = raw;

    // Fenced code block open
    if (line.startsWith(codeBlockMarkerOpen)) {
      if (inList) { out.push('</' + listType + '>'); inList = false; listType = null; }
      out.push('<pre><code>' + line.slice(codeBlockMarkerOpen.length) + '</code></pre>');
      continue;
    }
    if (line === codeBlockMarkerClose) continue;

    // Heading
    const h = line.match(/^(#{1,6})\s(.*)$/);
    if (h) {
      if (inList) { out.push('</' + listType + '>'); inList = false; listType = null; }
      out.push('<h' + h[1].length + '>' + inline(h[2]) + '</h' + h[1].length + '>');
      continue;
    }

    // Blockquote
    const bq = line.match(/^>\s?(.*)$/);
    if (bq) {
      if (inList) { out.push('</' + listType + '>'); inList = false; listType = null; }
      out.push('<blockquote>' + inline(bq[1]) + '</blockquote>');
      continue;
    }

    // Unordered / ordered list
    const ul = line.match(/^[-*]\s(.*)$/);
    const ol = line.match(/^\d+\.\s(.*)$/);
    if (ul || ol) {
      const type = ul ? 'ul' : 'ol';
      const content = (ul || ol)[1];
      if (!inList) { out.push('<' + type + '>'); inList = true; listType = type; }
      else if (listType !== type) { out.push('</' + listType + '><' + type + '>'); listType = type; }
      out.push('<li>' + inline(content) + '</li>');
      continue;
    }

    // Blank line: close list, paragraph break
    if (line.trim() === '') {
      if (inList) { out.push('</' + listType + '>'); inList = false; listType = null; }
      out.push('');
      continue;
    }

    // Regular paragraph line
    if (inList) { out.push('</' + listType + '>'); inList = false; listType = null; }
    out.push('<p>' + inline(line) + '</p>');
  }
  if (inList) out.push('</' + listType + '>');

  return out.join('\n');
}

function escapeHtml(s) {
  return s
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
}

function escapeAttr(s) {
  return s.replace(/"/g, '&quot;');
}

function inline(s) {
  return s
    // Links (http/https only)
    .replace(/\[([^\]]+)\]\(([^)]+)\)/g, (_, label, url) =>
      /^https?:\/\//i.test(url)
        ? '<a href="' + escapeAttr(url) + '" target="_blank" rel="nofollow noreferrer noopener">' + label + '</a>'
        : label
    )
    // Bold
    .replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>')
    // Italic
    .replace(/\*([^*]+)\*/g, '<em>$1</em>');
}
