<?php
$activePage = $activePage ?? '';
?>
        </main>
    </div>
</div>
    <script>
        (function () {
            var button = document.getElementById('navToggle');
            if (!button) { return; }

            var root  = document.documentElement;
            var phone = window.matchMedia('(max-width: 991.98px)');

            function reflect() {
                button.setAttribute('aria-expanded', root.classList.contains('nav-collapsed') ? 'false' : 'true');
            }

            button.addEventListener('click', function () {
                var closed = root.classList.toggle('nav-collapsed');
                try { localStorage.setItem(phone.matches ? 'nav:phone' : 'nav:desktop', closed ? 'closed' : 'open'); } catch (e) {}
                reflect();
            });

            reflect();
        })();
    </script>

    <!--The popup skeleton-->
    <dialog class="app-dialog" id="appDialog" aria-labelledby="dlgTitle">
        <form method="dialog">
            <div class="app-dialog-head">
                <svg class="app-dialog-icon" viewBox="0 0 24 24" aria-hidden="true"><path id="dlgIcon" d=""/></svg>
                <h2 class="app-dialog-title" id="dlgTitle"></h2>
            </div>
            <div class="app-dialog-body">
                <p class="app-dialog-message" id="dlgMessage"></p>
                <p class="app-dialog-hint" id="dlgHint"></p>
            </div>
            <div class="app-dialog-foot">
                <div class="actions">
                    <button type="submit" class="btn btn-clear" id="dlgCancel" value="cancel">Cancel</button>
                    <button type="submit" class="btn btn-save" id="dlgOk" value="ok">OK</button>
                </div>
            </div>
        </form>
    </dialog>

    <script>
        var AppDialog = (function () {
            

            var ICONS = {
                error:   'M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z',
                danger:  'M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z',
                confirm: 'M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 17h-2v-2h2v2zm2.07-7.75l-.9.92C13.45 12.9 13 13.5 13 15h-2v-.5c0-1.1.45-2.1 1.17-2.83l1.24-1.26c.37-.36.59-.86.59-1.41 0-1.1-.9-2-2-2s-2 .9-2 2H8c0-2.21 1.79-4 4-4s4 1.79 4 4c0 .88-.36 1.68-.93 2.25z'
            };

            // database table name
            var TABLES = { tbcustomers: 'customer', tbproducts: 'product', tborders: 'order', tbpayments: 'payment' };

            var RULES = {
                status:   'The selected status is not allowed.',
                quantity: 'Quantity must be at least 1.',
                dates:    'Date needed cannot be earlier than the order date.',
                amount:   'Payment amount must be greater than zero.'
            };


            //1.readable error messeges
            function explain(raw, status) {
                var m;
                function word(table) { return TABLES[table] || 'record'; }

                // Apache or MySQL is not running
                if (status === 0 || /\[(2002|2006|1045|1049)\]/.test(raw)) {
                    return { title: 'Connection problem', message: 'Could not reach the database.', hint: 'Make sure Apache and MySQL are running in XAMPP, then try again.' };
                }

                // deleting something that other records still use
                if (/1451/.test(raw)) {
                    var child  = (m = raw.match(/\(`\w+`\.`(\w+)`/)) ? word(m[1]) : 'record';
                    var parent = (m = raw.match(/REFERENCES `(\w+)`/)) ? word(m[1]) : 'record';
                    return { message: 'This ' + parent + ' cannot be deleted because it is still used by existing ' + child + 's.', hint: 'Delete or change those ' + child + 's first.' };
                }

                // saving something that points to a record that is gone
                if (/1452/.test(raw)) {
                    var gone = (m = raw.match(/REFERENCES `(\w+)`/)) ? word(m[1]) : 'record';
                    return { message: 'The selected ' + gone + ' no longer exists.', hint: 'Reload the page and choose it again.' };
                }

                // ID already taken
                if (/1062/.test(raw)) {
                    var id = (m = raw.match(/entry '([^']*)'/i)) ? ' "' + m[1] + '"' : '';
                    return { message: 'The ID' + id + ' is already in use.', hint: 'Enter a different ID.' };
                }

                // a value the database does not accept
                if (/4025|3819|chk_/.test(raw)) {
                    var rule = (m = raw.match(/chk_[a-z0-9]+_([a-z0-9_]+)/i)) ? m[1].toLowerCase() : '';
                    return { message: RULES[rule] || 'One of the values is not allowed.', hint: 'Check the form and try again.' };
                }
                if (/1406/.test(raw)) {
                    return { message: 'One of the values is too long.', hint: 'Shorten it and try again.' };
                }

                return { message: 'Something went wrong.', hint: 'Please try again.' };
            }


            var dialog = document.getElementById('appDialog');
            var okButton = document.getElementById('dlgOk');
            var cancelButton = document.getElementById('dlgCancel');
            
            /* 2. SHOW THE POPUP */
            function show(kind, title, message, hint, okText) {
                // one popup at a time
                if (dialog.open) { return Promise.resolve(false); }

                dialog.className = 'app-dialog app-dialog--' + kind;
                document.getElementById('dlgIcon').setAttribute('d', ICONS[kind]);
                document.getElementById('dlgTitle').textContent = title;
                document.getElementById('dlgMessage').textContent = message;
                document.getElementById('dlgHint').textContent = hint || '';
                document.getElementById('dlgHint').hidden = !hint;

                okButton.textContent = okText || 'OK';
                okButton.className = 'btn ' + (kind === 'danger' ? 'btn-delete' : 'btn-save');
                cancelButton.hidden = (kind === 'error');

                return new Promise(function (resolve) {
                    dialog.returnValue = '';
                    dialog.addEventListener('close', function () { resolve(dialog.returnValue === 'ok'); }, { once: true });
                    dialog.showModal();
                    // a delete starts on Cancel so pressing Enter cannot delete by accident
                    (kind === 'danger' ? cancelButton : okButton).focus();
                });
            }

            // clicking the dark area outside the popup closes it
            dialog.addEventListener('click', function (e) { if (e.target === dialog) { dialog.close(); } });


            return {
                error: function (title, xhr) {
                    var raw = (xhr && xhr.responseText) || '';
                    var why = explain(raw, xhr ? xhr.status : 0);
                    if (window.console) { console.error(title + ':', raw); }
                    return show('error', why.title || title, why.message, why.hint);
                },
                confirm: function (o) {
                    return show(o.danger ? 'danger' : 'confirm', o.title, o.message, '', o.confirmText);
                }
            };
        })();
    </script>

    <script src="js/jquery-min.js"></script>
<?php if ($activePage !== ''): ?>
    <script src="js/<?= htmlspecialchars($activePage, ENT_QUOTES, 'UTF-8') ?>_form.js?v=<?= @filemtime(__DIR__ . '/../js/' . $activePage . '_form.js') ?>"></script>
<?php endif; ?>
</body>

</html>
