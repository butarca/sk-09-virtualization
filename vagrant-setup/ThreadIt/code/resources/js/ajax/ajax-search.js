(function () {
  var form = document.querySelector('form[action$="/search"], form[action="' + (window.BASE_URL || '') + 'search"]');

  if (!form) return;

  form.addEventListener('submit', function (e) {
    e.preventDefault();

    var input = form.querySelector('input[name="q"]');
    var q = input ? input.value.trim() : '';

    if (!q) {
      window.location.href = (window.BASE_URL || '') + 'search?q=' + encodeURIComponent(q);
      return;
    }

    var url = (window.BASE_URL || '') + 'search/ajax?q=' + encodeURIComponent(q);

    fetch(url, { method: 'GET', headers: { 'Accept': 'application/json' } }).then(function (res) {
      return res.json();
    }).then(function (json) {
      if (!json.ok) {
        window.location.href = (window.BASE_URL || '') + 'search?q=' + encodeURIComponent(q);
        return;
      }

      if (json.pageHtml) {
        document.documentElement.innerHTML = json.pageHtml;
        return;
      }

      if (json.resultsHtml) {
        var root = document.querySelector('#search-results');
        if (!root) {
          root = document.body;
        }
        root.innerHTML = json.resultsHtml;
        return;
      }

      window.location.href = (window.BASE_URL || '') + 'search?q=' + encodeURIComponent(q);
    }).catch(function (err) {
      window.location.href = (window.BASE_URL || '') + 'search?q=' + encodeURIComponent(q);
    });
  });
})();