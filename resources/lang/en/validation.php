<?php

return [
    'required' => 'The :attribute field is required.',
    'string' => 'The :attribute must be a string.',
    'numeric' => 'The :attribute must be a number.',
    'max' => [
        'string' => 'The :attribute may not be greater than :max characters.',
        'numeric' => 'The :attribute may not be greater than :max.',
    ],
    'min' => [
        'string' => 'The :attribute must be at least :min characters.',
        'numeric' => 'The :attribute must be at least :min.',
    ],
    'image' => 'The :attribute must be an image.',
    'mimes' => 'The :attribute must be a file of type: :values.',

    'attributes' => [
        'designation' => 'title',
        'auteur' => 'author',
        'editeur' => 'publisher',
        'annee' => 'year',
        'prix' => 'price',
        'type' => 'type',
        'description' => 'description',
        'cover' => 'cover image',
    ],
];
