// Load Chatwoot SDK secara global (CSR), dipanggil sekali dari main.js
export function loadChatwoot({ baseUrl, websiteToken }) {
  (function (d, t) {
    const g = d.createElement(t);
    const s = d.getElementsByTagName(t)[0];
    g.src = baseUrl + '/packs/js/sdk.js';
    g.defer = true;
    g.async = true;
    s.parentNode.insertBefore(g, s);
    g.onload = function () {
      window.chatwootSDK.run({
        websiteToken,
        baseUrl,
      });
    };
  })(document, 'script');
}

// Set identitas user setelah backend mengembalikan identifier_hash (HMAC)
// Wajib menyertakan identifier_hash karena Identity Validation aktif dari awal.
export function identifyChatwootUser({ identifier, identifierHash, name, customAttributes }) {
  if (!window.$chatwoot) {
    console.warn('Chatwoot belum siap, tunggu event chatwoot:ready');
    return;
  }

  window.$chatwoot.setUser(identifier, {
    name,
    identifier_hash: identifierHash,
  });

  if (customAttributes) {
    window.$chatwoot.setCustomAttributes(customAttributes);
  }
}
