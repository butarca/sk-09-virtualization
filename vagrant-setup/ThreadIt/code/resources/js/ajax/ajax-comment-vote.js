(function () {
    var forms = document.querySelectorAll('.js-comment-vote');

    forms.forEach(function (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            
            var fd = new FormData(form);
            var payload = {
                thread_id: fd.get('thread_id'),
                comment_id: fd.get('comment_id'),
                vote: fd.get('vote')
            };
            
            var url = form.action || ((window.BASE_URL || '') + 'thread/ajax/comment/vote');
            
            fetch(url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams(payload).toString()
            }).then(function (res) {
                return res.json();
            }).then(function (json) {
                if (!json.ok) {
                    console.error('Vote failed: ' + (json.error || 'Unknown error'));
                    return;
                }
                
                var cmtId = form.querySelector('input[name="comment_id"]').value;
                var card = document.querySelector('[data-comment-card="' + cmtId + '"]');
                
                if (!card) {
                    console.error('Card not found');
                    return;
                }
                
                var plus = card.querySelector('[data-comment-vote-plus-badge]');
                var minus = card.querySelector('[data-comment-vote-minus-badge]');
                
                if (plus && json.commentVotePlus !== undefined) {
                    plus.textContent = '+ ' + json.commentVotePlus;
                }
                
                if (minus && json.commentVoteMinus !== undefined) {
                    minus.textContent = '- ' + json.commentVoteMinus;
                }
                
                var btns = card.querySelectorAll('[data-comment-vote-button]');
                btns.forEach(function (btn) {
                    var v = parseInt(btn.getAttribute('data-comment-vote-button'), 10);
                    if (v === json.userVote) {
                        btn.classList.add('active');
                    } else {
                        btn.classList.remove('active');
                    }
                });
            }).catch(function (err) {
                console.error('Request failed: ' + err);
            });
        });
    });
})();