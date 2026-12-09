import $ from 'jquery';

window.$ = window.jQuery = $;

$.ajaxSetup({
    headers: {
        'X-Requested-With': 'XMLHttpRequest',
    },
});
