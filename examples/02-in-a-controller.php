<?php

public function store(Request $request): RedirectResponse
{
    $data = $request->validate([
        'title' => ['required', 'string', 'max:200'],
        'email' => ['required', 'email', 'unique:users'],
        'cover' => ['nullable', 'image', 'max:2048'],
    ]);

    Post::create($data);

    return redirect()->route('posts.index');
}
