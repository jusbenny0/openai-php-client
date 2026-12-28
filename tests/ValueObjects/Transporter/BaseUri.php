<?php

use OpenAI\ValueObjects\Transporter\BaseUri;

it('can be created from a string', function () {
    $baseUri = BaseUri::from('api.openai.com/v1');

    expect($baseUri->toString())->toBe('https://api.openai.com/v1/');
});

it('can be created from a string with http protocol', function () {
    $baseUri = BaseUri::from('http://api.openai.com/v1');

    expect($baseUri->toString())->toBe('http://api.openai.com/v1/');
});

it('can be created from a string with https protocol', function () {
    $baseUri = BaseUri::from('https://api.openai.com/v1');

    expect($baseUri->toString())->toBe('https://api.openai.com/v1/');
});

it('does not duplicate a trailing slash', function (string $baseUri, string $expected) {
    expect(BaseUri::from($baseUri)->toString())->toBe($expected);
})->with([
    'without protocol' => ['api.openai.com/v1/', 'https://api.openai.com/v1/'],
    'http protocol' => ['http://localhost:11434/v1/', 'http://localhost:11434/v1/'],
    'https protocol' => ['https://generativelanguage.googleapis.com/v1beta/openai/', 'https://generativelanguage.googleapis.com/v1beta/openai/'],
]);
