function updateNotification(message, type) {
    var banner = $('#notification-banner');
    if (!banner.length) {
        return;
    }
    banner.removeClass('alert-info alert-success alert-warning alert-danger');
    banner.addClass(type ? 'alert-' + type : 'alert-info');
    banner.text(message);
}

$(function() {
    var form = $('#search-form');
    if (!form.length) {
        return;
    }
    var url = form.attr('action');
    form.on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            url: url,
            type: 'GET',
            data: form.serialize(),
            dataType: 'json'
        }).done(function(response) {
            if (response && response.html !== undefined) {
                $('#results-container').html(response.html);
            }
            if (response && response.message) {
                updateNotification(response.message, response.type || 'info');
            }
        }).fail(function() {
            updateNotification('Erreur lors de la recherche.', 'danger');
        });
    });
});
