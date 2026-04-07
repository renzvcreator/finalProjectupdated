import './bootstrap';

import Alpine from 'alpinejs';
import flatpickr from 'flatpickr';

window.Alpine = Alpine;

Alpine.start();

document.addEventListener('DOMContentLoaded', function () {
    flatpickr('.year-picker', {
        dateFormat: 'Y',
        allowInput: true,
        maxDate: new Date().getFullYear().toString(),
        minDate: '1900',
    });
});
