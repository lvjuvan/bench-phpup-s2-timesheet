<?php
// Compatibility alias for legacy global class name.
if (!class_exists('Customer')) {
    class_alias('\Timesheet\Customer', 'Customer');
}
