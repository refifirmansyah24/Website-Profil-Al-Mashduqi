(function () {
  var FALLBACK_SRC = "/images/eror.png"; // pastikan ada di /public/images/

  function applyFallback(img) {
    if (!img) return;
    if (img.dataset.fallbackApplied === "1") return;
    img.dataset.fallbackApplied = "1";
    img.src = FALLBACK_SRC;
  }

  function wireUp(img) {
    if (!img) return;
    img.addEventListener("error", function onErr() {
      img.removeEventListener("error", onErr);
      if (img.src.includes(FALLBACK_SRC)) return;
      applyFallback(img);
    }, { once: true });

    var raw = img.getAttribute("src");
    if (!raw || raw.trim() === "" || raw === "#" || raw === "/") {
      applyFallback(img);
    }
  }

  document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll("img").forEach(wireUp);
  });

  var mo = new MutationObserver(function (mutations) {
    for (var m of mutations) {
      m.addedNodes.forEach(function (node) {
        if (node.nodeType !== 1) return;
        if (node.tagName === "IMG") wireUp(node);
        else if (node.querySelectorAll) node.querySelectorAll("img").forEach(wireUp);
      });
    }
  });
  mo.observe(document.documentElement, { childList: true, subtree: true });
})();
