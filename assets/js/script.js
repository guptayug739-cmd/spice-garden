document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(el) { return new bootstrap.Tooltip(el); });

    var autoCloseMsgs = document.querySelectorAll('.alert-success');
    autoCloseMsgs.forEach(function(msg) {
        setTimeout(function() { msg.style.display = 'none'; }, 4000);
    });

    var orderTypeSelect = document.getElementById('orderType');
    if (orderTypeSelect) {
        orderTypeSelect.addEventListener('change', function() {
            var tableNoGroup = document.getElementById('tableNoGroup');
            if (tableNoGroup) {
                tableNoGroup.style.display = this.value === 'dine_in' ? 'block' : 'none';
            }
        });
    }
});
