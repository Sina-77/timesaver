/**
 * TimeSaver — confirmation prompt for destructive quick actions.
 */
(function () {
        'use strict';

        document.addEventListener('click', function (event) {
                var link = event.target.closest('.ts-confirm');

                if (!link) {
                        return;
                }

                if (!window.confirm('آیا مطمئن هستید؟ این عملیات قابل بازگشت نیست.')) {
                        event.preventDefault();
                }
        });
})();
