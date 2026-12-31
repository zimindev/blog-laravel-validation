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
