// Author: Karan Gandhi
function escapeHtml(str) {
  const htmlEntities = {
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#39;'
  };

  return String(str).replace(/[&<>"']/g, (match) => htmlEntities[match]);
}
