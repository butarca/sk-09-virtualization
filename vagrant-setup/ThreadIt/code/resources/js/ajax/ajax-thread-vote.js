(function () {
    let forms = document.querySelectorAll('.js-thread-vote');

    forms.forEach(function (form) {
        form.addEventListener('submit', function (e) {
            //console.log('Vote form submitted');

            e.preventDefault();

            var fd = new FormData(form);
            var payload = {
                thread_id: fd.get('thread_id'),
                vote: fd.get('vote')
            };
            
            var url = form.action || ((window.BASE_URL || '') + 'thread/ajax/vote');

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

                var card = form.closest('[data-thread-card]');
                var plus, minus, buttons;
                
                if (card) {
                    plus = card.querySelector('[data-thread-vote-plus-badge]');
                    minus = card.querySelector('[data-thread-vote-minus-badge]');
                    buttons = card.querySelectorAll('[data-thread-vote-button]');
                } else {
                    plus = document.querySelector('[data-thread-vote-plus-badge]');
                    minus = document.querySelector('[data-thread-vote-minus-badge]');
                    buttons = document.querySelectorAll('[data-thread-vote-button]');
                }

                if (plus && json.threadVotePlus !== undefined) {
                    plus.textContent = '+ ' + json.threadVotePlus;
                }

                if (minus && json.threadVoteMinus !== undefined) {
                    minus.textContent = '- ' + json.threadVoteMinus;
                }

                buttons.forEach(function (btn) {
                    var v = parseInt(btn.getAttribute('data-thread-vote-button'), 10);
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