
import { header } from './utils/header.js';
import { transition } from './utils/transition.js'
window.addEventListener('DOMContentLoaded', () => {
    try {
        header();
        transition();
    } catch (error) {
        console.error(error)
    }
});