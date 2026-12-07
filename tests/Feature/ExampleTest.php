<?php
test('root redirects to admin.dashboard', function () { $this->get('/')->assertRedirect(route('admin.dashboard')); });
