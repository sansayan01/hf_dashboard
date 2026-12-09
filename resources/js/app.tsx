import './bootstrap';
import React from 'react';
import { createRoot } from 'react-dom/client';
import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';
import { Calendar20 } from './components/ui/calendar-with-time-presets';

// Alpine powers the lightweight interactive bits of the new UI shell
// (mobile "More" sheet, dropdowns) without shipping a framework per page.
window.Alpine = Alpine;
Alpine.plugin(focus);
Alpine.start();

// Check if we are on a page that needs the calendar
const calendarRoot = document.getElementById('calendar-booking-root');

if (calendarRoot) {
    const root = createRoot(calendarRoot);
    root.render(
        <React.StrictMode>
            <Calendar20 />
        </React.StrictMode>
    );
}
