<?php

use Spatie\Backup\Enums\Encryption;

it('resolves the default algorithm to AES-256 when available', function () {
    expect(Encryption::Default->algorithmOrFail())->toBe(ZipArchive::EM_AES_256)
        ->and(Encryption::Aes256->algorithmOrFail())->toBe(ZipArchive::EM_AES_256)
        ->and(Encryption::Aes128->algorithmOrFail())->toBe(ZipArchive::EM_AES_128)
        ->and(Encryption::Aes192->algorithmOrFail())->toBe(ZipArchive::EM_AES_192);
})->skip(! defined('ZipArchive::EM_AES_256'), 'AES encryption is not available');

it('fails instead of silently returning no algorithm', function () {
    expect(fn () => Encryption::None->algorithmOrFail())
        ->toThrow(RuntimeException::class, 'would not be encrypted');
});
