# Laravel Validation: Rules, Form Requests and Messages ✅

![Laravel Validation: Rules, Form Requests and Messages](cover.png)

> Validate forms in Laravel: common rules, unique and exists, arrays, Form Request classes, own rules and error messages.

📖 Read on the blog: [blog.zimin.dev/laravel-validation-form-request-rules](https://blog.zimin.dev/laravel-validation-form-request-rules/)

▶️ Live demo: [zimindev.github.io/blog-laravel-validation](https://zimindev.github.io/blog-laravel-validation/)

Hi, friends! In plain PHP validation of a form is thirty lines of `if`. In Laravel it is an array of rules, and the errors with the old text return to the form by themselves.

```php
<?php
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

$input = [
    'name' => 'Olena',
    'email' => 'olena@',
    'age' => 15,
    'delivery' => 'pigeon',
    'items' => [
        ['id' => 1, 'count' => 2],
        ['id' => 2, 'count' => 0],
    ],
];

$validator = Validator::make($input, [
    'name' => ['required', 'string', 'max:80'],
    'email' => ['required', 'email'],
    'age' => ['required', 'integer', 'between:18,120'],
    'delivery' => ['required', Rule::in(['post', 'courier'])],
    'address' => ['required_if:delivery,courier'],
    'items' => ['required', 'array', 'min:1'],
    'items.*.count' => ['integer', 'min:1'],
], [
    'age.between' => 'We sell only to adults',
], [
    'items.*.count' => 'quantity',
]);

if ($validator->fails()) {
    foreach ($validator->errors()->messages() as $field => $texts) {
        echo "❌ $field: $texts[0]\n";
    }
} else {
    print_r($validator->validated());
}
```

## In a controller

```php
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
```

If there is an error, the code after `validate` does not run. An ordinary form gets a redirect back, and an API gets the 422 code with JSON.

## Show the errors

```blade
<input name="title" value="{{ old('title') }}">
@error('title')
  <p class="error">{{ $message }}</p>
@enderror
```

## Rules that you will need

- `required`, `nullable`, `sometimes`: whether the field must be there.
- `string`, `integer`, `numeric`, `boolean`, `array`, `date`.
- `min`, `max`, `between`, `size`: characters for a string, the value for a number, kilobytes for a file.
- `email`, `url`, `uuid`, `regex`, `confirmed`, `same`.
- `exists:cities,id`: there is such a record. `unique:users,email`: there is none.
- `after:today`, `before_or_equal:end_date`.

Without `nullable` an empty optional field will not pass the check: Laravel turns an empty string into `null`.

## Rules as objects

```php
'email' => ['required', 'email', Rule::unique('users')->ignore($user)],
'status' => ['required', Rule::enum(OrderStatus::class)],
'password' => ['required', 'confirmed', Password::min(12)->uncompromised()],
'cover' => [File::image()->max('5mb')],
```

`ignore` is needed when editing: otherwise a person will not be able to save a profile with their own email. `uncompromised` checks whether the password was in known leaks.

## A Form Request

When there are many rules, take them out of the controller:

```bash
php artisan make:request StorePostRequest
```

`app/Http/Requests/StorePostRequest.php`:

```php
<?php

namespace App\Http\Requests;

use App\Models\Post;
use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Post::class);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['required', 'alpha_dash', 'unique:posts'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['slug' => str($this->input('slug') ?: $this->input('title'))->slug()->value()]);
    }
}
```

```php
public function store(StorePostRequest $request): RedirectResponse
{
    $post = Post::create($request->validated());

    return redirect()->route('posts.show', $post);
}
```

The method starts only if both `authorize` and `rules` are passed.

## Your own rule

```php
'phone' => ['required', function (string $attribute, mixed $value, Closure $fail) {
    if (! preg_match('/^\+380\d{9}$/', (string) $value)) {
        $fail('Enter the phone in the format +380XXXXXXXXX');
    }
}],
```

If the rule is needed twice, make a class: `php artisan make:rule UkrainianPhone`.

## Messages in another language

```bash
php artisan lang:publish
```

Copy `lang/en/validation.php` to `lang/uk/validation.php` and translate it.

Read more: [Validation in the Laravel documentation](https://laravel.com/docs/13.x/validation).

## Code examples

The demo is in `index.html`, `style.css` and `script.js`. It runs a real Laravel application in the browser with [php-wasm](https://github.com/seanmorris/php-wasm) and [blog-laravel-playground](https://github.com/zimindev/blog-laravel-playground). All snippets from the article as separate files:

- [01-intro.php](examples/01-intro.php)
- [02-in-a-controller.php](examples/02-in-a-controller.php)
- [03-show-the-errors.blade.php](examples/03-show-the-errors.blade.php)
- [04-rules-as-objects.php](examples/04-rules-as-objects.php)
- [05-a-form-request.sh](examples/05-a-form-request.sh)
- [06-a-form-request.php](examples/06-a-form-request.php)
- [07-a-form-request.php](examples/07-a-form-request.php)
- [08-your-own-rule.php](examples/08-your-own-rule.php)
- [09-messages-in-another-language.sh](examples/09-messages-in-another-language.sh)

---

Author: [Sasha Zimin](https://zimin.dev) · Blog: [blog.zimin.dev](https://blog.zimin.dev)
