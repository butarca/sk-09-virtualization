(function () {
  var form = document.querySelector('[data-comment-form]');

  if (!form) return;

  var list = document.querySelector('[data-comments-list]');
  var err = document.createElement('div');
  err.className = 'alert alert-danger mt-3';
  err.style.display = 'none';
  form.parentElement.insertBefore(err, form);

  form.addEventListener('submit', function (e) {
    e.preventDefault();

    err.style.display = 'none';

    var fd = new FormData(form);
    var data = {
      thread_id: fd.get('thread_id'),
      content: fd.get('content')
    };

    fetch((window.BASE_URL || '') + 'thread/ajax/comment', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: new URLSearchParams(data).toString()
    }).then(function (res) {
      return res.json();
    }).then(function (json) {
      if (!json.ok) {
        err.textContent = json.error || 'Failed to post comment.';
        err.style.display = 'block';
        return;
      }

      if (list) {
        var div = document.createElement('div');
        div.innerHTML = json.commentHtml;
        list.appendChild(div.firstElementChild);
      }

      var txt = form.querySelector('textarea[name="content"]');
      if (txt) {
        txt.value = '';
      }
    }).catch(function (err) {
      err.textContent = 'Unexpected server response.';
      err.style.display = 'block';
    });
  });
})();