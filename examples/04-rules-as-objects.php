<?php

'email' => ['required', 'email', Rule::unique('users')->ignore($user)],
'status' => ['required', Rule::enum(OrderStatus::class)],
'password' => ['required', 'confirmed', Password::min(12)->uncompromised()],
'cover' => [File::image()->max('5mb')],
